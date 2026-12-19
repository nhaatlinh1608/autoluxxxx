<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\SystemSetting;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Controller quản lý toàn bộ nghiệp vụ đặt mua xe cho khách hàng đã đăng nhập:
 * - Dự toán chi phí lăn bánh (giá xe, lệ phí trước bạ, bảo hiểm, dịch vụ đăng kiểm).
 * - Áp dụng mã ưu đãi (Promotion) và khấu trừ tiền cọc từ phiếu giữ xe (Reservation).
 * - Tạo đơn hàng (Order), tự động phát hành hóa đơn VAT (Invoice) và theo dõi lịch sử mua xe.
 */
class OrderController extends Controller
{
    /**
     * Hiển thị trang lập đơn hàng mua xe kèm bảng dự toán chi phí lăn bánh và danh sách ưu đãi.
     */
    public function create(Request $request)
    {
        $vehicleId = $request->input('vehicle_id');
        $reservationId = $request->input('reservation_id');

        // Nếu tạo đơn từ phiếu đặt cọc đã có thì lấy xe từ phiếu đặt cọc, ngược lại truy vấn theo vehicle_id
        $reservation = $reservationId ? Reservation::find($reservationId) : null;
        $vehicle = $reservation
            ? $reservation->vehicle
            : Vehicle::with(['variant.model.brand', 'primaryImage', 'showroom'])->findOrFail($vehicleId);

        $customer = Auth::user()->customer;

        // Lấy các chương trình khuyến mãi đang hoạt động và còn hạn áp dụng
        $promotions = Promotion::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->get();

        // Nạp danh sách phương thức thanh toán đang được bật trong cấu hình hệ thống
        $paymentMethods = SystemSetting::paymentMethods(true);

        // Công thức tính dự toán chi phí lăn bánh tiêu chuẩn
        $vehiclePrice = $vehicle->selling_price;
        $registrationFee = $vehiclePrice * 0.10; // Lệ phí trước bạ tạm tính 10%
        $insuranceFee = 45000000;                // Gói bảo hiểm thân vỏ & TNDS trọn gói 45 triệu
        $serviceFee = 15000000;                  // Phí đăng ký biển số & đăng kiểm trọn gói
        $subtotal = $vehiclePrice + $registrationFee + $insuranceFee + $serviceFee;

        return view('orders.create', compact(
            'vehicle',
            'reservation',
            'customer',
            'promotions',
            'vehiclePrice',
            'registrationFee',
            'insuranceFee',
            'serviceFee',
            'subtotal',
            'paymentMethods'
        ));
    }

    /**
     * Lưu đơn hàng mới vào CSDL, kiểm tra mã ưu đãi, khấu trừ tiền cọc và phát hành hóa đơn VAT.
     */
    public function store(Request $request)
    {
        // Kiểm tra tính hợp lệ dữ liệu gửi lên từ biểu mẫu lập đơn hàng
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'promo_code' => 'nullable|string',
            'payment_type' => 'required|in:FULL,DEPOSIT',
            'payment_method' => ['required', Rule::in(SystemSetting::enabledPaymentCodes())],
            'notes' => 'nullable|string|max:1000',
        ]);

        // Nạp xe và tự động khởi tạo hồ sơ khách hàng nếu tài khoản chưa có bản ghi Customer
        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $user = Auth::user();
        $customer = $user->customer ?: Customer::create([
            'user_id' => $user->id,
            'customer_code' => 'CUST-' . rand(10000, 99999),
        ]);

        $vehiclePrice = (float) $vehicle->selling_price;
        $discountAmount = 0;
        $promotionId = null;

        // Xác thực và áp dụng chiết khấu mã khuyến mãi nếu hợp lệ với giá trị xe
        if (!empty($validated['promo_code'])) {
            $promo = Promotion::where('code', $validated['promo_code'])->first();
            if ($promo && $promo->isValidForAmount($vehiclePrice)) {
                $discountAmount = $promo->calculateDiscount($vehiclePrice);
                $promotionId = $promo->id;
                $promo->increment('usage_count');
            }
        }

        // Tính lại toàn bộ chi phí phía máy chủ (không tin tưởng số tiền gửi từ trình duyệt)
        $registrationFee = $vehiclePrice * 0.10;
        $insuranceFee = 45000000;
        $serviceFee = 15000000;
        $vatAmount = $vehiclePrice * 0.10;
        $totalAmount = ($vehiclePrice - $discountAmount) + $registrationFee + $insuranceFee + $serviceFee;

        // Nếu đơn hàng chuyển đổi từ phiếu đặt cọc đã thanh toán thì tự động khấu trừ tiền cọc
        $paidAmount = 0;
        if (!empty($validated['reservation_id'])) {
            $reservation = Reservation::find($validated['reservation_id']);
            if ($reservation && $reservation->payment_status === 'PAID') {
                $paidAmount = (float) $reservation->deposit_amount;
                $reservation->update(['status' => 'CONVERTED_TO_ORDER']);
            }
        }

        // Sinh mã đơn hàng duy nhất và phân công chuyên viên phụ trách tại showroom của xe
        $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $consultant = Employee::where('showroom_id', $vehicle->showroom_id)->first() ?: Employee::first();

        // Lưu đơn hàng vào bảng orders
        $order = Order::create([
            'order_code' => $orderCode,
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'showroom_id' => $vehicle->showroom_id ?: 1,
            'consultant_id' => $consultant?->id,
            'reservation_id' => $validated['reservation_id'] ?? null,
            'promotion_id' => $promotionId,
            'vehicle_price' => $vehiclePrice,
            'discount_amount' => $discountAmount,
            'registration_fee' => $registrationFee,
            'insurance_fee' => $insuranceFee,
            'service_fee' => $serviceFee,
            'vat_amount' => $vatAmount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'status' => 'PENDING',
            'payment_status' => $paidAmount >= $totalAmount ? 'FULLY_PAID' : ($paidAmount > 0 ? 'PARTIAL' : 'UNPAID'),
            'delivery_status' => 'PENDING',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Tự động phát hành hóa đơn VAT gắn với đơn hàng vừa tạo
        Invoice::create([
            'invoice_number' => 'INV-' . date('Ymd') . '-' . rand(1000, 9999),
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'subtotal' => $vehiclePrice - $discountAmount,
            'tax_rate' => 10.0,
            'tax_amount' => $vatAmount,
            'total_amount' => $totalAmount,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'status' => $paidAmount >= $totalAmount ? 'PAID' : 'ISSUED',
        ]);

        // Chuyển trạng thái xe trong kho sang RESERVED (đã giữ chỗ) để tránh bán trùng số VIN
        $vehicle->update(['status' => 'RESERVED']);

        AuditLog::log('CREATE_ORDER', 'ORDER', $order->id);

        // Chuyển sang bước thanh toán cho đơn hàng
        return redirect()->route('payments.checkout', [
            'type' => 'order',
            'id' => $order->id,
        ]);
    }

    /**
     * Hiển thị chi tiết một đơn hàng mua xe kèm tiến độ thanh toán và bàn giao.
     */
    public function show($id)
    {
        $order = Order::with([
            'vehicle.variant.model.brand',
            'vehicle.primaryImage',
            'showroom',
            'customer.user',
            'consultant.user',
            'promotion',
            'payments',
            'invoice',
            'delivery',
        ])->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Hiển thị danh sách lịch sử đơn hàng cá nhân của khách hàng đang đăng nhập.
     */
    public function myOrders()
    {
        $customer = Auth::user()->customer;
        $orders = $customer ? Order::with(['vehicle.variant.model.brand', 'showroom', 'invoice'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10) : collect();

        return view('orders.index', compact('orders'));
    }

    /**
     * Hiển thị giao diện xem và in hóa đơn VAT điện tử của đơn hàng.
     */
    public function invoice($id)
    {
        $order = Order::with(['customer.user', 'vehicle.variant.model.brand', 'showroom', 'invoice'])->findOrFail($id);

        return view('orders.invoice', compact('order'));
    }
}
