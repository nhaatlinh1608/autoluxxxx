<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Controller xử lý toàn bộ luồng thanh toán của AutoLux:
 * - Hỗ trợ thanh toán cho cả Phiếu đặt cọc giữ xe (reservation) và Đơn hàng mua xe (order).
 * - Hỗ trợ cổng thanh toán trực tuyến (VNPAY, MoMo, Chuyển khoản QR) và đăng ký tiền mặt tại văn phòng.
 * - Kiểm soát quyền sở hữu tài nguyên khách hàng (IDOR protection) kết hợp quyền quản trị RBAC.
 */
class PaymentController extends Controller
{
    /**
     * Hiển thị màn hình cổng thanh toán (Checkout) theo loại giao dịch (đặt cọc hoặc đơn hàng).
     */
    public function checkout(Request $request)
    {
        $type = $request->input('type'); // Giá trị: 'order' hoặc 'reservation'
        $id = $request->input('id');

        // Nạp đối tượng cần thanh toán và kiểm tra quyền sở hữu của người dùng hiện tại
        if ($type === 'reservation') {
            $reservation = Reservation::with(['vehicle.variant.model.brand', 'customer.user'])->findOrFail($id);
            $this->authorizeCustomerResource($reservation->customer_id);
            $amount = $reservation->deposit_amount;
            $title = 'Đặt cọc xe #' . $reservation->vehicle->stock_code;
            $order = null;
        } else {
            $order = Order::with(['vehicle.variant.model.brand', 'customer.user'])->findOrFail($id);
            $this->authorizeCustomerResource($order->customer_id);
            $amount = $order->total_amount - $order->paid_amount;
            $title = 'Thanh toán đơn hàng xe #' . $order->vehicle->stock_code;
            $reservation = null;
        }

        // Lấy danh sách các phương thức thanh toán đang kích hoạt trong cài đặt quản trị
        $paymentMethods = SystemSetting::paymentMethods(true);
        $selectedMethod = $reservation?->payment_method;

        return view('payments.checkout', compact(
            'type',
            'id',
            'order',
            'reservation',
            'amount',
            'title',
            'paymentMethods',
            'selectedMethod'
        ));
    }

    /**
     * Xử lý xác nhận giao dịch thanh toán, lưu bảng payments và cập nhật trạng thái đơn/đặt cọc/hóa đơn.
     */
    public function process(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:order,reservation',
            'id' => 'required|integer',
            'payment_method' => ['required', Rule::in(SystemSetting::enabledPaymentCodes())],
            'cash_office' => ['nullable', 'string', 'max:30'],
        ]);

        $type = $validated['type'];
        $id = $validated['id'];
        $method = $validated['payment_method'];
        $paymentMethod = collect(SystemSetting::paymentMethods(true))->firstWhere('code', $method);
        $isCash = ($paymentMethod['type'] ?? '') === 'cash';
        $cashOffice = null;

        // Nếu chọn hình thức tiền mặt tại văn phòng, bắt buộc chọn đúng văn phòng đang mở
        if ($isCash) {
            $cashOffice = collect($paymentMethod['cash_offices'] ?? [])
                ->where('enabled', true)
                ->firstWhere('code', strtoupper((string) ($validated['cash_office'] ?? '')));
            if (!$cashOffice) {
                throw ValidationException::withMessages([
                    'cash_office' => 'Vui lòng chọn khu vực TP.HCM hoặc Đà Nẵng để thanh toán tiền mặt.',
                ]);
            }
        }

        // Sinh mã tham chiếu giao dịch và mã phiếu thanh toán duy nhất
        $txnRef = 'TXN_' . strtoupper($method) . '_' . date('YmdHis') . '_' . rand(100, 999);
        $payCode = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Nhánh 1: Thanh toán tiền đặt cọc giữ chỗ xe
        if ($type === 'reservation') {
            $reservation = Reservation::findOrFail($id);
            $this->authorizeCustomerResource($reservation->customer_id);
            abort_if($reservation->payment_status === 'PAID', 422, 'Khoản đặt cọc này đã được thanh toán.');
            $amount = (float) $reservation->deposit_amount;

            $payment = Payment::create([
                'payment_code' => $payCode,
                'reservation_id' => $reservation->id,
                'customer_id' => $reservation->customer_id,
                'amount' => $amount,
                'payment_method' => $method,
                'transaction_reference' => $txnRef,
                'status' => $isCash ? 'PENDING' : 'SUCCESS',
                'notes' => $isCash ? 'Đăng ký thanh toán tiền cọc tại văn phòng' : 'Thanh toán tiền đặt cọc giữ xe',
                'gateway_response' => [
                    'gateway' => $method,
                    'transaction_no' => $txnRef,
                    'response_code' => '00',
                    'message' => $isCash ? 'Chờ khách hàng thanh toán tại văn phòng' : 'Giao dịch thành công',
                    'cash_office' => $cashOffice,
                ],
                'paid_at' => $isCash ? null : now(),
            ]);

            // Với giao dịch tiền mặt, chờ nhân viên thu ngân đối soát và xác nhận trong trang Admin
            if ($isCash) {
                AuditLog::log('REQUEST_CASH_DEPOSIT', 'PAYMENT', $payment->id);

                return redirect()->route('payments.receipt', $payment->id)
                    ->with('success', 'Đã đăng ký thanh toán tiền mặt. Vui lòng đến văn phòng theo thông tin hướng dẫn.');
            }

            // Thanh toán trực tuyến thành công → cập nhật phiếu đặt cọc và giữ trạng thái xe RESERVED
            $reservation->update([
                'status' => 'PAID',
                'payment_status' => 'PAID',
            ]);

            $reservation->vehicle->update(['status' => 'RESERVED']);

            AuditLog::log('PAYMENT_RESERVATION', 'PAYMENT', $payment->id);

            return redirect()->route('payments.receipt', $payment->id)
                ->with('success', 'Giao dịch thanh toán đặt cọc thành công!');
        }

        // Nhánh 2: Thanh toán số tiền còn lại của đơn hàng mua xe
        $order = Order::findOrFail($id);
        $this->authorizeCustomerResource($order->customer_id);
        $amount = max(0, (float) $order->total_amount - (float) $order->paid_amount);
        abort_if($amount < 1000, 422, 'Đơn hàng này đã được thanh toán đầy đủ.');

        $payment = Payment::create([
            'payment_code' => $payCode,
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'amount' => $amount,
            'payment_method' => $method,
            'transaction_reference' => $txnRef,
            'status' => $isCash ? 'PENDING' : 'SUCCESS',
            'notes' => $isCash ? 'Đăng ký thanh toán hợp đồng tại văn phòng' : 'Thanh toán hợp đồng mua xe AutoLux',
            'gateway_response' => [
                'gateway' => $method,
                'transaction_no' => $txnRef,
                'response_code' => '00',
                'message' => $isCash ? 'Chờ khách hàng thanh toán tại văn phòng' : 'Giao dịch thành công',
                'cash_office' => $cashOffice,
            ],
            'paid_at' => $isCash ? null : now(),
        ]);

        if ($isCash) {
            AuditLog::log('REQUEST_CASH_ORDER_PAYMENT', 'PAYMENT', $payment->id);

            return redirect()->route('payments.receipt', $payment->id)
                ->with('success', 'Đã đăng ký thanh toán tiền mặt. Vui lòng đến văn phòng theo thông tin hướng dẫn.');
        }

        // Cập nhật số tiền đã thanh toán, trạng thái đơn hàng và tự động đánh dấu hóa đơn VAT đã thanh toán
        $newPaid = $order->paid_amount + $amount;
        $newPaymentStatus = $newPaid >= $order->total_amount ? 'FULLY_PAID' : 'PARTIAL';
        $order->update([
            'paid_amount' => $newPaid,
            'payment_status' => $newPaymentStatus,
            'status' => $newPaymentStatus === 'FULLY_PAID' ? 'PROCESSING' : $order->status,
        ]);

        if ($order->invoice && $newPaymentStatus === 'FULLY_PAID') {
            $order->invoice->update(['status' => 'PAID']);
        }

        AuditLog::log('PAYMENT_ORDER', 'PAYMENT', $payment->id);

        return redirect()->route('payments.receipt', $payment->id)
            ->with('success', 'Giao dịch thanh toán thành công!');
    }

    /**
     * Hiển thị biên lai xác nhận giao dịch thanh toán cho khách hàng.
     */
    public function receipt($id)
    {
        $payment = Payment::with([
            'order.vehicle.variant.model.brand',
            'reservation.vehicle.variant.model.brand',
            'customer.user',
        ])->findOrFail($id);

        $this->authorizeCustomerResource($payment->customer_id);
        $paymentMethod = collect(SystemSetting::paymentMethods())->firstWhere('code', $payment->payment_method);
        $cashOffice = $payment->gateway_response['cash_office'] ?? null;

        return view('payments.receipt', compact('payment', 'paymentMethod', 'cashOffice'));
    }

    /**
     * Kiểm tra quyền truy cập tài nguyên giao dịch (chống truy cập trái phép IDOR).
     * Chỉ chủ sở hữu hồ sơ khách hàng hoặc Super Admin / Showroom Manager mới được phép xem/xử lý.
     */
    private function authorizeCustomerResource(int|string|null $customerId): void
    {
        $user = Auth::user();
        $ownsResource = $user?->customer
            && (string) $user->customer->getKey() === (string) $customerId;

        abort_unless($ownsResource || $user?->hasFullAdminAccess(), 403);
    }
}
