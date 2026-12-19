<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

// Controller quản lý và tra cứu nhật ký thao tác hệ thống (Audit Log)
class AuditLogAdminController extends Controller
{
    // Hiển thị danh sách nhật ký hệ thống kèm bộ lọc tìm kiếm
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        // Lọc theo module nghiệp vụ
        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }

        // Lọc theo loại hành động
        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        // Tìm kiếm theo địa chỉ IP, hành động hoặc thông tin người thực hiện
        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->input('keyword')) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('ip_address', 'LIKE', $kw)
                  ->orWhere('action', 'LIKE', $kw)
                  ->orWhereHas('user', function ($qu) use ($kw) {
                      $qu->where('full_name', 'LIKE', $kw)
                         ->orWhere('email', 'LIKE', $kw);
                  });
            });
        }

        $logs = $query->latest()->paginate(25)->withQueryString();

        return view('admin.audit-logs.index', compact('logs'));
    }
}
