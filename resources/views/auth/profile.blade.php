{{--
    View: auth/profile.blade.php
    Mục đích: Trang quản lý thông tin tài khoản cá nhân, đổi ảnh đại diện (multipart upload) và đổi mật khẩu.
    Controller: AuthController::profile(), AuthController::updateProfile(), AuthController::updatePassword()
--}}
@extends('layouts.app')

@section('title', 'Thông Tin Tài Khoản Cá Nhân – AutoLux')

@push('styles')
<style>
    /* Khung viền tròn gọn gàng bao quanh ảnh đại diện */
    .profile-crest-ring {
        width: 100px;
        height: 100px;
        padding: 3px;
        border-radius: 9999px;
        border: 2px solid #D97706;
        margin-left: auto;
        margin-right: auto;
    }
    .profile-crest-inner {
        width: 100%;
        height: 100%;
        border-radius: 9999px;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }
    .profile-stat-pill {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: border-color 0.2s ease;
    }
    .profile-stat-pill:hover {
        border-color: #D97706;
    }
    html.light .profile-stat-pill {
        background: #F8FAFC;
        border-color: #E2E8F0;
    }
    /* Khung chọn tải ảnh đại diện (tương thích Dark + Light) */
    .profile-upload-box {
        background: rgba(15, 23, 42, 0.5);
        border: 1px dashed rgba(245, 158, 11, 0.4);
        transition: border-color 0.2s ease;
    }
    .profile-upload-box:hover {
        border-color: #F59E0B;
    }
    html.light .profile-upload-box {
        background: #F8FAFC;
        border-color: #CBD5E1;
    }
    .profile-avatar-thumb {
        width: 56px;
        height: 56px;
        border-radius: 9999px;
        object-fit: cover;
        border: 2px solid #D97706;
        flex-shrink: 0;
    }
    /* Hộp ghi chú cho tài khoản đăng nhập bằng Google chưa có mật khẩu */
    .profile-oauth-note {
        background: rgba(245, 158, 11, 0.08);
        border: 1px solid rgba(245, 158, 11, 0.26);
    }
    html.light .profile-oauth-note {
        background: #FFFBEB;
        border-color: #FDE68A;
    }
    .profile-input-wrap {
        position: relative;
    }
    .profile-pad-right {
        padding-right: 42px !important;
    }
    .profile-eye-btn {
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
    .profile-eye-btn:hover {
        color: #D97706;
    }
    .profile-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .profile-error-msg {
        color: #BE123C !important;
    }
</style>
@endpush

@section('content')
@php
    // Tạo chữ viết tắt (Monogram) từ họ tên người dùng để hiển thị khi chưa có ảnh đại diện
    $nameParts = preg_split('/\s+/u', trim((string) ($user->full_name ?: $user->email ?: 'AL')), -1, PREG_SPLIT_NO_EMPTY);
    if (count($nameParts) >= 2) {
        $avatarInitials = mb_strtoupper(mb_substr($nameParts[0], 0, 1, 'UTF-8') . mb_substr($nameParts[count($nameParts) - 1], 0, 1, 'UTF-8'), 'UTF-8');
    } else {
        $avatarInitials = mb_strtoupper(mb_substr($nameParts[0] ?? 'AL', 0, 2, 'UTF-8'), 'UTF-8');
    }

    // Chuẩn hóa đường dẫn ảnh đại diện: hỗ trợ cả file upload nội bộ (uploads/avatars/...) và ảnh URL từ Google OAuth
    $avatarUrl = null;
    if (!empty($user->avatar)) {
        $avatarUrl = \Illuminate\Support\Str::startsWith($user->avatar, ['http://', 'https://'])
            ? $user->avatar
            : asset($user->avatar);
    }

    // Thống kê nhanh số đơn mua xe, xe yêu thích và kiểm tra người dùng đã đặt mật khẩu nội bộ hay chưa
    $ordersCount = $user->customer?->orders?->count() ?? 0;
    $favoritesCount = $user->favorites?->count() ?? 0;
    $hasPassword = !empty($user->password);
@endphp

{{-- 1. Banner tiêu đề trang tài khoản cá nhân & thanh điều hướng nhanh --}}
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="lux-eyebrow text-xs font-bold text-amber-500 uppercase tracking-widest">
                Tài Khoản Khách Hàng
            </span>
            <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-white mt-1.5">
                Thông Tin <span class="lux-text-foil">Tài Khoản Cá Nhân</span>
            </h1>
            <p class="text-xs text-zinc-400 mt-1.5">Quản lý thông tin liên hệ, cập nhật ảnh đại diện và thay đổi mật khẩu đăng nhập.</p>
        </div>

        {{-- Liên kết nhanh tới các mục giao dịch của khách hàng --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('my-orders') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold flex items-center gap-1.5">
                <i class="fa-solid fa-file-contract text-amber-400"></i>
                <span>Đơn Hàng</span>
            </a>
            <a href="{{ route('my-reservations') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold flex items-center gap-1.5">
                <i class="fa-solid fa-bookmark text-amber-400"></i>
                <span>Đặt Cọc</span>
            </a>
            <a href="{{ route('my-test-drives') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold flex items-center gap-1.5">
                <i class="fa-solid fa-gauge-high text-amber-400"></i>
                <span>Lái Thử</span>
            </a>
            <a href="{{ route('favorites.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold flex items-center gap-1.5">
                <i class="fa-solid fa-heart text-amber-400"></i>
                <span>Yêu Thích</span>
            </a>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
        {{-- 2. Cột trái: Thẻ thông tin tóm tắt tài khoản & ảnh đại diện --}}
        <div class="md:col-span-4 space-y-6">
            <div class="lux-glass-gold glass-card-gold p-6 sm:p-8 rounded-2xl text-center space-y-5 shadow-lg">
                {{-- Ảnh đại diện hiện tại (tự động cập nhật xem trước khi người dùng chọn ảnh mới) hoặc chữ viết tắt --}}
                <div class="profile-crest-ring flex items-center justify-center">
                    <img id="sidebarAvatarPreview" src="{{ $avatarUrl ?? '' }}" alt="{{ $user->full_name }}"
                        class="w-full h-full rounded-full object-cover {{ $avatarUrl ? '' : 'hidden' }}">
                    <div id="sidebarAvatarCrest" class="lux-avatar-crest lux-avatar-crest--xl profile-crest-inner font-editorial {{ $avatarUrl ? 'hidden' : '' }}">
                        {{ $avatarInitials }}
                    </div>
                </div>

                <div>
                    <h2 class="font-editorial text-xl font-bold text-white">{{ $user->full_name }}</h2>
                    <p class="text-xs text-zinc-400 mt-1 break-words">{{ $user->email }}</p>

                    <div class="flex flex-wrap items-center justify-center gap-2 mt-3">
                        <span class="lux-badge-gold inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-user-check"></i>
                            {{ $user->roles->first()->display_name ?? 'Khách Hàng' }}
                        </span>
                        @if($user->customer?->is_vip)
                            <span class="lux-badge-emerald inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-star"></i> Khách Hàng Thân Thiết
                            </span>
                        @endif
                    </div>
                </div>

                <div class="lux-divider"></div>

                {{-- Chỉ số thống kê nhanh tài khoản --}}
                <div class="grid grid-cols-2 gap-3 text-center">
                    <a href="{{ route('my-orders') }}" class="profile-stat-pill rounded-xl p-3 block">
                        <p class="text-[10px] uppercase tracking-wider text-zinc-400 font-semibold">Đơn Mua Xe</p>
                        <p class="text-xl font-black lux-text-foil lux-tabular mt-1">{{ $ordersCount }}</p>
                    </a>
                    <a href="{{ route('favorites.index') }}" class="profile-stat-pill rounded-xl p-3 block">
                        <p class="text-[10px] uppercase tracking-wider text-zinc-400 font-semibold">Xe Yêu Thích</p>
                        <p class="text-xl font-black text-white lux-tabular mt-1">{{ $favoritesCount }}</p>
                    </a>
                </div>

                {{-- Thông tin mã định danh theo vai trò (Khách hàng hoặc Nhân viên) --}}
                <div class="pt-3 border-t border-white/10 text-xs text-left space-y-2.5">
                    @if($user->customer)
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-zinc-400">Mã khách hàng:</span>
                            <span class="font-mono font-bold text-amber-400 lux-tabular">{{ $user->customer->customer_code }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-zinc-400">Đơn mua xe:</span>
                            <span class="font-bold text-amber-400 lux-tabular">{{ $ordersCount }} đơn</span>
                        </div>
                    @elseif($user->employee)
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-zinc-400">Mã nhân viên:</span>
                            <span class="font-mono font-bold text-amber-400 lux-tabular">{{ $user->employee->employee_code }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-zinc-400">Chức vụ:</span>
                            <span class="font-semibold text-zinc-300 text-right">{{ $user->employee->position ?: 'Chưa cập nhật' }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-zinc-400">Xe yêu thích:</span>
                        <span class="font-bold text-white lux-tabular">{{ $favoritesCount }} xe</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Cột phải: Biểu mẫu cập nhật thông tin + ảnh đại diện & Biểu mẫu đổi mật khẩu --}}
        <div class="md:col-span-8 space-y-6">
            {{-- Thẻ 3A: Cập nhật thông tin cá nhân & đổi ảnh đại diện --}}
            <div class="lux-glass glass-card p-6 sm:p-8 rounded-2xl space-y-6 shadow-lg">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <span class="lux-eyebrow text-[10px] font-bold uppercase tracking-widest text-amber-400">Hồ Sơ Cá Nhân</span>
                        <h3 class="font-editorial text-xl font-bold text-white mt-0.5 flex items-center gap-2.5">
                            <i class="fa-solid fa-user-pen text-amber-400 text-base"></i>
                            <span>Thông Tin Tài Khoản &amp; Ảnh Đại Diện</span>
                        </h3>
                    </div>
                </div>

                {{-- Form gửi PUT tới route profile.update kèm enctype="multipart/form-data" để hỗ trợ tải ảnh avatar --}}
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
                    @csrf
                    @method('PUT')

                    {{-- Khu vực đổi ảnh đại diện kèm xem trước tức thì bằng FileReader JS --}}
                    <div class="lux-avatar-upload profile-upload-box p-4 rounded-xl">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <img id="uploadAvatarPreview" src="{{ $avatarUrl ?? '' }}" alt="{{ $user->full_name }}"
                                    class="profile-avatar-thumb {{ $avatarUrl ? '' : 'hidden' }}">
                                <div id="uploadAvatarCrest" class="lux-avatar-crest lux-avatar-crest--lg font-editorial {{ $avatarUrl ? 'hidden' : '' }}">
                                    {{ $avatarInitials }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-white text-xs">Ảnh đại diện tài khoản</p>
                                    <p id="profileAvatarFileName" class="text-[11px] text-zinc-400 mt-0.5 break-words">
                                        Định dạng JPG, PNG, WEBP — tối đa 2MB
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <label for="profileAvatarInput" class="lux-btn-crystal px-4 py-2 rounded-xl text-xs font-semibold cursor-pointer inline-flex items-center gap-2 whitespace-nowrap">
                                    <i class="fa-solid fa-camera text-amber-400"></i>
                                    <span>Chọn Ảnh Mới</span>
                                </label>
                                <input type="file" id="profileAvatarInput" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden">
                            </div>
                        </div>
                        @error('avatar')
                            <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    {{-- Trường họ tên khách hàng --}}
                    <div>
                        <label for="profileFullName" class="block text-zinc-300 font-semibold mb-1.5">Họ và tên *</label>
                        <input type="text" id="profileFullName" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                            class="lux-input w-full bg-zinc-900 border {{ $errors->has('full_name') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-amber-500">
                        @error('full_name')
                            <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    {{-- Email (chỉ đọc) & Số điện thoại liên hệ --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="profileEmail" class="block text-zinc-300 font-semibold mb-1.5">Email đăng nhập</label>
                            <input type="email" id="profileEmail" value="{{ $user->email }}" readonly
                                class="lux-input w-full bg-zinc-900/60 border border-zinc-800 rounded-xl px-3.5 py-2.5 text-zinc-400 font-mono">
                        </div>
                        <div>
                            <label for="profilePhone" class="block text-zinc-300 font-semibold mb-1.5">Số điện thoại</label>
                            <input type="tel" id="profilePhone" name="phone" value="{{ old('phone', $user->phone) }}"
                                placeholder="0909 888 999"
                                class="lux-input w-full bg-zinc-900 border {{ $errors->has('phone') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-amber-500">
                            @error('phone')
                                <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>
                    </div>

                    {{-- Địa chỉ & Tỉnh/Thành phố --}}
                    <div>
                        <label for="profileAddress" class="block text-zinc-300 font-semibold mb-1.5">Địa chỉ thường trú</label>
                        <input type="text" id="profileAddress" name="address" value="{{ old('address', $user->address ?? $user->customer?->address) }}"
                            placeholder="Số nhà, đường, phường/xã, quận/huyện"
                            class="lux-input w-full bg-zinc-900 border {{ $errors->has('address') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-amber-500">
                        @error('address')
                            <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div>
                        <label for="profileCity" class="block text-zinc-300 font-semibold mb-1.5">Tỉnh / Thành phố</label>
                        <input type="text" id="profileCity" name="city" value="{{ old('city', $user->city ?? $user->customer?->city) }}"
                            placeholder="TP. Hồ Chí Minh, Hà Nội, Đà Nẵng..."
                            class="lux-input w-full bg-zinc-900 border {{ $errors->has('city') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-amber-500">
                        @error('city')
                            <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div class="lux-divider"></div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <p class="text-[11px] text-zinc-400">
                            <i class="fa-solid fa-circle-check text-amber-400 mr-1"></i>
                            Thông tin và ảnh đại diện sẽ được lưu vào tài khoản của bạn.
                        </p>
                        <button type="submit" class="lux-btn-gold gold-gradient-bg px-6 py-3 rounded-xl font-bold flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Lưu Cập Nhật Hồ Sơ</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Thẻ 3B: Biểu mẫu đổi mật khẩu bảo mật (gửi PUT tới route profile.password) --}}
            <div class="lux-glass glass-card p-6 sm:p-8 rounded-2xl space-y-6 shadow-lg">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <span class="lux-eyebrow text-[10px] font-bold uppercase tracking-widest text-amber-400">Bảo Mật Tài Khoản</span>
                        <h3 class="font-editorial text-xl font-bold text-white mt-0.5 flex items-center gap-2.5">
                            <i class="fa-solid fa-key text-amber-400 text-base"></i>
                            <span>Đổi Mật Khẩu</span>
                        </h3>
                    </div>
                </div>

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-5 text-xs">
                    @csrf
                    @method('PUT')

                    {{-- Kiểm tra nếu tài khoản tạo bằng Google OAuth chưa có mật khẩu thì hiện hướng dẫn thân thiện --}}
                    @if($hasPassword)
                        <div>
                            <label for="currentPasswordInput" class="block text-zinc-300 font-semibold mb-1.5">Mật khẩu hiện tại *</label>
                            <div class="profile-input-wrap">
                                <input type="password" id="currentPasswordInput" name="current_password" required autocomplete="current-password"
                                    placeholder="Nhập mật khẩu hiện tại"
                                    class="lux-input profile-pad-right {{ $errors->has('current_password') ? 'border-rose-500' : '' }}">
                                <button type="button" class="profile-eye-btn" onclick="toggleProfilePassword('currentPasswordInput', this)" aria-label="Hiện hoặc ẩn mật khẩu hiện tại">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>
                    @else
                        <div class="profile-oauth-note p-4 rounded-xl text-[11px] text-zinc-300 flex items-start gap-2.5 leading-relaxed">
                            <i class="fa-solid fa-circle-info text-amber-400 mt-0.5 flex-shrink-0"></i>
                            <span>Tài khoản của bạn đăng nhập qua <strong>Google</strong> và chưa thiết lập mật khẩu riêng. Bạn có thể tạo mật khẩu mới ngay bên dưới mà không cần nhập mật khẩu cũ.</span>
                        </div>
                    @endif

                    {{-- Nhập mật khẩu mới & xác nhận khớp mật khẩu --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="newPasswordInput" class="block text-zinc-300 font-semibold mb-1.5">Mật khẩu mới *</label>
                            <div class="profile-input-wrap">
                                <input type="password" id="newPasswordInput" name="password" required minlength="6" autocomplete="new-password"
                                    placeholder="Tối thiểu 6 ký tự"
                                    class="lux-input profile-pad-right {{ $errors->has('password') ? 'border-rose-500' : '' }}">
                                <button type="button" class="profile-eye-btn" onclick="toggleProfilePassword('newPasswordInput', this)" aria-label="Hiện hoặc ẩn mật khẩu mới">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>

                        <div>
                            <label for="confirmPasswordInput" class="block text-zinc-300 font-semibold mb-1.5">Xác nhận mật khẩu mới *</label>
                            <div class="profile-input-wrap">
                                <input type="password" id="confirmPasswordInput" name="password_confirmation" required minlength="6" autocomplete="new-password"
                                    placeholder="Nhập lại mật khẩu mới"
                                    class="lux-input profile-pad-right {{ $errors->has('password_confirmation') ? 'border-rose-500' : '' }}">
                                <button type="button" class="profile-eye-btn" onclick="toggleProfilePassword('confirmPasswordInput', this)" aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <p class="profile-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>
                    </div>

                    <div class="lux-divider"></div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <p class="text-[11px] text-zinc-400">
                            <i class="fa-solid fa-shield-halved text-amber-400 mr-1"></i>
                            Mật khẩu mới cần tối thiểu 6 ký tự.
                        </p>
                        <button type="submit" class="lux-btn-gold gold-gradient-bg px-6 py-3 rounded-xl font-bold flex items-center justify-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-key"></i>
                            <span>Cập Nhật Mật Khẩu</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// 1. Xử lý xem trước ảnh đại diện trực tiếp trên trình duyệt (FileReader) trước khi gửi lên server
(function () {
    const fileInput = document.getElementById('profileAvatarInput');
    if (!fileInput) return;

    const maxBytes = 2 * 1024 * 1024; // Giới hạn 2MB khớp với rule validation max:2048 ở AuthController
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    fileInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        // Kiểm tra định dạng và dung lượng tệp phía client để phản hồi ngay lập tức
        if (!allowedTypes.includes(file.type)) {
            if (typeof window.autoluxToast === 'function') {
                window.autoluxToast('Chỉ hỗ trợ ảnh định dạng JPG, PNG hoặc WEBP.', 'warning');
            }
            this.value = '';
            return;
        }
        if (file.size > maxBytes) {
            if (typeof window.autoluxToast === 'function') {
                window.autoluxToast('Dung lượng ảnh vượt quá 2MB. Vui lòng chọn ảnh nhỏ hơn.', 'warning');
            }
            this.value = '';
            return;
        }

        // Cập nhật tên file đã chọn và đọc dữ liệu ảnh bằng FileReader để hiển thị preview
        const fileNameEl = document.getElementById('profileAvatarFileName');
        if (fileNameEl) {
            fileNameEl.textContent = 'Đã chọn: ' + file.name + ' (nhấn "Lưu Cập Nhật Hồ Sơ" để lưu)';
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            const dataUrl = event.target?.result;
            if (!dataUrl) return;

            // Cập nhật cả ảnh nhỏ trong ô upload lẫn ảnh đại diện lớn ở cột trái
            ['uploadAvatarPreview', 'sidebarAvatarPreview'].forEach(function (id) {
                const img = document.getElementById(id);
                if (img) {
                    img.src = dataUrl;
                    img.classList.remove('hidden');
                }
            });
            ['uploadAvatarCrest', 'sidebarAvatarCrest'].forEach(function (id) {
                const crest = document.getElementById(id);
                if (crest) crest.classList.add('hidden');
            });
        };
        reader.readAsDataURL(file);
    });
})();

// 2. Bật/tắt chế độ ẩn hiện mật khẩu cho các ô nhập trong form đổi mật khẩu
function toggleProfilePassword(inputId, btn) {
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
