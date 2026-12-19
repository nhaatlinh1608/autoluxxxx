{{--
    View: auth/login.blade.php
    Mục đích: Trang đăng nhập tài khoản khách hàng (hỗ trợ tên đăng nhập/email và Google OAuth).
    Controller: AuthController::showLogin() & AuthController::login()
--}}
@extends('layouts.app')

@section('title', 'Đăng Nhập Hệ Thống – AutoLux')

@push('styles')
<style>
    .auth-portal-shell {
        position: relative;
        overflow: hidden;
    }
    .auth-side-panel {
        position: relative;
        overflow: hidden;
        background: #0F172A;
        isolation: isolate;
        min-height: 240px;
    }
    @media (min-width: 1024px) {
        .auth-side-panel {
            min-height: 540px;
        }
        .auth-head-align {
            text-align: left;
        }
    }
    .auth-side-panel img.auth-stage-photo {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .auth-stage-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(160deg, rgba(15, 23, 42, 0.58) 0%, rgba(15, 23, 42, 0.86) 60%, rgba(15, 23, 42, 0.95) 100%);
    }
    .auth-privilege-item {
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }
    /* Giữ chữ sáng dễ đọc trên nền ảnh showroom khi bật chế độ Sáng */
    html.light .auth-side-panel,
    html.light .auth-side-panel h2,
    html.light .auth-side-panel .auth-photo-title {
        color: #FFFFFF !important;
    }
    html.light .auth-side-panel .auth-photo-muted {
        color: #E2E8F0 !important;
    }
    html.light .auth-side-panel .auth-privilege-item {
        background: rgba(15, 23, 42, 0.78) !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
    }
    html.light .auth-side-panel .auth-photo-accent {
        color: #F59E0B !important;
    }
    .auth-photo-accent {
        color: #F59E0B;
    }
    .auth-oauth-btn {
        background: #FFFFFF;
        color: #111827 !important;
        border: 1px solid #CBD5E1;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }
    .auth-oauth-btn:hover {
        background: #F8FAFC;
        border-color: #D97706;
    }
    .auth-input-wrap {
        position: relative;
    }
    .auth-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #D97706;
        pointer-events: none;
        font-size: 13px;
    }
    .auth-field-pad {
        padding-left: 40px !important;
    }
    .auth-field-pad-right {
        padding-right: 42px !important;
    }
    .auth-eye-btn {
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
    .auth-eye-btn:hover {
        color: #D97706;
    }
    .auth-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .auth-error-msg {
        color: #BE123C !important;
    }
</style>
@endpush

@section('content')
{{-- Khung đăng nhập tài khoản khách hàng --}}
<div class="py-10 sm:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="auth-portal-shell lux-glass-gold glass-card-gold rounded-2xl shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Cột trái: Ảnh giới thiệu showroom và các tiện ích khi đăng nhập --}}
                <div class="auth-side-panel lg:col-span-5 p-8 sm:p-10 flex flex-col justify-between">
                    <img src="{{ asset('uploads/banners/hero-autolux.jpg') }}" alt="Hệ thống showroom ô tô AutoLux" class="auth-stage-photo">
                    <div class="auth-stage-scrim"></div>

                    <div class="relative z-10 space-y-4">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 border border-amber-500/40 auth-photo-accent">
                            <i class="fa-solid fa-car"></i> Hệ Thống Showroom AutoLux
                        </span>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-bold leading-tight auth-photo-title">
                            Đăng Nhập Hệ Thống <span class="auth-photo-accent block mt-1">Showroom Ô Tô AutoLux</span>
                        </h2>
                        <p class="text-xs leading-relaxed auth-photo-muted">
                            Đăng nhập để lưu danh sách xe yêu thích, đặt lịch lái thử tại showroom, đặt cọc giữ xe và theo dõi trạng thái đơn hàng trực tuyến.
                        </p>
                    </div>

                    <div class="relative z-10 space-y-2.5 mt-8">
                        <div class="auth-privilege-item rounded-xl p-3.5 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/40 auth-photo-accent flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-key text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold auth-photo-title">Đặt Cọc Giữ Xe Trực Tuyến</p>
                                <p class="text-[11px] auth-photo-muted">Giữ chỗ theo mã xe rõ ràng, minh bạch thời hạn bảo lưu</p>
                            </div>
                        </div>
                        <div class="auth-privilege-item rounded-xl p-3.5 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/40 auth-photo-accent flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-file-invoice text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold auth-photo-title">Theo Dõi Đơn Hàng &amp; Hóa Đơn</p>
                                <p class="text-[11px] auth-photo-muted">Xem tiến độ thanh toán, lịch giao xe và in hóa đơn VAT</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cột phải: Biểu mẫu đăng nhập tài khoản --}}
                <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center space-y-6">
                    {{-- Tiêu đề biểu mẫu đăng nhập --}}
                    <div class="text-center auth-head-align">
                        <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 mb-3">
                            <i class="fa-solid fa-user text-base"></i>
                        </div>
                        <p class="lux-eyebrow text-[11px] font-bold uppercase tracking-widest text-amber-400">Tài Khoản Khách Hàng</p>
                        <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-white mt-1 leading-tight">
                            Đăng Nhập <span class="lux-text-foil">Hệ Thống</span>
                        </h1>
                        <p class="text-xs text-zinc-400 mt-1.5">Đăng nhập bằng tài khoản AutoLux hoặc Google để tiếp tục</p>
                    </div>

                    {{-- Nút đăng nhập nhanh bằng tài khoản Google (OAuth 2.0 qua Laravel Socialite) --}}
                    <a href="{{ route('auth.google') }}" class="auth-oauth-btn w-full py-3 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.04h3.88c2.27-2.09 3.66-5.17 3.66-9.14z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.04c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.27v3.13C3.25 21.32 7.34 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.28c-.25-.72-.38-1.49-.38-2.28s.13-1.56.38-2.28V6.59H1.27C.46 8.21 0 10.05 0 12s.46 3.79 1.27 5.41l4.01-3.13z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.25 2.68 1.27 6.59l4.01 3.13c.95-2.83 3.6-4.97 6.72-4.97z"/></svg>
                        <span>Tiếp Tục Bằng Tài Khoản Google</span>
                    </a>

                    {{-- Đường kẻ phân cách phương thức đăng nhập --}}
                    <div class="flex items-center gap-3">
                        <div class="h-px bg-zinc-800 flex-grow"></div>
                        <span class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase whitespace-nowrap">Hoặc Email &amp; Mật Khẩu</span>
                        <div class="h-px bg-zinc-800 flex-grow"></div>
                    </div>

                    {{-- Biểu mẫu đăng nhập gửi POST tới route login.post, tích hợp bảo vệ @csrf và hiển thị lỗi @error --}}
                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="loginInput" class="block text-xs font-semibold text-zinc-300 mb-1.5">Tên Tài Khoản Hoặc Email</label>
                            <div class="auth-input-wrap">
                                <i class="fa-solid fa-envelope auth-input-icon"></i>
                                <input type="text" name="login" id="loginInput" value="{{ old('login') }}" required autocomplete="username"
                                    placeholder="Nhập email hoặc tên đăng nhập"
                                    class="lux-input auth-field-pad w-full bg-zinc-900 border {{ $errors->has('login') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-3 text-xs text-white focus:outline-none focus:border-amber-500">
                            </div>
                            @error('login')
                                <p class="auth-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>

                        <div>
                            <label for="passwordInput" class="block text-xs font-semibold text-zinc-300 mb-1.5">Mật Khẩu</label>
                            <div class="auth-input-wrap">
                                <i class="fa-solid fa-lock auth-input-icon"></i>
                                <input type="password" name="password" id="passwordInput" required autocomplete="current-password"
                                    placeholder="Nhập mật khẩu"
                                    class="lux-input auth-field-pad auth-field-pad-right w-full bg-zinc-900 border {{ $errors->has('password') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-3 text-xs text-white focus:outline-none focus:border-amber-500">
                                <button type="button" class="auth-eye-btn" onclick="toggleAuthPassword('passwordInput', this)" aria-label="Hiện hoặc ẩn mật khẩu">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="auth-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs pt-2">
                            <label class="flex items-center gap-2 cursor-pointer text-zinc-400">
                                <input type="checkbox" name="remember" class="accent-amber-500" @checked(old('remember'))>
                                <span>Ghi nhớ đăng nhập</span>
                            </label>
                            <a href="{{ route('policies.privacy') }}" class="text-amber-400 hover:underline font-medium">Chính sách bảo mật</a>
                        </div>

                        <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Đăng Nhập</span>
                        </button>
                    </form>

                    {{-- Liên kết chuyển sang trang đăng ký tài khoản và cổng đăng nhập riêng của Quản trị viên --}}
                    <div class="lux-divider"></div>
                    <div class="space-y-2.5 text-center">
                        <p class="text-xs text-zinc-400">
                            Chưa có tài khoản?
                            <a href="{{ route('register') }}" class="text-amber-400 font-bold hover:underline ml-1">Đăng ký tài khoản mới →</a>
                        </p>
                        <p class="text-[11px] text-zinc-500">
                            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-zinc-400 hover:text-amber-400 transition-colors font-medium">
                                <i class="fa-solid fa-shield-halved text-amber-400"></i>
                                <span>Đăng nhập Quản trị viên →</span>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Hàm JS ẩn/hiện mật khẩu cho ô nhập đăng nhập
function toggleAuthPassword(inputId, btn) {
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
