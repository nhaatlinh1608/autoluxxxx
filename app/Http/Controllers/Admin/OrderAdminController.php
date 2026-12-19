<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Controller quản trị đơn hàng mua xe trong khu vực Admin.
 * Phân quyền RBAC:
 * - Xem danh sách & chi tiết đơn hàng: toàn bộ nhân sự nội bộ.
 * - Cập nhật trạng thái đơn hàng / thanh toán / giao xe: SUPER_ADMIN, SHOWROOM_MANAGER, SALES_CONSULTANT.
 */
class OrderAdminController extends Controller
{
    /**
     * Hiển thị danh sách đơn hàng kèm bộ lọc trạng thái đơn, trạng thái thanh toán, từ khóa và phân trang.
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer.user', 'vehicle.variant.model.brand', 'showroom']);

        // Lọc theo trạng thái xử lý đơn hàng
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Lọc theo trạng thái thanh toán (UNPAID, PARTIAL, FULLY_PAID, REFUNDED)
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        // Tìm kiếm theo mã đơn hàng, họ tên hoặc số điện thoại khách hàng
        if ($request->filled('keyword')) {
            $kw = '%' . trim((string) $request->input('keyword')) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('order_code', 'LIKE', $kw)
                    ->orWhereHas('customer.user', function ($qu) use ($kw) {
                        $qu->where('full_name', 'LIKE', $kw)
                            ->orWhere('phone', 'LIKE', $kw);
                    });
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Hiển thị hồ sơ chi tiết của một đơn hàng (thông tin xe, khách hàng, thanh toán, hóa đơn và giao xe).
     */
    public function show($id)
    {
        $order = Order::with([
            'customer.user',
            'vehicle.variant.model.brand',
            'showroom',
            'consultant.user',
            'payments',
            'invoice',
            'delivery',
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Cập nhật đồng bộ trạng thái xử lý đơn, trạng thái thanh toán, giao xe và tự động chuyển xe sang SOLD.
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Kiểm tra các giá trị trạng thái hợp lệ theo vòng đời đơn hàng
        $validated = $request->validate([
            'status' => 'required|in:PENDING,CONFIRMED,PROCESSING,COMPLETED,CANCELLED',
            'payment_status' => 'required|in:UNPAID,PARTIAL,FULLY_PAID,REFUNDED',
            'delivery_status' => 'required|in:PENDING,SCHEDULED,DELIVERED,CANCELLED',
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldValues = $order->toArray();
        $order->update($validated);

        // Khi đơn hàng hoàn tất hoặc đã bàn giao xe thành công, tự động đánh dấu xe ĐÃ BÁN (SOLD)
        if ($validated['status'] === 'COMPLETED' || $validated['delivery_status'] === 'DELIVERED') {
            $order->vehicle->update(['status' => 'SOLD']);
        }

        // Lưu lịch sử thay đổi trạng thái đơn hàng vào AuditLog phục vụ truy vết
        AuditLog::log('UPDATE_ORDER_STATUS', 'ORDER', $order->id, $oldValues, $order->toArray());

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng thành công!');
    }
}
