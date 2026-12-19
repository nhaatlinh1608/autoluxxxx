{{--
    View: auth/register.blade.php
    Mục đích: Trang đăng ký tài khoản khách hàng mới (kiểm tra trùng email/SĐT & xác nhận mật khẩu).
    Controller: AuthController::showRegister() & AuthController::register()
--}}
@extends('layouts.app')

@section('title', 'Đăng Ký Tài Khoản – AutoLux')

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
            min-height: 580px;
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
{{-- Khung đăng ký tài khoản khách hàng mới --}}
<div class="py-10 sm:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="auth-portal-shell lux-glass-gold glass-card-gold rounded-2xl shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Cột trái: Ảnh showroom thực tế và các tính năng dành cho tài khoản khách hàng --}}
                <div class="auth-side-panel lg:col-span-5 p-8 sm:p-10 flex flex-col justify-between">
                    <img src="{{ asset('uploads/showrooms/showroom-hcm.jpg') }}" alt="Showroom AutoLux TP.HCM" class="auth-stage-photo">
                    <div class="auth-stage-scrim"></div>

                    <div class="relative z-10 space-y-4">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 border border-amber-500/40 auth-photo-accent">
                            <i class="fa-solid fa-car"></i> Hệ Thống Showroom AutoLux
                        </span>
                        <h2 class="font-editorial text-2xl sm:text-3xl font-bold leading-tight auth-photo-title">
                            Đăng Ký Tài Khoản <span class="auth-photo-accent block mt-1">Khách Hàng AutoLux</span>
                        </h2>
                        <p class="text-xs leading-relaxed auth-photo-muted">
                            Tạo tài khoản để lưu xe yêu thích, đặt lịch lái thử và theo dõi đơn hàng trực tuyến tại các chi nhánh showroom AutoLux.
                        </p>
                    </div>

                    <div class="relative z-10 space-y-2.5 mt-8">
                        <div class="auth-privilege-item rounded-xl p-3.5 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/40 auth-photo-accent flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-calendar-check text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold auth-photo-title">Đặt Lịch Lái Thử Trực Tuyến</p>
                                <p class="text-[11px] auth-photo-muted">Chủ động chọn mẫu xe, showroom và khung giờ phù hợp</p>
                            </div>
                        </div>
                        <div class="auth-privilege-item rounded-xl p-3.5 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/40 auth-photo-accent flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-tag text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold auth-photo-title">Áp Dụng Mã Khuyến Mãi</p>
                                <p class="text-[11px] auth-photo-muted">Nhập mã ưu đãi trực tiếp khi tạo đơn đặt mua xe</p>
                            </div>
                        </div>
                        <div class="auth-privilege-item rounded-xl p-3.5 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/40 auth-photo-accent flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-headset text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold auth-photo-title">Hỗ Trợ Tư Vấn Trực Tuyến</p>
                                <p class="text-[11px] auth-photo-muted">Nhận tư vấn nhanh về thông số xe, giá lăn bánh và thủ tục</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cột phải: Biểu mẫu đăng ký tài khoản mới --}}
                <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center space-y-5">
                    {{-- Tiêu đề biểu mẫu đăng ký --}}
                    <div class="text-center auth-head-align">
                        <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 mb-3">
                            <i class="fa-solid fa-user-plus text-base"></i>
                        </div>
                        <p class="lux-eyebrow text-[11px] font-bold uppercase tracking-widest text-amber-400">Tài Khoản Khách Hàng</p>
                        <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-white mt-1 leading-tight">
                            Đăng Ký Tài Khoản <span class="lux-text-foil">Khách Hàng</span>
                        </h1>
                        <p class="text-xs text-zinc-400 mt-1.5">Tạo tài khoản để lưu xe yêu thích, đặt lịch lái thử và theo dõi đơn hàng trực tuyến.</p>
                    </div>

                    {{-- Nút đăng ký nhanh bằng tài khoản Google (tự tạo hồ sơ Customer khi đăng nhập lần đầu) --}}
                    <a href="{{ route('auth.google') }}" class="auth-oauth-btn w-full py-3 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.04h3.88c2.27-2.09 3.66-5.17 3.66-9.14z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.04c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.27v3.13C3.25 21.32 7.34 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.28c-.25-.72-.38-1.49-.38-2.28s.13-1.56.38-2.28V6.59H1.27C.46 8.21 0 10.05 0 12s.46 3.79 1.27 5.41l4.01-3.13z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.25 2.68 1.27 6.59l4.01 3.13c.95-2.83 3.6-4.97 6.72-4.97z"/></svg>
                        <span>Đăng Ký Nhanh Bằng Google</span>
                    </a>

                    {{-- Đường kẻ phân cách phương thức đăng ký --}}
                    <div class="flex items-center gap-3">
                        <div class="h-px bg-zinc-800 flex-grow"></div>
                        <span class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase whitespace-nowrap">Hoặc Đăng Ký Bằng Email</span>
                        <div class="h-px bg-zinc-800 flex-grow"></div>
                    </div>

                    {{-- Biểu mẫu đăng ký gửi POST tới route register.post kèm mã @csrf và validation inline --}}
                    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="regFullName" class="block text-xs font-semibold text-zinc-300 mb-1.5">Họ và Tên *</label>
                            <div class="auth-input-wrap">
                                <i class="fa-solid fa-user auth-input-icon"></i>
                                <input type="text" id="regFullName" name="full_name" value="{{ old('full_name') }}" required autocomplete="name"
                                    placeholder="Nguyễn Minh Hoàng"
                                    class="lux-input auth-field-pad w-full bg-zinc-900 border {{ $errors->has('full_name') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                            </div>
                            @error('full_name')
                                <p class="auth-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="regEmail" class="block text-xs font-semibold text-zinc-300 mb-1.5">Địa Chỉ Email *</label>
                                <div class="auth-input-wrap">
                                    <i class="fa-solid fa-envelope auth-input-icon"></i>
                                    <input type="email" id="regEmail" name="email" value="{{ old('email') }}" required autocomplete="email"
                                        placeholder="email@domain.com"
                                        class="lux-input auth-field-pad w-full bg-zinc-900 border {{ $errors->has('email') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                </div>
                                @error('email')
                                    <p class="auth-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="regPhone" class="block text-xs font-semibold text-zinc-300 mb-1.5">Số Điện Thoại *</label>
                                <div class="auth-input-wrap">
                                    <i class="fa-solid fa-phone auth-input-icon"></i>
                                    <input type="tel" id="regPhone" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                                        placeholder="0909 888 999"
                                        class="lux-input auth-field-pad w-full bg-zinc-900 border {{ $errors->has('phone') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                </div>
                                @error('phone')
                                    <p class="auth-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="regPassword" class="block text-xs font-semibold text-zinc-300 mb-1.5">Mật Khẩu *</label>
                                <div class="auth-input-wrap">
                                    <i class="fa-solid fa-lock auth-input-icon"></i>
                                    <input type="password" id="regPassword" name="password" required autocomplete="new-password"
                                        placeholder="Tối thiểu 6 ký tự"
                                        class="lux-input auth-field-pad auth-field-pad-right w-full bg-zinc-900 border {{ $errors->has('password') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                    <button type="button" class="auth-eye-btn" onclick="toggleRegPassword('regPassword', this)" aria-label="Hiện hoặc ẩn mật khẩu">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="auth-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="regPasswordConfirm" class="block text-xs font-semibold text-zinc-300 mb-1.5">Xác Nhận Mật Khẩu *</label>
                                <div class="auth-input-wrap">
                                    <i class="fa-solid fa-shield-halved auth-input-icon"></i>
                                    <input type="password" id="regPasswordConfirm" name="password_confirmation" required autocomplete="new-password"
                                        placeholder="Nhập lại mật khẩu"
                                        class="lux-input auth-field-pad auth-field-pad-right w-full bg-zinc-900 border border-zinc-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                    <button type="button" class="auth-eye-btn" onclick="toggleRegPassword('regPasswordConfirm', this)" aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2 mt-2">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Đăng Ký Tài Khoản</span>
                        </button>
                    </form>

                    {{-- Liên kết chuyển sang trang đăng nhập --}}
                    <div class="lux-divider"></div>
                    <p class="text-xs text-zinc-400 text-center">
                        Đã có tài khoản?
                        <a href="{{ route('login') }}" class="text-amber-400 font-bold hover:underline ml-1">Đăng Nhập Ngay →</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Hàm bật/tắt hiển thị mật khẩu cho trường mật khẩu và xác nhận mật khẩu
function toggleRegPassword(inputId, btn) {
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
