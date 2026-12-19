<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Controller quản lý toàn bộ luồng xác thực và tài khoản người dùng AutoLux:
 * - Đăng nhập khách hàng & Cổng đăng nhập riêng cho Quản trị viên (/quan-tri).
 * - Đăng ký tài khoản mới và gán tự động vai trò CUSTOMER + hồ sơ khách hàng.
 * - Đăng nhập/liên kết tài khoản bằng Google OAuth (Laravel Socialite).
 * - Quản lý hồ sơ cá nhân, tải lên ảnh đại diện (Avatar) và đổi mật khẩu bảo mật.
 */
class AuthController extends Controller
{
    /**
     * Hiển thị giao diện đăng nhập dành cho khách hàng.
     * Nếu đã đăng nhập trước đó sẽ tự động chuyển về trang chủ hoặc trang đích.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->intended('/');
        }

        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập chung bằng tên tài khoản (username) hoặc địa chỉ email.
     * Sau khi xác thực thành công sẽ ghi nhật ký AuditLog và điều hướng theo vai trò RBAC.
     */
    public function login(Request $request)
    {
        // Chuẩn hóa trường đăng nhập (hỗ trợ cả input name="login" lẫn name="email")
        $request->merge([
            'login' => trim((string) ($request->input('login') ?: $request->input('email'))),
        ]);

        // Kiểm tra dữ liệu đầu vào với thông báo lỗi tiếng Việt rõ ràng
        $validated = $request->validate([
            'login' => 'required|string|max:150',
            'password' => 'required|string',
        ], [
            'login.required' => 'Vui lòng nhập tên tài khoản hoặc địa chỉ email.',
            'password.required' => 'Vui lòng nhập mật khẩu đăng nhập.',
        ]);

        // Tự động nhận diện người dùng nhập email hay username
        $remember = $request->boolean('remember');
        $loginField = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $loginField => $loginField === 'email' ? mb_strtolower($validated['login']) : $validated['login'],
            'password' => $validated['password'],
        ];

        // Xác thực thông tin đăng nhập qua Laravel Auth Guard
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user()->load('roles');

            // Chặn đăng nhập nếu tài khoản đã bị quản trị viên khóa
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['login' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ ban quản trị.']);
            }

            // Lưu nhật ký kiểm toán hành vi đăng nhập
            AuditLog::log('LOGIN', 'AUTH', $user->id, null, ['ip' => $request->ip()]);

            // Nhân sự nội bộ (Admin, Quản lý, Sales, Kỹ thuật) được chuyển thẳng về khu vực quản trị
            if ($adminRoute = $user->adminLandingRouteName()) {
                return redirect()->route($adminRoute);
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'login' => 'Tên tài khoản, email hoặc mật khẩu không chính xác.',
        ])->onlyInput('login');
    }

    /**
     * Hiển thị cổng đăng nhập dành riêng cho Ban Quản Trị & Nhân sự (/quan-tri, /admin/login).
     * Nếu nhân viên đã đăng nhập sẵn sẽ chuyển thẳng vào bảng điều khiển tương ứng vai trò.
     */
    public function showAdminLogin()
    {
        if (Auth::check()) {
            $user = Auth::user()->load('roles');
            if ($adminRoute = $user->adminLandingRouteName()) {
                return redirect()->route($adminRoute);
            }
        }

        return view('auth.admin-login');
    }

    /**
     * Xử lý xác thực tại Cổng Quản Trị (/quan-tri).
     * Kiểm tra chặt chẽ quyền nhân sự nội bộ (RBAC), từ chối tài khoản khách hàng thông thường.
     */
    public function adminLogin(Request $request)
    {
        // Chuẩn hóa đầu vào ký danh đăng nhập (hỗ trợ login / username / email)
        $request->merge([
            'login' => trim((string) ($request->input('login') ?: $request->input('username') ?: $request->input('email'))),
        ]);

        $validated = $request->validate([
            'login' => 'required|string|max:150',
            'password' => 'required|string',
        ], [
            'login.required' => 'Vui lòng nhập tên tài khoản hoặc email quản trị.',
            'password.required' => 'Vui lòng nhập mật khẩu quản trị.',
        ]);

        $remember = $request->boolean('remember');
        $loginField = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $loginField => $loginField === 'email' ? mb_strtolower($validated['login']) : $validated['login'],
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user()->load('roles');

            // Kiểm tra trạng thái hoạt động của tài khoản nhân sự
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Tài khoản quản trị này hiện đang bị khóa. Vui lòng liên hệ Super Admin.',
                ])->onlyInput('login');
            }

            // Kiểm tra phân quyền RBAC: chỉ nhân sự nội bộ mới có tuyến quản trị đích
            $adminRoute = $user->adminLandingRouteName();
            if (!$adminRoute) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Tài khoản này không có quyền truy cập Cổng Quản Trị. Quý khách vui lòng đăng nhập tại trang khách hàng.',
                ])->onlyInput('login');
            }

            // Tái tạo Session ID chống tấn công Session Fixation và ghi AuditLog
            $request->session()->regenerate();
            AuditLog::log('ADMIN_LOGIN', 'AUTH', $user->id, null, [
                'ip' => $request->ip(),
                'portal' => 'quan-tri',
            ]);

            return redirect()->route($adminRoute)
                ->with('success', 'Đăng nhập Cổng Quản Trị AutoLux thành công!');
        }

        return back()->withErrors([
            'login' => 'Tài khoản hoặc mật khẩu quản trị không chính xác.',
        ])->onlyInput('login');
    }

    /**
     * Hiển thị trang đăng ký tài khoản khách hàng mới.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.register');
    }

    /**
     * Xử lý đăng ký tài khoản mới, mã hóa mật khẩu bằng Bcrypt,
     * gán vai trò CUSTOMER và khởi tạo hồ sơ khách hàng trong bảng customers.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'email' => 'required|string|email|max:150|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên đầy đủ.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.unique' => 'Email này đã được đăng ký trước đó.',
            'phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'phone.unique' => 'Số điện thoại này đã tồn tại trên hệ thống.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min' => 'Mật khẩu phải có tối thiểu 6 ký tự.',
        ]);

        // Tạo bản ghi tài khoản người dùng mới
        $user = User::create([
            'full_name' => $validated['full_name'],
            'username' => explode('@', $validated['email'])[0] . '_' . rand(100, 999),
            'email' => mb_strtolower($validated['email']),
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        // Gán vai trò CUSTOMER mặc định theo bảng roles
        $customerRole = Role::where('name', 'CUSTOMER')->first();
        if ($customerRole) {
            $user->roles()->attach($customerRole->id);
        }

        // Khởi tạo hồ sơ khách hàng phục vụ đặt cọc và mua xe
        Customer::create([
            'user_id' => $user->id,
            'customer_code' => 'CUST-' . strtoupper(substr(uniqid(), -6)),
        ]);

        AuditLog::log('REGISTER', 'AUTH', $user->id);

        Auth::login($user);

        return redirect('/')->with('success', 'Đăng ký tài khoản AutoLux thành công! Chào mừng quý khách.');
    }

    /**
     * Chuyển hướng khách hàng sang trang xác thực Google OAuth.
     */
    public function googleRedirect()
    {
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('login')->with(
                'error',
                'Đăng nhập Google chưa được cấu hình. Vui lòng bổ sung GOOGLE_CLIENT_ID và GOOGLE_CLIENT_SECRET.'
            );
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Xử lý phản hồi (callback) từ Google OAuth: tự động liên kết hoặc đăng ký khách hàng mới.
     */
    public function googleCallback(Request $request)
    {
        // Lấy thông tin tài khoản Google từ Socialite
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            Log::warning('Google OAuth callback failed.', [
                'message' => $exception->getMessage(),
                'ip' => $request->ip(),
            ]);

            return redirect()->route('login')->with(
                'error',
                'Không thể xác thực tài khoản Google. Vui lòng thử lại hoặc đăng nhập bằng email.'
            );
        }

        $googleId = (string) $googleUser->getId();
        $email = mb_strtolower(trim((string) $googleUser->getEmail()));

        if ($googleId === '' || $email === '') {
            return redirect()->route('login')->with(
                'error',
                'Google không cung cấp đủ mã tài khoản hoặc email để đăng nhập.'
            );
        }

        // Kiểm tra xem tài khoản có từng bị xóa mềm (SoftDelete) hay không
        $deletedUser = User::onlyTrashed()
            ->where(function ($query) use ($googleId, $email) {
                $query->where('email', $email)
                    ->orWhere(function ($providerQuery) use ($googleId) {
                        $providerQuery->where('provider', 'GOOGLE')
                            ->where('provider_id', $googleId);
                    });
            })
            ->first();

        if ($deletedUser) {
            return redirect()->route('login')->with(
                'error',
                'Tài khoản này đã bị ngừng hoạt động. Vui lòng liên hệ quản trị viên AutoLux.'
            );
        }

        // Thực hiện tạo mới hoặc liên kết tài khoản trong DB Transaction đảm bảo toàn vẹn dữ liệu
        try {
            [$user, $isNewUser] = DB::transaction(function () use ($googleUser, $googleId, $email) {
                $user = User::where('provider', 'GOOGLE')
                    ->where('provider_id', $googleId)
                    ->first();

                $user ??= User::where('email', $email)->first();
                $isNewUser = $user === null;

                if (!$user) {
                    $user = User::create([
                        'full_name' => $googleUser->getName() ?: Str::before($email, '@'),
                        'username' => $this->uniqueUsername($email),
                        'email' => $email,
                        'password' => null,
                        'avatar' => $googleUser->getAvatar(),
                        'provider' => 'GOOGLE',
                        'provider_id' => $googleId,
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]);
                } else {
                    $user->update([
                        'full_name' => $user->full_name ?: ($googleUser->getName() ?: Str::before($email, '@')),
                        'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                        'provider' => 'GOOGLE',
                        'provider_id' => $googleId,
                        'email_verified_at' => $user->email_verified_at ?: now(),
                    ]);
                }

                $staffRoles = ['SUPER_ADMIN', 'SHOWROOM_MANAGER', 'SALES_CONSULTANT', 'SERVICE_STAFF'];

                // Chỉ gán vai trò CUSTOMER nếu tài khoản không thuộc nhóm nhân sự nội bộ
                if (!$user->hasRole($staffRoles)) {
                    $customerRole = Role::where('name', 'CUSTOMER')->first();
                    if ($customerRole) {
                        $user->roles()->syncWithoutDetaching([$customerRole->id]);
                    }

                    Customer::firstOrCreate(
                        ['user_id' => $user->id],
                        ['customer_code' => $this->uniqueCustomerCode()]
                    );
                }

                return [$user->fresh('roles'), $isNewUser];
            });
        } catch (Throwable $exception) {
            Log::error('Unable to create or link Google customer.', [
                'message' => $exception->getMessage(),
                'google_id' => $googleId,
                'email' => $email,
            ]);

            return redirect()->route('login')->with(
                'error',
                'Không thể tạo hoặc liên kết tài khoản Google. Vui lòng thử lại sau.'
            );
        }

        if (!$user->is_active) {
            return redirect()->route('login')->with(
                'error',
                'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ ban quản trị.'
            );
        }

        // Đăng nhập phiên mới, ghi nhật ký kiểm toán và điều hướng đúng phân hệ
        Auth::login($user, true);
        $request->session()->regenerate();

        AuditLog::log(
            $isNewUser ? 'GOOGLE_REGISTER' : 'GOOGLE_LOGIN',
            'AUTH',
            $user->id,
            null,
            ['provider' => 'GOOGLE']
        );

        $redirect = $user->adminLandingRouteName()
            ? redirect()->route($user->adminLandingRouteName())
            : redirect()->intended('/');

        return $redirect->with(
            'success',
            $isNewUser
                ? 'Đăng ký tài khoản AutoLux bằng Google thành công!'
                : 'Đăng nhập bằng Google thành công!'
        );
    }

    /**
     * Sinh tên đăng nhập (username) duy nhất từ phần tiền tố email.
     */
    private function uniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '_') ?: 'google_user';
        $base = Str::limit($base, 40, '');
        $username = $base;

        while (User::withTrashed()->where('username', $username)->exists()) {
            $username = $base . '_' . Str::lower(Str::random(6));
        }

        return $username;
    }

    /**
     * Sinh mã khách hàng duy nhất cho tài khoản tạo qua Google OAuth.
     */
    private function uniqueCustomerCode(): string
    {
        do {
            $code = 'CUST-GG-' . Str::upper(Str::random(8));
        } while (Customer::where('customer_code', $code)->exists());

        return $code;
    }

    /**
     * Đăng xuất người dùng hiện tại, hủy toàn bộ session và cấp mới CSRF token.
     */
    public function logout(Request $request)
    {
        AuditLog::log('LOGOUT', 'AUTH', Auth::id());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Quý khách đã đăng xuất an toàn.');
    }

    /**
     * Hiển thị trang hồ sơ cá nhân, lịch sử đơn hàng và danh sách xe yêu thích.
     */
    public function profile()
    {
        $user = Auth::user()->load([
            'roles',
            'customer.orders.vehicle.variant.model.brand',
            'employee.showroom',
            'favorites.vehicle.variant.model.brand',
        ]);

        return view('auth.profile', compact('user'));
    }

    /**
     * Cập nhật thông tin cá nhân và hỗ trợ tải lên ảnh đại diện (Avatar) lưu tại public/uploads/avatars/.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Kiểm tra dữ liệu hồ sơ và tệp ảnh đại diện (tối đa 2MB, hỗ trợ jpg/jpeg/png/webp)
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'avatar.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'avatar.mimes' => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, JPEG, PNG hoặc WEBP.',
            'avatar.max' => 'Dung lượng ảnh đại diện không được vượt quá 2MB.',
        ]);

        $updateData = [
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
        ];

        // Xử lý lưu tệp ảnh đại diện mới nếu người dùng có chọn ảnh
        if ($request->hasFile('avatar')) {
            $avatarDir = public_path('uploads/avatars');
            File::ensureDirectoryExists($avatarDir);

            $file = $request->file('avatar');
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $ext;
            $file->move($avatarDir, $filename);

            // Xóa ảnh đại diện cũ trên đĩa nếu là tệp nội bộ để tiết kiệm dung lượng
            if ($user->avatar && str_starts_with($user->avatar, 'uploads/avatars/')) {
                $oldPath = public_path($user->avatar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $updateData['avatar'] = 'uploads/avatars/' . $filename;
        }

        $user->update($updateData);

        // Đồng bộ địa chỉ và thành phố sang hồ sơ khách hàng (nếu có)
        if ($user->customer) {
            $user->customer->update([
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
            ]);
        }

        AuditLog::log('UPDATE_PROFILE', 'USER', $user->id);

        return back()->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    /**
     * Xử lý đổi mật khẩu bảo mật cho tài khoản đang đăng nhập (PUT /profile/password).
     * Đối chiếu mật khẩu hiện tại (nếu tài khoản đã thiết lập mật khẩu) và mã hóa mật khẩu mới.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $hasExistingPassword = !empty($user->password);

        // Quy tắc kiểm tra dữ liệu đổi mật khẩu
        $rules = [
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        if ($hasExistingPassword) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại để xác nhận.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không trùng khớp.',
        ]);

        // Kiểm tra tính chính xác của mật khẩu hiện tại bằng Hash::check
        if ($hasExistingPassword && !Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không chính xác. Vui lòng kiểm tra lại.',
            ]);
        }

        // Lưu mật khẩu mới đã mã hóa và ghi nhật ký kiểm toán
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::log('CHANGE_PASSWORD', 'USER', $user->id);

        return back()->with('success', 'Đổi mật khẩu bảo mật thành công!');
    }
}
