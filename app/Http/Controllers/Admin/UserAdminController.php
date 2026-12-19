<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Showroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Controller quản lý toàn bộ tài khoản người dùng và phân quyền RBAC trong trang Admin.
 * Quyền truy cập: chỉ SUPER_ADMIN và SHOWROOM_MANAGER.
 * Bao gồm: tìm kiếm/lọc tài khoản, tạo/sửa user, đặt lại mật khẩu nhân viên, khóa/mở khóa và cấp VIP.
 */
class UserAdminController extends Controller
{
    /**
     * Danh sách các mã vai trò thuộc nhóm nhân sự nội bộ của Showroom AutoLux.
     */
    private const STAFF_ROLES = [
        'SUPER_ADMIN',
        'SHOWROOM_MANAGER',
        'SALES_CONSULTANT',
        'SERVICE_STAFF',
    ];

    /**
     * Hiển thị danh sách người dùng kèm bộ lọc từ khóa, vai trò, trạng thái khóa, VIP và thẻ thống kê KPI.
     */
    public function index(Request $request)
    {
        $query = User::query()->with(['roles', 'customer', 'employee.showroom']);

        // Lọc theo từ khóa họ tên, email, số điện thoại hoặc tên tài khoản
        if ($request->filled('keyword')) {
            $keyword = '%' . trim((string) $request->input('keyword')) . '%';
            $query->where(function ($userQuery) use ($keyword) {
                $userQuery->where('full_name', 'LIKE', $keyword)
                    ->orWhere('email', 'LIKE', $keyword)
                    ->orWhere('phone', 'LIKE', $keyword)
                    ->orWhere('username', 'LIKE', $keyword);
            });
        }

        // Lọc theo vai trò RBAC
        if ($request->filled('role')) {
            $query->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', $request->input('role')));
        }

        // Lọc theo trạng thái hoạt động (ACTIVE / LOCKED)
        if ($request->input('status') === 'ACTIVE') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'LOCKED') {
            $query->where('is_active', false);
        }

        // Lọc riêng nhóm khách hàng thành viên VIP
        if ($request->boolean('vip')) {
            $query->whereHas('customer', fn ($customerQuery) => $customerQuery->where('is_vip', true));
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::orderBy('id')->get();

        // Thống kê nhanh phân bổ nhân sự và khách hàng cho dải KPI đầu trang
        $stats = [
            'total' => User::count(),
            'staff' => User::whereHas('roles', fn ($q) => $q->whereIn('name', self::STAFF_ROLES))->count(),
            'customers' => User::whereHas('roles', fn ($q) => $q->where('name', 'CUSTOMER'))->count(),
            'vip' => Customer::where('is_vip', true)->count(),
            'locked' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'stats'));
    }

    /**
     * Hiển thị biểu mẫu tạo mới tài khoản nhân sự hoặc khách hàng.
     */
    public function create()
    {
        $roles = Role::orderBy('id')->get();
        $showrooms = Showroom::where('status', 'ACTIVE')->orderBy('name')->get();

        return view('admin.users.create', compact('roles', 'showrooms'));
    }

    /**
     * Tạo mới tài khoản người dùng trong DB Transaction, gán vai trò và khởi tạo hồ sơ nghiệp vụ tương ứng.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role_id' => ['required', Rule::exists('roles', 'id')],
            'showroom_id' => ['nullable', Rule::exists('showrooms', 'id')],
            'department' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        // Dùng Transaction đảm bảo bảng users, role_user và customers/employees đồng bộ hoàn toàn
        $user = DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'full_name' => $validated['full_name'],
                'username' => $this->uniqueUsername($validated['email']),
                'email' => mb_strtolower($validated['email']),
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            $user->roles()->sync([$role->id]);

            if ($role->name === 'CUSTOMER') {
                Customer::create([
                    'user_id' => $user->id,
                    'customer_code' => $this->uniqueCustomerCode(),
                ]);
            } else {
                Employee::create([
                    'user_id' => $user->id,
                    'showroom_id' => $validated['showroom_id'] ?? null,
                    'employee_code' => $this->uniqueEmployeeCode(),
                    'department' => $validated['department'] ?? null,
                    'position' => $validated['position'] ?? null,
                    'hire_date' => now()->toDateString(),
                    'support_status' => 'OFFLINE',
                    'status' => 'ACTIVE',
                ]);
            }

            return $user;
        });

        AuditLog::log('CREATE_USER', 'USER', $user->id, null, [
            'email' => $user->email,
            'role' => $role->name,
        ]);

        return redirect()->route('admin.users.edit', $user)
            ->with('success', 'Đã tạo tài khoản mới thành công.');
    }

    /**
     * Hiển thị biểu mẫu chỉnh sửa thông tin và vai trò của một tài khoản.
     */
    public function edit(User $user)
    {
        $user->load(['roles', 'customer', 'employee.showroom']);
        $roles = Role::orderBy('id')->get();
        $showrooms = Showroom::where('status', 'ACTIVE')->orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles', 'showrooms'));
    }

    /**
     * Cập nhật thông tin tài khoản, vai trò RBAC và hồ sơ công tác nhân viên kèm các quy tắc bảo vệ an toàn.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'role_id' => ['required', Rule::exists('roles', 'id')],
            'showroom_id' => ['nullable', Rule::exists('showrooms', 'id')],
            'department' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
        ]);

        $currentRole = $user->roles()->first();
        $targetRole = Role::findOrFail($validated['role_id']);
        $currentIsCustomer = $currentRole?->name === 'CUSTOMER';
        $targetIsCustomer = $targetRole->name === 'CUSTOMER';

        // Ràng buộc nghiệp vụ: không cho chuyển đổi chéo giữa tài khoản Khách hàng và Nhân viên
        if ($currentIsCustomer !== $targetIsCustomer) {
            return back()->withInput()->withErrors([
                'role_id' => 'Không thể chuyển trực tiếp tài khoản khách hàng thành nhân viên hoặc ngược lại vì tài khoản đã có dữ liệu nghiệp vụ.',
            ]);
        }

        // Bảo vệ an toàn: không cho tự thay đổi vai trò của chính mình
        if ($user->is($request->user()) && $currentRole?->id !== $targetRole->id) {
            return back()->withInput()->withErrors(['role_id' => 'Bạn không thể tự thay đổi vai trò của chính mình.']);
        }

        // Bảo vệ an toàn: hệ thống luôn phải giữ ít nhất một Super Admin đang hoạt động
        if ($currentRole?->name === 'SUPER_ADMIN' && $targetRole->name !== 'SUPER_ADMIN') {
            $activeSuperAdmins = User::where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->where('name', 'SUPER_ADMIN'))
                ->count();

            if ($activeSuperAdmins <= 1) {
                return back()->withInput()->withErrors(['role_id' => 'Hệ thống phải luôn còn ít nhất một Super Admin đang hoạt động.']);
            }
        }

        $oldValues = [
            'full_name' => $user->full_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $currentRole?->name,
        ];

        // Đồng bộ cập nhật bảng users, role_user và employees trong Transaction
        DB::transaction(function () use ($validated, $targetRole, $user) {
            $user->update([
                'full_name' => $validated['full_name'],
                'email' => mb_strtolower($validated['email']),
                'phone' => $validated['phone'] ?? null,
            ]);
            $user->roles()->sync([$targetRole->id]);

            if ($targetRole->name !== 'CUSTOMER') {
                $employee = $user->employee()->firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'employee_code' => $this->uniqueEmployeeCode(),
                        'hire_date' => now()->toDateString(),
                        'support_status' => 'OFFLINE',
                        'status' => 'ACTIVE',
                    ]
                );

                $employee->update([
                    'showroom_id' => $validated['showroom_id'] ?? null,
                    'department' => $validated['department'] ?? null,
                    'position' => $validated['position'] ?? null,
                ]);
            }
        });

        AuditLog::log('UPDATE_USER', 'USER', $user->id, $oldValues, [
            'full_name' => $user->full_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $targetRole->name,
        ]);

        return back()->with('success', 'Đã cập nhật tài khoản thành công.');
    }

    /**
     * Đặt lại mật khẩu mới cho tài khoản nhân sự nội bộ và thu hồi toàn bộ phiên đăng nhập cũ.
     */
    public function updatePassword(Request $request, User $user)
    {
        if (!$user->hasRole(self::STAFF_ROLES)) {
            return back()->with('error', 'Chức năng này chỉ dùng để đổi mật khẩu tài khoản nhân viên.');
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        // Xóa các session cũ của nhân viên để buộc đăng nhập lại bằng mật khẩu mới
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->when($user->is($request->user()), fn ($query) => $query->where('id', '!=', $request->session()->getId()))
            ->delete();

        AuditLog::log('RESET_STAFF_PASSWORD', 'USER', $user->id, null, [
            'password_changed' => true,
        ]);

        return back()->with('success', 'Đã đổi mật khẩu nhân viên và đăng xuất các phiên đăng nhập cũ.');
    }

    /**
     * Khóa hoặc mở khóa tài khoản người dùng và ngắt các phiên đăng nhập khi tài khoản bị khóa.
     */
    public function toggleStatus(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        }

        if ($user->hasRole('SUPER_ADMIN') && $user->is_active) {
            $activeSuperAdmins = User::where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->where('name', 'SUPER_ADMIN'))
                ->count();

            if ($activeSuperAdmins <= 1) {
                return back()->with('error', 'Không thể khóa Super Admin duy nhất đang hoạt động.');
            }
        }

        $oldStatus = $user->is_active;
        $user->update(['is_active' => !$user->is_active]);

        if (!$user->is_active) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        AuditLog::log('TOGGLE_USER_STATUS', 'USER', $user->id, ['is_active' => $oldStatus], ['is_active' => $user->is_active]);

        return back()->with('success', $user->is_active ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản và kết thúc các phiên đăng nhập.');
    }

    /**
     * Cấp mới hoặc thu hồi đặc quyền thành viên VIP của khách hàng.
     */
    public function toggleVip(User $user)
    {
        if (!$user->hasRole('CUSTOMER') || !$user->customer) {
            return back()->with('error', 'Chỉ tài khoản khách hàng mới có thể được cấp thành viên VIP.');
        }

        $oldVip = $user->customer->is_vip;
        $user->customer->update([
            'is_vip' => !$oldVip,
            'vip_since' => $oldVip ? null : now(),
        ]);

        AuditLog::log('TOGGLE_VIP_MEMBERSHIP', 'CUSTOMER', $user->customer->id, ['is_vip' => $oldVip], ['is_vip' => !$oldVip]);

        return back()->with('success', $oldVip ? 'Đã thu hồi thành viên VIP.' : 'Đã cấp thành viên VIP cho khách hàng.');
    }

    /**
     * Sinh tên đăng nhập duy nhất dựa trên phần tiền tố địa chỉ email.
     */
    private function uniqueUsername(string $email): string
    {
        $base = Str::limit(Str::slug(Str::before($email, '@'), '_') ?: 'autolux_user', 40, '');
        $username = $base;

        while (User::withTrashed()->where('username', $username)->exists()) {
            $username = $base . '_' . Str::lower(Str::random(5));
        }

        return $username;
    }

    /**
     * Sinh mã khách hàng duy nhất định dạng CUST-XXXXXXXX.
     */
    private function uniqueCustomerCode(): string
    {
        do {
            $code = 'CUST-' . Str::upper(Str::random(8));
        } while (Customer::where('customer_code', $code)->exists());

        return $code;
    }

    /**
     * Sinh mã nhân viên duy nhất định dạng EMP-XXXXXXXX.
     */
    private function uniqueEmployeeCode(): string
    {
        do {
            $code = 'EMP-' . Str::upper(Str::random(8));
        } while (Employee::where('employee_code', $code)->exists());

        return $code;
    }
}
