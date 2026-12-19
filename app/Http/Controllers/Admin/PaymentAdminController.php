<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

// Controller quản lý và xác nhận các giao dịch thanh toán của khách hàng
class PaymentAdminController extends Controller
{
    // Hiển thị danh sách lịch sử thanh toán
    public function index()
    {
        $payments = Payment::with(['customer.user', 'reservation.vehicle', 'order.vehicle'])
            ->latest()
            ->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    // Xác nhận thu tiền mặt cho phiếu thanh toán đang chờ và cập nhật đơn đặt cọc/đơn hàng liên quan
    public function confirm(Payment $payment)
    {
        if ($payment->status !== 'PENDING') {
            return back()->with('error', 'Phiếu này đã được xử lý trước đó.');
        }

        // Thực hiện cập nhật đồng bộ trong transaction để đảm bảo toàn vẹn dữ liệu
        DB::transaction(function () use ($payment): void {
            $payment->refresh();
            if ($payment->status !== 'PENDING') {
                return;
            }

            // Đánh dấu giao dịch đã thu tiền thành công
            $payment->update([
                'status' => 'SUCCESS',
                'paid_at' => now(),
                'notes' => trim($payment->notes . ' — Đã thu tiền mặt tại văn phòng'),
            ]);

            // Nếu gắn với phiếu giữ xe, cập nhật trạng thái đã cọc và giữ xe
            if ($payment->reservation) {
                $payment->reservation->update([
                    'status' => 'PAID',
                    'payment_status' => 'PAID',
                ]);
                $payment->reservation->vehicle?->update(['status' => 'RESERVED']);
            }

            // Nếu gắn với đơn hàng, cộng dồn số tiền đã thanh toán và cập nhật hóa đơn khi đủ tiền
            if ($payment->order) {
                $order = $payment->order;
                $newPaid = min((float) $order->total_amount, (float) $order->paid_amount + (float) $payment->amount);
                $newStatus = $newPaid >= (float) $order->total_amount ? 'FULLY_PAID' : 'PARTIAL';
                $order->update([
                    'paid_amount' => $newPaid,
                    'payment_status' => $newStatus,
                    'status' => $newStatus === 'FULLY_PAID' ? 'PROCESSING' : $order->status,
                ]);
                if ($order->invoice && $newStatus === 'FULLY_PAID') {
                    $order->invoice->update(['status' => 'PAID']);
                }
            }

            AuditLog::log('CONFIRM_CASH_PAYMENT', 'PAYMENT', $payment->id);
        });

        return back()->with('success', 'Đã xác nhận thu tiền mặt và cập nhật trạng thái đặt cọc.');
    }
}
