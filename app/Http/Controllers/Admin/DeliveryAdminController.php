<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Delivery;
use App\Models\Employee;
use App\Models\Order;
use Illuminate\Http\Request;

// Controller quản lý lịch trình và quy trình bàn giao xe cho khách hàng
class DeliveryAdminController extends Controller
{
    // Hiển thị danh sách các lịch bàn giao xe
    public function index(Request $request)
    {
        $deliveries = Delivery::with(['order.customer.user', 'vehicle.variant.model.brand', 'deliverer.user'])
            ->latest('delivery_date')
            ->paginate(15);

        return view('admin.deliveries.index', compact('deliveries'));
    }

    // Hiển thị biểu mẫu tạo lịch bàn giao xe cho một đơn hàng
    public function create(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::with(['vehicle.variant.model.brand', 'customer.user'])->findOrFail($orderId);
        $employees = Employee::with('user')->where('status', 'ACTIVE')->get();

        return view('admin.deliveries.create', compact('order', 'employees'));
    }

    // Lưu lịch bàn giao xe mới, cập nhật trạng thái đơn hàng và ghi nhật ký hệ thống
    public function store(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào từ biểu mẫu xếp lịch bàn giao
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'delivery_date' => 'required|date',
            'delivery_location' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:150',
            'recipient_phone' => 'required|string|max:20',
            'license_plate' => 'nullable|string|max:20',
            'odometer_reading' => 'required|integer|min:0',
            'delivered_by' => 'nullable|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        // Khởi tạo mã phiếu bàn giao duy nhất theo ngày
        $deliveryCode = 'DEL-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Tạo bản ghi bàn giao kèm danh sách kiểm tra (checklist) mặc định
        $delivery = Delivery::create([
            'delivery_code' => $deliveryCode,
            'order_id' => $order->id,
            'vehicle_id' => $order->vehicle_id,
            'delivery_date' => $validated['delivery_date'],
            'delivery_location' => $validated['delivery_location'],
            'recipient_name' => $validated['recipient_name'],
            'recipient_phone' => $validated['recipient_phone'],
            'license_plate' => $validated['license_plate'] ?? null,
            'odometer_reading' => $validated['odometer_reading'],
            'status' => 'SCHEDULED',
            'handover_checklist' => [
                'pdi_inspected' => true,
                'two_keys_delivered' => true,
                'warranty_book' => true,
                'registration_papers' => true,
                'car_cleaned_polished' => true,
            ],
            'delivered_by' => $validated['delivered_by'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Cập nhật trạng thái giao xe trên đơn hàng và ghi audit log
        $order->update(['delivery_status' => 'SCHEDULED']);

        AuditLog::log('SCHEDULE_DELIVERY', 'DELIVERY', $delivery->id);

        return redirect()->route('admin.deliveries.index')->with('success', 'Đã xếp lịch bàn giao xe thành công!');
    }

    // Cập nhật trạng thái bàn giao xe và đồng bộ trạng thái đơn hàng/xe khi hoàn tất
    public function updateStatus(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:SCHEDULED,DELIVERING,COMPLETED,CANCELLED',
            'notes' => 'nullable|string|max:1000',
        ]);

        $delivery->update($validated);

        // Khi bàn giao hoàn tất, chuyển đơn hàng sang hoàn thành và đánh dấu xe đã bán
        if ($validated['status'] === 'COMPLETED') {
            $delivery->order->update([
                'status' => 'COMPLETED',
                'delivery_status' => 'DELIVERED',
            ]);
            $delivery->vehicle->update(['status' => 'SOLD']);
        }

        AuditLog::log('UPDATE_DELIVERY_STATUS', 'DELIVERY', $delivery->id);

        return back()->with('success', 'Cập nhật trạng thái bàn giao xe thành công!');
    }
}
