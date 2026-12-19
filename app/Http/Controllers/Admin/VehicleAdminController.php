<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CarVariant;
use App\Models\Showroom;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Controller quản trị kho xe và thư viện hình ảnh/video xe (CRUD Vehicles).
 * Phân quyền RBAC:
 * - Xem danh sách (index): tất cả nhân sự nội bộ (SUPER_ADMIN, SHOWROOM_MANAGER, SALES_CONSULTANT, SERVICE_STAFF).
 * - Thêm/Sửa/Xóa xe & media: chỉ SUPER_ADMIN và SHOWROOM_MANAGER.
 */
class VehicleAdminController extends Controller
{
    /**
     * Hiển thị danh sách kho xe kèm bộ lọc trạng thái, chi nhánh showroom, từ khóa và phân trang.
     */
    public function index(Request $request)
    {
        $query = Vehicle::with(['variant.model.brand', 'primaryImage', 'showroom']);

        // Lọc theo trạng thái xe (AVAILABLE, RESERVED, SOLD, MAINTENANCE)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Lọc theo chi nhánh showroom đang lưu kho
        if ($request->filled('showroom_id')) {
            $query->where('showroom_id', $request->input('showroom_id'));
        }

        // Tìm kiếm theo mã kho, số khung VIN hoặc tên phiên bản xe
        if ($request->filled('keyword')) {
            $keyword = '%' . trim((string) $request->input('keyword')) . '%';
            $query->where(function ($query) use ($keyword) {
                $query->where('stock_code', 'LIKE', $keyword)
                    ->orWhere('vin', 'LIKE', $keyword)
                    ->orWhereHas('variant', fn ($variant) => $variant->where('variant_name', 'LIKE', $keyword));
            });
        }

        $vehicles = $query->latest()->paginate(15)->withQueryString();
        $showrooms = Showroom::where('status', 'ACTIVE')->get();

        return view('admin.vehicles.index', compact('vehicles', 'showrooms'));
    }

    /**
     * Hiển thị biểu mẫu thêm mới một chiếc xe vào kho quản trị.
     */
    public function create()
    {
        $variants = CarVariant::with('model.brand')->where('status', 'ACTIVE')->get();
        $showrooms = Showroom::where('status', 'ACTIVE')->get();

        return view('admin.vehicles.create', compact('variants', 'showrooms'));
    }

    /**
     * Kiểm tra dữ liệu, lưu xe mới, tải lên bộ ảnh/video vào public/uploads/vehicles và ghi AuditLog.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules(true));

        $vehicle = Vehicle::create([
            'car_variant_id' => $validated['car_variant_id'],
            'showroom_id' => $validated['showroom_id'],
            'vin' => strtoupper($validated['vin']),
            'stock_code' => strtoupper($validated['stock_code']),
            'exterior_color' => $validated['exterior_color'],
            'interior_color' => $validated['interior_color'],
            'manufacturing_year' => $validated['manufacturing_year'],
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'mileage' => $validated['mileage'] ?? 0,
            'status' => $validated['status'],
        ]);

        // Lưu ảnh đại diện từ đường dẫn URL ngoài nếu quản trị viên có cung cấp
        if (!empty($validated['image_url'])) {
            VehicleImage::create([
                'vehicle_id' => $vehicle->id,
                'image_path' => $validated['image_url'],
                'media_type' => 'image',
                'is_primary' => true,
                'display_order' => 0,
            ]);
        }

        // Lưu danh sách tệp hình ảnh và video tải lên từ máy tính
        $this->storeUploadedMedia($request, $vehicle);

        // Nếu xe chưa có ảnh nào sau khi tạo, gắn ảnh dự phòng nội bộ của showroom
        if (!$vehicle->images()->exists()) {
            VehicleImage::create([
                'vehicle_id' => $vehicle->id,
                'image_path' => 'uploads/vehicles/porsche-911-gts-1.jpg',
                'media_type' => 'image',
                'is_primary' => true,
                'display_order' => 0,
            ]);
        }

        AuditLog::log('CREATE_VEHICLE', 'VEHICLE', $vehicle->id, null, $vehicle->toArray());

        return redirect()->route('admin.vehicles.edit', $vehicle->id)
            ->with('success', 'Đã thêm xe và thư viện hình ảnh/video thành công.');
    }

    /**
     * Hiển thị biểu mẫu chỉnh sửa thông tin chi tiết xe và quản lý thư viện ảnh/video.
     */
    public function edit($id)
    {
        $vehicle = Vehicle::with(['variant.model.brand', 'media'])->findOrFail($id);
        $variants = CarVariant::with('model.brand')->where('status', 'ACTIVE')->get();
        $showrooms = Showroom::where('status', 'ACTIVE')->get();

        return view('admin.vehicles.edit', compact('vehicle', 'variants', 'showrooms'));
    }

    /**
     * Cập nhật thông tin giá bán, màu sắc, trạng thái xe và bổ sung thêm tệp ảnh/video mới.
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $validated = $request->validate($this->validationRules(false));
        $oldValues = $vehicle->toArray();

        $vehicle->update([
            'showroom_id' => $validated['showroom_id'],
            'exterior_color' => $validated['exterior_color'],
            'interior_color' => $validated['interior_color'],
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'mileage' => $validated['mileage'] ?? 0,
            'status' => $validated['status'],
        ]);

        $this->storeUploadedMedia($request, $vehicle);
        AuditLog::log('UPDATE_VEHICLE', 'VEHICLE', $vehicle->id, $oldValues, $vehicle->toArray());

        return back()->with('success', 'Đã cập nhật thông tin và thư viện xe.');
    }

    /**
     * Xóa mềm (SoftDelete) một xe khỏi kho quản trị và ghi nhận lịch sử vào bảng audit_logs.
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $oldValues = $vehicle->toArray();
        $vehicle->delete();

        AuditLog::log('DELETE_VEHICLE', 'VEHICLE', $id, $oldValues);

        return redirect()->route('admin.vehicles.index')->with('success', 'Đã xóa xe khỏi danh sách quản lý.');
    }

    /**
     * Chọn một ảnh trong thư viện làm ảnh đại diện chính (is_primary = true) hiển thị trên danh mục xe.
     */
    public function setPrimaryMedia(Vehicle $vehicle, VehicleImage $media)
    {
        abort_unless((int) $media->vehicle_id === (int) $vehicle->id && $media->media_type === 'image', 404);

        $vehicle->images()->update(['is_primary' => false]);
        $media->update(['is_primary' => true]);

        AuditLog::log('SET_PRIMARY_VEHICLE_IMAGE', 'VEHICLE', $vehicle->id, null, ['media_id' => $media->id]);

        return back()->with('success', 'Đã đặt ảnh đại diện mới cho xe.');
    }

    /**
     * Xóa một tệp hình ảnh hoặc video khỏi thư viện xe và tự động chọn lại ảnh đại diện nếu cần.
     */
    public function destroyMedia(Vehicle $vehicle, VehicleImage $media)
    {
        abort_unless((int) $media->vehicle_id === (int) $vehicle->id, 404);

        $wasPrimary = $media->is_primary;
        $mediaId = $media->id;

        // Xóa tệp vật lý tương ứng trên đĩa lưu trữ (bỏ qua nếu là URL ảnh bên ngoài)
        if (str_starts_with($media->image_path, 'uploads/')) {
            Storage::disk('vehicle_uploads')->delete(Str::after($media->image_path, 'uploads/'));
        } elseif (!str_starts_with($media->image_path, 'http://') && !str_starts_with($media->image_path, 'https://')) {
            Storage::disk('public')->delete($media->image_path);
        }

        $media->delete();

        // Nếu vừa xóa ảnh chính, tự động gán ảnh đầu tiên còn lại làm ảnh đại diện mới
        if ($wasPrimary) {
            $vehicle->images()->first()?->update(['is_primary' => true]);
        }

        AuditLog::log('DELETE_VEHICLE_MEDIA', 'VEHICLE', $vehicle->id, ['media_id' => $mediaId]);

        return back()->with('success', 'Đã xóa tệp khỏi thư viện xe.');
    }

    /**
     * Trả về mảng quy tắc kiểm tra dữ liệu đầu vào (Validation) khi tạo mới hoặc cập nhật xe.
     */
    private function validationRules(bool $creating): array
    {
        $rules = [
            'showroom_id' => 'required|exists:showrooms,id',
            'exterior_color' => 'required|string|max:50',
            'interior_color' => 'required|string|max:50',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'mileage' => 'nullable|integer|min:0',
            'status' => 'required|in:AVAILABLE,RESERVED,SOLD,MAINTENANCE',
            'image_files' => 'nullable|array|max:20',
            'image_files.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
            'video_files' => 'nullable|array|max:5',
            'video_files.*' => 'file|mimetypes:video/mp4,video/webm,video/quicktime|max:102400',
        ];

        // Các trường định danh duy nhất (VIN, mã kho, phiên bản, năm sản xuất) chỉ kiểm tra khi tạo mới
        if ($creating) {
            $rules += [
                'car_variant_id' => 'required|exists:car_variants,id',
                'vin' => 'required|string|size:17|unique:vehicles,vin',
                'stock_code' => 'required|string|max:30|unique:vehicles,stock_code',
                'manufacturing_year' => 'required|integer|min:2020|max:' . (date('Y') + 2),
                'image_url' => 'nullable|url',
            ];
        }

        return $rules;
    }

    /**
     * Lưu các tệp hình ảnh và video tải lên vào disk vehicle_uploads theo từng thư mục mã xe.
     */
    private function storeUploadedMedia(Request $request, Vehicle $vehicle): void
    {
        $nextOrder = ((int) ($vehicle->media()->max('display_order') ?? -1)) + 1;
        $hasPrimaryImage = $vehicle->images()->where('is_primary', true)->exists();

        // Duyệt lưu từng ảnh tải lên và gán ảnh đầu tiên làm ảnh đại diện nếu xe chưa có ảnh chính
        foreach ($request->file('image_files', []) as $file) {
            $filename = Str::uuid() . '.' . $file->extension();
            $path = $file->storeAs("vehicles/{$vehicle->id}/images", $filename, 'vehicle_uploads');
            VehicleImage::create([
                'vehicle_id' => $vehicle->id,
                'image_path' => 'uploads/' . $path,
                'media_type' => 'image',
                'mime_type' => $file->getMimeType(),
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'is_primary' => !$hasPrimaryImage,
                'display_order' => $nextOrder++,
            ]);
            $hasPrimaryImage = true;
        }

        // Duyệt lưu từng video giới thiệu xe tải lên
        foreach ($request->file('video_files', []) as $file) {
            $filename = Str::uuid() . '.' . $file->extension();
            $path = $file->storeAs("vehicles/{$vehicle->id}/videos", $filename, 'vehicle_uploads');
            VehicleImage::create([
                'vehicle_id' => $vehicle->id,
                'image_path' => 'uploads/' . $path,
                'media_type' => 'video',
                'mime_type' => $file->getMimeType(),
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'is_primary' => false,
                'display_order' => $nextOrder++,
            ]);
        }
    }
}
