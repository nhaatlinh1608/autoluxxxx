@extends('layouts.admin')

@section('title', 'Quản Lý ' . $user->full_name . ' – AutoLux Admin')
@section('page_title', 'Chi Tiết & Phân Quyền Tài Khoản')

@section('content')
@php
    // Xác định vai trò hiện tại, đối tượng khách hàng và kiểm tra có phải tài khoản đang đăng nhập hay không
    $currentRole = $user->roles->first();
    $isCustomer = $currentRole?->name === 'CUSTOMER';
    $isSelf = $user->is(auth()->user());
    $nameParts = preg_split('/\s+/u', trim((string) $user->full_name), -1, PREG_SPLIT_NO_EMPTY);
    $userInitials = !$nameParts
        ? 'AL'
        : (count($nameParts) === 1
            ? mb_strtoupper(mb_substr($nameParts[0], 0, 2, 'UTF-8'), 'UTF-8')
            : mb_strtoupper(mb_substr($nameParts[0], 0, 1, 'UTF-8') . mb_substr(end($nameParts), 0, 1, 'UTF-8'), 'UTF-8'));
@endphp
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Thanh điều hướng và huy hiệu trạng thái tài khoản -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.users.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách tài khoản</span>
        </a>
        <div class="flex items-center gap-2">
            <span class="{{ $user->is_active ? 'lux-badge-emerald' : 'lux-badge-ruby' }}">
                {{ $user->is_active ? 'ĐANG HOẠT ĐỘNG' : 'ĐÃ KHÓA' }}
            </span>
            @if($user->customer?->is_vip)
                <span class="lux-badge-gold">
                    <i class="fa-solid fa-gem"></i> VIP MEMBER
                </span>
            @endif
        </div>
    </div>

    <!-- Thẻ tóm tắt hồ sơ người dùng -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center gap-4" data-lux-card>
        @if($user->avatar)
            <img src="{{ $user->avatar }}" alt="{{ $user->full_name }}"
                class="w-16 h-16 rounded-2xl object-cover border border-amber-500/40 shrink-0">
        @else
            <span class="lux-avatar-crest lux-avatar-crest--lg shrink-0">{{ $userInitials }}</span>
        @endif
        <div class="flex-1 min-w-0">
            <span class="lux-eyebrow text-[10px]">Hồ Sơ Định Danh</span>
            <h2 class="mt-0.5 text-xl font-black font-heading text-white truncate">{{ $user->full_name }}</h2>
            <p class="text-xs text-zinc-400 mt-1">{{ $user->email }} · <span class="font-mono lux-tabular">{{ $user->phone ?: 'Chưa có SĐT' }}</span></p>
            <p class="text-[11px] text-amber-400 font-bold mt-1">{{ $currentRole?->display_name ?? 'Chưa phân quyền' }}</p>
        </div>
        <div class="text-left sm:text-right text-[11px] text-zinc-400 space-y-1 shrink-0">
            <p>Username: <span class="font-mono text-zinc-200 font-semibold">{{ $user->username }}</span></p>
            <p>Đăng nhập: <span class="text-zinc-200">{{ $user->provider === 'GOOGLE' ? 'Google OAuth' : 'Email & mật khẩu' }}</span></p>
            <p>Tạo ngày: <span class="text-zinc-200 lux-tabular">{{ $user->created_at->format('d/m/Y H:i') }}</span></p>
        </div>
    </div>

    <!-- Bố cục 2 cột: cập nhật thông tin chính & thao tác bảo mật/VIP -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Cột trái: Biểu mẫu cập nhật thông tin liên hệ, vai trò và hồ sơ nhân viên -->
        <div class="lg:col-span-8">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="lux-admin-card p-6 space-y-6" data-lux-card>
                @csrf
                @method('PUT')

                <div class="border-b border-white/10 pb-4">
                    <span class="lux-eyebrow text-[10px]">Cập Nhật Hồ Sơ</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">Thông Tin &amp; Vai Trò</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Cập nhật thông tin liên hệ và vai trò nghiệp vụ của tài khoản.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Họ và tên *</label>
                        <input name="full_name" value="{{ old('full_name', $user->full_name) }}" required class="lux-input">
                        @error('full_name')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="lux-input">
                        @error('email')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Số điện thoại</label>
                        <input name="phone" value="{{ old('phone', $user->phone) }}" class="lux-input font-mono">
                        @error('phone')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Vai trò *</label>
                        <select name="role_id" required {{ $isSelf ? 'disabled' : '' }} class="lux-select disabled:opacity-50">
                            @foreach($roles as $role)
                                @if(($isCustomer && $role->name === 'CUSTOMER') || (!$isCustomer && $role->name !== 'CUSTOMER'))
                                    <option value="{{ $role->id }}" {{ (string) old('role_id', $currentRole?->id) === (string) $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        @if($isSelf)
                            <input type="hidden" name="role_id" value="{{ $currentRole?->id }}">
                            <p class="text-[10px] text-zinc-400 mt-1">Không thể tự thay đổi vai trò của tài khoản đang đăng nhập.</p>
                        @endif
                        @error('role_id')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                @if(!$isCustomer)
                    <div class="border-t border-white/10 pt-5 space-y-4">
                        <h4 class="text-xs font-bold text-white uppercase tracking-wider">Hồ Sơ Nhân Viên</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs">
                            <div>
                                <label class="block text-zinc-300 font-semibold mb-1.5">Showroom</label>
                                <select name="showroom_id" class="lux-select">
                                    <option value="">Chưa phân showroom</option>
                                    @foreach($showrooms as $showroom)
                                        <option value="{{ $showroom->id }}" {{ (string) old('showroom_id', $user->employee?->showroom_id) === (string) $showroom->id ? 'selected' : '' }}>{{ $showroom->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-zinc-300 font-semibold mb-1.5">Phòng ban</label>
                                <input name="department" value="{{ old('department', $user->employee?->department) }}" class="lux-input">
                            </div>
                            <div>
                                <label class="block text-zinc-300 font-semibold mb-1.5">Chức vụ</label>
                                <input name="position" value="{{ old('position', $user->employee?->position) }}" class="lux-input">
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end border-t border-white/10 pt-5">
                    <button type="submit" class="lux-btn-gold px-6 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Lưu Thay Đổi</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Cột phải: Đổi mật khẩu (nhân viên) hoặc nâng hạng VIP (khách hàng) và khóa/mở khóa tài khoản -->
        <div class="lg:col-span-4 space-y-6">
            @if(!$isCustomer)
                <form action="{{ route('admin.users.password', $user) }}" method="POST" class="lux-admin-card p-5 space-y-4" data-lux-card>
                    @csrf
                    @method('PUT')
                    <div class="border-b border-white/10 pb-3">
                        <h3 class="text-sm font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-key text-amber-400"></i> Đổi Mật Khẩu Nhân Viên
                        </h3>
                        <p class="text-[11px] text-zinc-400 mt-1">Các phiên đăng nhập khác sẽ bị kết thúc sau khi đổi mật khẩu.</p>
                    </div>
                    <div class="text-xs">
                        <label class="block text-zinc-300 font-semibold mb-1.5">Mật khẩu mới</label>
                        <input type="password" name="password" required class="lux-input">
                    </div>
                    <div class="text-xs">
                        <label class="block text-zinc-300 font-semibold mb-1.5">Nhập lại mật khẩu</label>
                        <input type="password" name="password_confirmation" required class="lux-input">
                        @error('password')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="lux-btn-gold w-full py-2.5 rounded-xl text-xs font-bold">
                        Xác Nhận Đổi Mật Khẩu
                    </button>
                </form>
            @else
                <div class="lux-admin-card p-5 space-y-4" data-lux-card>
                    <div class="border-b border-white/10 pb-3">
                        <h3 class="text-sm font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-gem text-amber-400"></i> Thành Viên VIP
                        </h3>
                        <p class="text-[11px] text-zinc-400 mt-1">Cấp hoặc thu hồi đặc quyền VIP cho tài khoản khách hàng.</p>
                    </div>
                    @if($user->customer?->is_vip)
                        <div class="lux-glass-gold p-3.5 rounded-xl text-xs">
                            <p class="font-bold text-amber-400">Đang là thành viên VIP</p>
                            <p class="text-[10px] text-zinc-400 mt-1 lux-tabular">Từ {{ $user->customer->vip_since?->format('d/m/Y H:i') ?? 'N/A' }}</p>
                        </div>
                    @endif
                    <form action="{{ route('admin.users.vip', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-bold {{ $user->customer?->is_vip ? 'lux-btn-crystal' : 'lux-btn-gold' }}">
                            {{ $user->customer?->is_vip ? 'Thu Hồi Thành Viên VIP' : 'Cấp Thành Viên VIP' }}
                        </button>
                    </form>
                </div>
            @endif

            <div class="lux-admin-card p-5 space-y-4" data-lux-card>
                <div class="border-b border-white/10 pb-3">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-sky-400"></i> Bảo Mật Tài Khoản
                    </h3>
                    <p class="text-[11px] text-zinc-400 mt-1">Khóa tài khoản sẽ đăng xuất người dùng khỏi tất cả thiết bị.</p>
                </div>
                @if($isSelf)
                    <p class="lux-spec-tile p-3 text-[11px] text-zinc-400">Không thể tự khóa tài khoản đang đăng nhập.</p>
                @else
                    <form action="{{ route('admin.users.status', $user) }}" method="POST"
                        onsubmit="return confirm('{{ $user->is_active ? 'Bạn chắc chắn muốn khóa tài khoản này?' : 'Mở khóa tài khoản này?' }}');">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="w-full py-2.5 rounded-xl text-xs font-bold border transition-colors {{ $user->is_active ? 'bg-rose-500/10 text-rose-400 border-rose-500/30 hover:bg-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/20' }}">
                            <i class="fa-solid {{ $user->is_active ? 'fa-lock' : 'fa-lock-open' }} mr-1.5"></i>
                            {{ $user->is_active ? 'Khóa Tài Khoản' : 'Mở Khóa Tài Khoản' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
