<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Promotion;
use App\Models\Showroom;
use App\Models\Vehicle;
use Illuminate\Http\Request;

/**
 * Controller quản lý phân hệ sản phẩm xe trên giao diện khách hàng:
 * - Danh mục xe kèm bộ lọc đa tiêu chí (thương hiệu, showroom, nhiên liệu, hộp số, tầm giá, từ khóa) & phân trang.
 * - Trang chi tiết xe (hình ảnh, video, thông số kỹ thuật, ưu đãi đi kèm và xe tương tự).
 * - API tìm kiếm nhanh JSON phục vụ ô tìm kiếm AJAX trên thanh điều hướng.
 */
class VehicleController extends Controller
{
    /**
     * Hiển thị danh sách các mẫu xe chưa bán kèm bộ lọc đa tiêu chí, sắp xếp và phân trang.
     */
    public function index(Request $request)
    {
        // Eager loading tránh truy vấn N+1 khi hiển thị thương hiệu, ảnh đại diện và showroom
        $query = Vehicle::with(['variant.model.brand', 'primaryImage', 'images', 'showroom'])
            ->where('status', '!=', 'SOLD');

        // Lọc theo slug thương hiệu
        if ($request->filled('brand')) {
            $brandSlug = $request->input('brand');
            $query->whereHas('variant.model.brand', function ($q) use ($brandSlug) {
                $q->where('slug', $brandSlug);
            });
        }

        // Lọc theo chi nhánh showroom trưng bày
        if ($request->filled('showroom_id')) {
            $query->where('showroom_id', $request->input('showroom_id'));
        }

        // Lọc theo loại động cơ / nhiên liệu của phiên bản xe
        if ($request->filled('fuel_type')) {
            $fuel = $request->input('fuel_type');
            $query->whereHas('variant', function ($q) use ($fuel) {
                $q->where('fuel_type', $fuel);
            });
        }

        // Lọc theo loại hộp số
        if ($request->filled('transmission')) {
            $trans = $request->input('transmission');
            $query->whereHas('variant', function ($q) use ($trans) {
                $q->where('transmission', $trans);
            });
        }

        // Lọc theo khoảng giá bán niêm yết
        if ($request->filled('min_price')) {
            $query->where('selling_price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('selling_price', '<=', (float) $request->input('max_price'));
        }

        // Tìm kiếm đa trường theo từ khóa (mã kho, số VIN, màu sơn, phiên bản, dòng xe, thương hiệu)
        if ($request->filled('keyword')) {
            $kw = '%' . trim((string) $request->input('keyword')) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('stock_code', 'LIKE', $kw)
                    ->orWhere('vin', 'LIKE', $kw)
                    ->orWhere('exterior_color', 'LIKE', $kw)
                    ->orWhereHas('variant', function ($qv) use ($kw) {
                        $qv->where('variant_name', 'LIKE', $kw)
                            ->orWhereHas('model', function ($qm) use ($kw) {
                                $qm->where('name', 'LIKE', $kw)
                                    ->orWhereHas('brand', function ($qb) use ($kw) {
                                        $qb->where('name', 'LIKE', $kw);
                                    });
                            });
                    });
            });
        }

        // Sắp xếp danh sách theo lựa chọn của người dùng
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'year_desc':
                $query->orderBy('manufacturing_year', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        // Phân trang 9 xe/trang và giữ nguyên tham số query lọc khi chuyển trang
        $vehicles = $query->paginate(9)->withQueryString();
        $brands = Brand::where('status', 'ACTIVE')->get();
        $showrooms = Showroom::where('status', 'ACTIVE')->get();

        return view('vehicles.index', compact('vehicles', 'brands', 'showrooms'));
    }

    /**
     * Hiển thị trang chi tiết một chiếc xe kèm thư viện ảnh/video, ưu đãi đang áp dụng và xe tương tự.
     */
    public function show($id)
    {
        $vehicle = Vehicle::with([
            'variant.model.brand',
            'images',
            'videos',
            'showroom',
        ])->findOrFail($id);

        // Truy vấn các chương trình ưu đãi đang hiệu lực để hiển thị tại khối Quà tặng & Ưu đãi
        $promotions = Promotion::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->latest()
            ->get();

        // Gợi ý tối đa 3 xe tương tự cùng dòng xe đang sẵn sàng giao
        $similarVehicles = Vehicle::with(['variant.model.brand', 'primaryImage', 'images'])
            ->where('id', '!=', $vehicle->id)
            ->where('status', 'AVAILABLE')
            ->whereHas('variant', function ($q) use ($vehicle) {
                $q->where('car_model_id', $vehicle->variant->car_model_id);
            })
            ->take(3)
            ->get();

        // Nếu cùng dòng không còn xe khác thì lấy 3 xe sẵn có khác trong showroom
        if ($similarVehicles->isEmpty()) {
            $similarVehicles = Vehicle::with(['variant.model.brand', 'primaryImage', 'images'])
                ->where('id', '!=', $vehicle->id)
                ->where('status', 'AVAILABLE')
                ->take(3)
                ->get();
        }

        return view('vehicles.show', compact('vehicle', 'similarVehicles', 'promotions'));
    }

    /**
     * API tìm kiếm nhanh trả về JSON cho ô gợi ý tìm kiếm AJAX trên thanh điều hướng.
     */
    public function quickSearch(Request $request)
    {
        $rawKeyword = trim((string) $request->input('q', ''));
        if ($rawKeyword === '') {
            return response()->json([]);
        }

        $kw = '%' . $rawKeyword . '%';

        // Eager load ảnh và showroom để hiển thị đầy đủ thẻ gợi ý trong dropdown AJAX
        $results = Vehicle::with(['variant.model.brand', 'images', 'showroom'])
            ->where('status', 'AVAILABLE')
            ->where(function ($q) use ($kw) {
                $q->where('stock_code', 'LIKE', $kw)
                    ->orWhere('exterior_color', 'LIKE', $kw)
                    ->orWhereHas('variant', function ($qv) use ($kw) {
                        $qv->where('variant_name', 'LIKE', $kw)
                            ->orWhereHas('model', function ($qm) use ($kw) {
                                $qm->where('name', 'LIKE', $kw)
                                    ->orWhereHas('brand', function ($qb) use ($kw) {
                                        $qb->where('name', 'LIKE', $kw);
                                    });
                            });
                    });
            })
            ->take(6)
            ->get()
            ->map(function (Vehicle $v) {
                return [
                    'id' => $v->id,
                    'title' => $v->title,
                    'price' => number_format((float) $v->selling_price, 0, ',', '.') . ' VNĐ',
                    'showroom' => $v->showroom?->name ?? 'AutoLux Flagship',
                    'thumb' => $v->thumbnail_url,
                    'image' => $v->thumbnail_url,
                    'url' => route('vehicles.show', $v->id),
                ];
            });

        return response()->json($results);
    }
}
