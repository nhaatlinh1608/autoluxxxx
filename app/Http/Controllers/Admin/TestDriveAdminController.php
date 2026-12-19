<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\TestDriveBooking;
use Illuminate\Http\Request;

// Controller quản lý lịch hẹn lái thử xe của khách hàng
class TestDriveAdminController extends Controller
{
    // Hiển thị danh sách lịch hẹn lái thử kèm bộ lọc trạng thái và showroom
    public function index(Request $request)
    {
        $query = TestDriveBooking::with(['vehicle.variant.model.brand', 'showroom', 'assignedEmployee.user']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('showroom_id')) {
            $query->where('showroom_id', $request->input('showroom_id'));
        }

        $bookings = $query->latest('preferred_date')->paginate(15)->withQueryString();

        return view('admin.test-drives.index', compact('bookings'));
    }

    // Cập nhật trạng thái lịch hẹn lái thử và ghi nhận phản hồi của khách hàng
    public function updateStatus(Request $request, $id)
    {
        $booking = TestDriveBooking::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:PENDING,CONFIRMED,COMPLETED,CANCELLED,NO_SHOW',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $old = $booking->toArray();
        $booking->update($validated);

        AuditLog::log('UPDATE_TEST_DRIVE', 'TEST_DRIVE', $booking->id, $old, $booking->toArray());

        return back()->with('success', 'Đã cập nhật trạng thái lịch lái thử thành công!');
    }
}
