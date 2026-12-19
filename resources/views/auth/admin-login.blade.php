{{--
    View: auth/admin-login.blade.php
    Mục đích: Màn hình đăng nhập riêng dành cho Quản trị viên và Nhân viên showroom (/quan-tri).
    Controller: AuthController::showAdminLogin() & AuthController::adminLogin()
--}}
@extends('layouts.app')

@section('title', 'Đăng Nhập Quản Trị – AutoLux')

@push('styles')
<style>
    /* Biểu tượng đầu trang đăng nhập quản trị gọn gàng */
    .admin-crest-badge {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: rgba(245, 158, 11, 0.14);
        border: 1px solid rgba(245, 158, 11, 0.35);
    }
    html.light .admin-crest-badge {
        background: #FEF3C7;
        border-color: #F59E0B;
    }
    .admin-input-wrap {
        position: relative;
    }
    .admin-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #D97706;
        pointer-events: none;
        font-size: 13px;
    }
    .admin-field-pad {
        padding-left: 40px !important;
    }
    .admin-field-pad-right {
        padding-right: 42px !important;
    }
    .admin-eye-btn {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        background: transparent;
        border: none;
        padding: 4px;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .admin-eye-btn:hover {
        color: #D97706;
    }
    .admin-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .admin-error-msg {
        color: #BE123C !important;
    }
    .admin-audit-note {
        background: rgba(245, 158, 11, 0.08);
        border: 1px solid rgba(245, 158, 11, 0.24);
    }
    html.light .admin-audit-note {
        background: #FFFBEB;
        border-color: #FDE68A;
    }
</style>
@endpush

@section('content')
{{-- Khung căn giữa biểu mẫu đăng nhập quản trị viên --}}
<div class="py-12 sm:py-16">
    <div class="max-w-lg mx-auto px-4 sm:px-6">
        <div class="lux-glass-gold glass-card-gold p-8 sm:p-10 rounded-2xl shadow-xl space-y-6">
            {{-- Phần đầu: Biểu tượng và tiêu đề trang quản trị --}}
            <div class="text-center space-y-3">
                <div class="admin-crest-badge text-amber-400 flex items-center justify-center mx-auto">
                    <i class="fa-solid fa-shield-halved text-xl"></i>
                </div>
                <div>
                    <span class="lux-badge-gold uppercase tracking-wider text-[10px]">
                        Hệ Thống Quản Trị Showroom
                    </span>
                    <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-white mt-2 leading-tight">
                        Đăng Nhập <span class="lux-text-foil">Quản Trị</span>
                    </h1>
                    <p class="text-xs text-zinc-400 mt-1.5 leading-relaxed">
                        Dành cho quản trị viên và nhân viên showroom.
                    </p>
                </div>
            </div>

            <div class="lux-divider"></div>

            {{-- Biểu mẫu xác thực quản trị viên gửi POST tới route admin.login.submit kèm mã bảo vệ @csrf --}}
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Trường nhập tên đăng nhập hoặc email quản trị (giữ lại giá trị cũ qua old('login') khi lỗi) --}}
                <div>
                    <label for="adminLoginInput" class="block text-xs font-semibold text-zinc-300 mb-1.5">
                        Ký danh / Tài khoản quản trị *
                    </label>
                    <div class="admin-input-wrap">
                        <i class="fa-solid fa-user-shield admin-input-icon"></i>
                        <input type="text" name="login" id="adminLoginInput" value="{{ old('login') }}" required autofocus autocomplete="username"
                            placeholder="admin"
                            class="lux-input admin-field-pad {{ $errors->has('login') ? 'border-rose-500' : '' }}">
                    </div>
                    {{-- Hiển thị thông báo lỗi xác thực hoặc từ chối quyền truy cập từ AuthController::adminLogin() --}}
                    @error('login')
                        <p class="admin-error-msg">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Trường nhập mật khẩu quản trị kèm nút bật/tắt ẩn hiện --}}
                <div>
                    <label for="adminPasswordInput" class="block text-xs font-semibold text-zinc-300 mb-1.5">
                        Mật khẩu *
                    </label>
                    <div class="admin-input-wrap">
                        <i class="fa-solid fa-lock admin-input-icon"></i>
                        <input type="password" name="password" id="adminPasswordInput" required autocomplete="current-password"
                            placeholder="Nhập mật khẩu quản trị"
                            class="lux-input admin-field-pad admin-field-pad-right {{ $errors->has('password') ? 'border-rose-500' : '' }}">
                        <button type="button" class="admin-eye-btn" onclick="toggleAdminPassword('adminPasswordInput', this)" aria-label="Hiện hoặc ẩn mật khẩu">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="admin-error-msg">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                {{-- Tùy chọn ghi nhớ phiên đăng nhập & liên kết chuyển sang trang khách hàng --}}
                <div class="flex items-center justify-between text-xs pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-zinc-400">
                        <input type="checkbox" name="remember" class="accent-amber-500" @checked(old('remember'))>
                        <span>Ghi nhớ phiên làm việc</span>
                    </label>
                    <a href="{{ route('login') }}" class="text-amber-400 hover:underline font-medium">
                        Đăng nhập khách hàng
                    </a>
                </div>

                {{-- Nút gửi yêu cầu đăng nhập quản trị --}}
                <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Đăng Nhập Quản Trị</span>
                </button>
            </form>

            {{-- Ghi chú kiểm tra phân quyền và nhật ký hệ thống --}}
            <div class="admin-audit-note p-3.5 rounded-xl text-[11px] text-zinc-400 flex items-start gap-2.5 leading-relaxed">
                <i class="fa-solid fa-lock text-amber-400 mt-0.5 flex-shrink-0"></i>
                <span>Phiên đăng nhập quản trị được kiểm tra phân quyền theo vai trò và lưu lịch sử trong nhật ký hệ thống (Audit Log).</span>
            </div>

            <div class="lux-divider"></div>

            {{-- Liên kết quay lại trang chủ dành cho khách hàng --}}
            <div class="text-center">
                <a href="{{ route('home') }}" class="lux-btn-crystal inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold">
                    <i class="fa-solid fa-arrow-left text-amber-400"></i>
                    <span>Quay Lại Trang Khách Hàng</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Chuyển đổi trạng thái ẩn/hiện mật khẩu khi người dùng nhấn biểu tượng con mắt
function toggleAdminPassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    const icon = btn.querySelector('i');
    if (icon) {
        icon.className = isPassword ? 'fa-regular fa-eye-slash text-xs' : 'fa-regular fa-eye text-xs';
    }
}
</script>
@endpush
