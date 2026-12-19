<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Showroom;
use Illuminate\Http\Request;

// Controller quản lý danh sách chi nhánh showroom
class ShowroomAdminController extends Controller
{
    // Hiển thị danh sách showroom kèm bộ lọc từ khóa và trạng thái hoạt động
    public function index(Request $request)
    {
        $query = Showroom::withCount(['employees', 'vehicles']);

        // Lọc theo từ khóa tên, mã, thành phố, địa chỉ hoặc số điện thoại
        if ($request->filled('keyword')) {
            $kw = '%' . $request->keyword . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', $kw)
                  ->orWhere('code', 'like', $kw)
                  ->orWhere('city', 'like', $kw)
                  ->orWhere('address', 'like', $kw)
                  ->orWhere('phone', 'like', $kw);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $showrooms = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        return view('admin.showrooms.index', compact('showrooms'));
    }

    // Hiển thị biểu mẫu thêm chi nhánh showroom mới
    public function create()
    {
        return view('admin.showrooms.create');
    }

    // Lưu thông tin showroom mới và ghi nhật ký hệ thống
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:20|unique:showrooms,code',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        $showroom = Showroom::create($validated);

        AuditLog::log('CREATE_SHOWROOM', 'SHOWROOM', $showroom->id, null, $showroom->toArray());

        return redirect()->route('admin.showrooms.index')->with('success', 'Đã thêm chi nhánh showroom mới thành công!');
    }

    // Hiển thị biểu mẫu chỉnh sửa thông tin showroom
    public function edit($id)
    {
        $showroom = Showroom::findOrFail($id);
        return view('admin.showrooms.edit', compact('showroom'));
    }

    // Cập nhật thông tin showroom và ghi nhật ký thay đổi
    public function update(Request $request, $id)
    {
        $showroom = Showroom::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:20|unique:showrooms,code,' . $showroom->id,
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        $old = $showroom->toArray();
        $showroom->update($validated);

        AuditLog::log('UPDATE_SHOWROOM', 'SHOWROOM', $showroom->id, $old, $showroom->toArray());

        return redirect()->route('admin.showrooms.index')->with('success', 'Đã cập nhật thông tin showroom thành công!');
    }

    // Xóa showroom nếu không còn ràng buộc nhân sự hoặc xe trong kho
    public function destroy($id)
    {
        $showroom = Showroom::findOrFail($id);

        if ($showroom->vehicles()->exists() || $showroom->employees()->exists()) {
            return back()->with('error', 'Không thể xóa showroom này vì vẫn đang gắn với nhân sự hoặc xe trong kho. Bạn có thể chuyển trạng thái sang TẠM NGỪNG HOẠT ĐỘNG (INACTIVE).');
        }

        $old = $showroom->toArray();
        $showroom->delete();

        AuditLog::log('DELETE_SHOWROOM', 'SHOWROOM', $id, $old, null);

        return redirect()->route('admin.showrooms.index')->with('success', 'Đã xóa showroom thành công!');
    }
}
