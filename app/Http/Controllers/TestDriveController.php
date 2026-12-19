<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Lead;
use App\Models\Showroom;
use App\Models\TestDriveBooking;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller quản lý chức năng đặt lịch hẹn lái thử xe VIP tại hệ thống Showroom AutoLux.
 * Hỗ trợ khách vãng lai lẫn khách đã đăng nhập, tự động phân công nhân viên và tạo bản ghi CRM Lead.
 */
class TestDriveController extends Controller
{
    /**
     * Hiển thị biểu mẫu đăng ký lịch lái thử, hỗ trợ chọn sẵn mẫu xe nếu có tham số vehicle_id.
     */
    public function create(Request $request)
    {
        $selectedVehicleId = $request->input('vehicle_id');
        $selectedVehicle = $selectedVehicleId
            ? Vehicle::with(['variant.model.brand', 'primaryImage'])->find($selectedVehicleId)
            : null;

        // Nạp danh sách các mẫu xe sẵn sàng và chi nhánh showroom đang hoạt động
        $vehicles = Vehicle::with(['variant.model.brand', 'primaryImage'])
            ->where('status', 'AVAILABLE')
            ->get();

        $showrooms = Showroom::where('status', 'ACTIVE')->get();

        return view('test-drive.create', compact('selectedVehicle', 'vehicles', 'showrooms'));
    }

    /**
     * Kiểm tra dữ liệu đăng ký lái thử, lưu lịch hẹn mới và đồng bộ khách hàng tiềm năng sang CRM.
     */
    public function store(Request $request)
    {
        // Ràng buộc dữ liệu: ngày lái thử phải từ hôm nay trở đi, bắt buộc có số GPLX hợp lệ
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'showroom_id' => 'required|exists:showrooms,id',
            'customer_name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'driver_license_number' => 'required|string|max:50',
            'preferred_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Sinh mã đặt lịch hẹn theo ngày và phân công nhân viên tại showroom tương ứng
        $bookingCode = 'TDR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $assignedStaff = Employee::where('showroom_id', $validated['showroom_id'])->first()
            ?: Employee::first();

        $booking = TestDriveBooking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'vehicle_id' => $validated['vehicle_id'],
            'showroom_id' => $validated['showroom_id'],
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'driver_license_number' => $validated['driver_license_number'],
            'preferred_date' => $validated['preferred_date'],
            'time_slot' => $validated['time_slot'],
            'status' => 'PENDING',
            'assigned_employee_id' => $assignedStaff?->id,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Đồng bộ tự động sang bảng CRM Leads với mức ưu tiên cao (QUALIFIED / HIGH)
        Lead::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'lead_code' => 'LEAD-TD-' . rand(1000, 9999),
                'user_id' => Auth::id(),
                'full_name' => $validated['customer_name'],
                'email' => $validated['email'] ?? null,
                'source' => 'WEBSITE',
                'status' => 'QUALIFIED',
                'priority' => 'HIGH',
                'showroom_id' => $validated['showroom_id'],
                'assigned_employee_id' => $assignedStaff?->id,
                'notes' => 'Đăng ký lái thử xe mã ' . $bookingCode,
            ]
        );

        AuditLog::log('BOOK_TEST_DRIVE', 'TEST_DRIVE', $booking->id);

        return redirect()->route('test-drive.confirmation', $booking->id)
            ->with('success', 'Đăng ký lái thử thành công!');
    }

    /**
     * Hiển thị trang phiếu xác nhận thông tin lịch hẹn lái thử vừa đặt.
     */
    public function confirmation($id)
    {
        $booking = TestDriveBooking::with(['vehicle.variant.model.brand', 'showroom', 'assignedEmployee.user'])
            ->findOrFail($id);

        return view('test-drive.confirmation', compact('booking'));
    }

    /**
     * Hiển thị lịch sử đăng ký lái thử của tài khoản khách hàng đang đăng nhập.
     */
    public function myBookings()
    {
        $bookings = TestDriveBooking::with(['vehicle.variant.model.brand', 'showroom'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('test-drive.my-bookings', compact('bookings'));
    }
}
