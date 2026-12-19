<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controller quản lý khách hàng tiềm năng (CRM Leads) và lịch sử chăm sóc
class LeadAdminController extends Controller
{
    // Hiển thị danh sách khách hàng tiềm năng kèm bộ lọc trạng thái, mức độ ưu tiên và từ khóa
    public function index(Request $request)
    {
        $query = Lead::with(['preferredVariant.model.brand', 'assignedEmployee.user', 'showroom']);

        // Lọc theo trạng thái xử lý và mức độ ưu tiên
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        // Tìm kiếm theo tên, số điện thoại hoặc mã lead
        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->input('keyword')) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('full_name', 'LIKE', $kw)
                  ->orWhere('phone', 'LIKE', $kw)
                  ->orWhere('lead_code', 'LIKE', $kw);
            });
        }

        $leads = $query->latest()->paginate(15)->withQueryString();

        return view('admin.leads.index', compact('leads'));
    }

    // Hiển thị chi tiết một khách hàng tiềm năng cùng nhật ký tương tác
    public function show($id)
    {
        $lead = Lead::with([
            'preferredVariant.model.brand',
            'assignedEmployee.user',
            'showroom',
            'activities.employee.user',
        ])->findOrFail($id);

        $employees = Employee::with('user')->where('status', 'ACTIVE')->get();

        return view('admin.leads.show', compact('lead', 'employees'));
    }

    // Thêm một hoạt động chăm sóc mới cho khách hàng tiềm năng
    public function addActivity(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'activity_type' => 'required|in:CALL,MEETING,TEST_DRIVE,EMAIL,QUOTE,NOTE',
            'summary' => 'required|string|max:255',
            'details' => 'nullable|string|max:1000',
            'interaction_date' => 'required|date',
            'next_follow_up' => 'nullable|date',
        ]);

        $employee = Auth::user()->employee ?: Employee::first();

        LeadActivity::create([
            'lead_id' => $lead->id,
            'employee_id' => $employee?->id,
            'activity_type' => $validated['activity_type'],
            'summary' => $validated['summary'],
            'details' => $validated['details'] ?? null,
            'interaction_date' => $validated['interaction_date'],
            'next_follow_up' => $validated['next_follow_up'] ?? null,
        ]);

        AuditLog::log('ADD_LEAD_ACTIVITY', 'CRM', $lead->id);

        return back()->with('success', 'Đã ghi nhận nhật ký chăm sóc khách hàng thành công!');
    }

    // Cập nhật trạng thái, độ ưu tiên và nhân viên phụ trách khách hàng tiềm năng
    public function updateStatus(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:NEW,CONTACTED,QUALIFIED,PROPOSAL,NEGOTIATION,WON,LOST',
            'priority' => 'required|in:LOW,MEDIUM,HIGH,URGENT',
            'assigned_employee_id' => 'nullable|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $old = $lead->toArray();
        $lead->update($validated);

        AuditLog::log('UPDATE_LEAD', 'CRM', $lead->id, $old, $lead->toArray());

        return back()->with('success', 'Cập nhật thông tin khách hàng tiềm năng thành công!');
    }
}
