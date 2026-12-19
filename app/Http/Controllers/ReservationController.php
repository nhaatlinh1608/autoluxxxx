<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Reservation;
use App\Models\SystemSetting;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Controller quản lý nghiệp vụ đặt cọc giữ số VIN xe trực tuyến cho khách hàng.
 * Cho phép giữ quyền ưu tiên mua xe trong số ngày quy định tại bảng system_settings
 * và chuyển đổi 100% tiền cọc sang đơn hàng mua xe chính thức.
 */
class ReservationController extends Controller
{
    /**
     * Hiển thị biểu mẫu xác nhận đặt cọc giữ xe theo chiếc xe khách hàng lựa chọn.
     */
    public function create(Request $request)
    {
        $vehicleId = $request->input('vehicle_id');
        $vehicle = Vehicle::with(['variant.model.brand', 'primaryImage', 'showroom'])->findOrFail($vehicleId);

        // Chỉ cho phép đặt cọc các mẫu xe đang ở trạng thái sẵn sàng giao (AVAILABLE)
        if ($vehicle->status !== 'AVAILABLE') {
            return back()->with('error', 'Mẫu xe này hiện không sẵn sàng để đặt cọc.');
        }

        // Đọc cấu hình mức tiền cọc, thời hạn giữ xe và danh sách cổng thanh toán đang kích hoạt
        $depositAmount = (int) SystemSetting::get('deposit_amount', 50000000);
        $reservationHoldDays = (int) SystemSetting::get('reservation_hold_days', 3);
        $paymentNotice = SystemSetting::get('payment_notice', 'Khoản tiền đặt cọc sẽ được khấu trừ 100% vào tổng giá trị hợp đồng khi ký kết mua xe.');
        $paymentMethods = SystemSetting::paymentMethods(true);
        $customer = Auth::user()->customer;

        return view('reservations.create', compact(
            'vehicle',
            'depositAmount',
            'reservationHoldDays',
            'paymentNotice',
            'paymentMethods',
            'customer'
        ));
    }

    /**
     * Tạo phiếu đặt cọc giữ xe mới trong CSDL và điều hướng sang cổng thanh toán.
     */
    public function store(Request $request)
    {
        // Kiểm tra phương thức thanh toán hợp lệ theo cấu hình hệ thống
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'payment_method' => ['required', Rule::in(SystemSetting::enabledPaymentCodes())],
            'notes' => 'nullable|string|max:1000',
        ]);

        // Kiểm tra lại trạng thái xe tránh tình huống hai khách cùng đặt cọc một chiếc xe
        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        if ($vehicle->status !== 'AVAILABLE') {
            return back()->with('error', 'Xe này vừa có người đặt cọc hoặc không khả dụng.');
        }

        // Khởi tạo hồ sơ Customer nếu tài khoản chưa có bản ghi khách hàng
        $user = Auth::user();
        $customer = $user->customer;
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'customer_code' => 'CUST-' . rand(10000, 99999),
            ]);
        }

        // Sinh mã phiếu đặt cọc và phân công chuyên viên phụ trách tại showroom trưng bày xe
        $code = 'RES-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $consultant = Employee::where('showroom_id', $vehicle->showroom_id)->first() ?: Employee::first();

        $reservation = Reservation::create([
            'reservation_code' => $code,
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'showroom_id' => $vehicle->showroom_id ?: 1,
            'deposit_amount' => (int) SystemSetting::get('deposit_amount', 50000000),
            'status' => 'PENDING_PAYMENT',
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'UNPAID',
            'expires_at' => now()->addDays((int) SystemSetting::get('reservation_hold_days', 3)),
            'consultant_id' => $consultant?->id,
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::log('CREATE_RESERVATION', 'RESERVATION', $reservation->id);

        // Chuyển khách hàng sang màn hình thanh toán tiền đặt cọc
        return redirect()->route('payments.checkout', [
            'type' => 'reservation',
            'id' => $reservation->id,
        ]);
    }

    /**
     * Hiển thị chi tiết một phiếu đặt cọc giữ xe kèm thông tin giao dịch thanh toán.
     */
    public function show($id)
    {
        $reservation = Reservation::with([
            'vehicle.variant.model.brand',
            'showroom',
            'customer.user',
            'consultant.user',
            'payments',
        ])->findOrFail($id);

        return view('reservations.show', compact('reservation'));
    }

    /**
     * Hiển thị danh sách tất cả phiếu đặt cọc của khách hàng đang đăng nhập (có phân trang).
     */
    public function myReservations()
    {
        $customer = Auth::user()->customer;
        $reservations = $customer ? Reservation::with(['vehicle.variant.model.brand', 'showroom', 'payments'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10) : collect();

        return view('reservations.index', compact('reservations'));
    }
}
