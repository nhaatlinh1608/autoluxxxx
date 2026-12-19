<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\Employee;
use App\Models\Lead;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller tiếp nhận yêu cầu tư vấn từ trang Chi tiết xe và trang Liên hệ.
 * Hỗ trợ gửi biểu mẫu chuẩn lẫn jQuery AJAX JSON và tự động đồng bộ sang CRM Leads.
 */
class ConsultationController extends Controller
{
    /**
     * Kiểm tra dữ liệu, lưu yêu cầu tư vấn mới, phân công chuyên viên và đồng bộ CRM.
     */
    public function store(Request $request)
    {
        // Chuẩn hóa dữ liệu tương thích giữa form Chi tiết xe (customer_notes) và form Liên hệ (message)
        $request->merge([
            'customer_notes' => $request->input('customer_notes', $request->input('message')),
            'preferred_contact' => strtoupper((string) ($request->input('preferred_contact') ?: 'PHONE')),
        ]);

        // Kiểm tra tính hợp lệ dữ liệu với thông báo tiếng Việt thân thiện cho AJAX 422
        $validated = $request->validate([
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'showroom_id' => 'nullable|exists:showrooms,id',
            'full_name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'preferred_contact' => 'nullable|in:PHONE,ZALO,EMAIL',
            'customer_notes' => 'nullable|string|max:1000',
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên quý khách.',
            'full_name.max' => 'Họ và tên không được vượt quá 150 ký tự.',
            'phone.required' => 'Vui lòng nhập số điện thoại để chuyên viên liên hệ.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'vehicle_id.exists' => 'Mẫu xe được chọn không tồn tại trong kho.',
            'showroom_id.exists' => 'Chi nhánh showroom được chọn không hợp lệ.',
            'customer_notes.max' => 'Nội dung ghi chú tối đa 1000 ký tự.',
        ]);

        // Sinh mã yêu cầu tư vấn theo ngày
        $code = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Tự động phân công chuyên viên kinh doanh phụ trách
        $assignedStaff = Employee::where('department', 'LIKE', '%Kinh Doanh%')
            ->orWhere('position', 'LIKE', '%Tư Vấn%')
            ->first();

        $consultation = Consultation::create([
            'consultation_code' => $code,
            'user_id' => Auth::id(),
            'vehicle_id' => $validated['vehicle_id'] ?? null,
            'showroom_id' => $validated['showroom_id'] ?? null,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'preferred_contact' => $validated['preferred_contact'] ?? 'PHONE',
            'status' => 'PENDING',
            'customer_notes' => $validated['customer_notes'] ?? null,
            'assigned_employee_id' => $assignedStaff?->id,
        ]);

        // Đồng bộ tự động sang bảng khách hàng tiềm năng (CRM Leads) để đội ngũ bán hàng theo dõi
        $vehicle = isset($validated['vehicle_id']) ? Vehicle::find($validated['vehicle_id']) : null;
        Lead::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'lead_code' => 'LEAD-' . date('Ymd') . '-' . rand(100, 999),
                'user_id' => Auth::id(),
                'full_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'source' => 'WEBSITE',
                'status' => 'NEW',
                'priority' => 'HIGH',
                'estimated_budget' => $vehicle?->selling_price,
                'preferred_variant_id' => $vehicle?->car_variant_id,
                'showroom_id' => $validated['showroom_id'] ?? $vehicle?->showroom_id,
                'assigned_employee_id' => $assignedStaff?->id,
                'notes' => 'Yêu cầu tư vấn gửi từ website AutoLux: ' . ($validated['customer_notes'] ?: 'Không có ghi chú thêm'),
            ]
        );

        AuditLog::log('CREATE_CONSULTATION', 'CONSULTATION', $consultation->id);

        // Phản hồi JSON sạch cho jQuery AJAX (không tải lại trang)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'id' => $consultation->id,
                'consultation_id' => $consultation->id,
                'code' => $code,
                'message' => 'Yêu cầu tư vấn của quý khách đã được tiếp nhận! Mã hồ sơ: ' . $code . '. Chuyên viên AutoLux sẽ liên hệ trong vòng 15 phút.',
            ]);
        }

        return back()->with('success', 'Yêu cầu tư vấn của quý khách đã được tiếp nhận thành công! Mã yêu cầu: ' . $code);
    }
}
