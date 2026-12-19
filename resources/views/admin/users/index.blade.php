{{-- =======================================================================
     QUẢN LÝ TÀI KHOẢN NGƯỜI DÙNG, PHÂN QUYỀN & THÀNH VIÊN VIP (USERS INDEX)
     Controller: Admin\UserController@index
     Chức năng: Thống kê tài khoản theo nhóm, lọc theo vai trò/trạng thái/VIP,
                hiển thị ảnh đại diện (URL ngoài hoặc tệp nội bộ uploads/avatars)
                kèm monogram dự phòng, cấp/thu hồi VIP và khóa/mở khóa tài khoản.
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Quản Lý Tài Khoản – AutoLux Admin')
@section('page_title', 'Quản Lý Tài Khoản & Thành Viên VIP')

@section('content')
@php
    // Hàm tạo 2 ký tự viết tắt (monogram) từ họ tên tiếng Việt làm ảnh đại diện dự phòng khi user chưa có avatar
    $makeInitials = function (?string $name): string {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts) return 'AL';
        if (count($parts) === 1) return mb_strtoupper(mb_substr($parts[0], 0, 2, 'UTF-8'), 'UTF-8');
        return mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8') . mb_substr(end($parts), 0, 1, 'UTF-8'), 'UTF-8');
    };
@endphp
<div class="space-y-6 max-w-[1600px] mx-auto">
    {{-- Đầu trang & nút tạo tài khoản nhân viên/khách hàng mới --}}
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-users-gear mr-1.5"></i> Phân Quyền &amp; Hội Viên</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Tài Khoản <span class="lux-text-foil font-editorial italic">&amp; Thành Viên VIP</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Quản lý đội ngũ nhân sự showroom, đặc quyền hội viên VIP và trạng thái bảo mật đăng nhập.</p>
        </div>

        <a href="{{ route('admin.users.create') }}"
            class="lux-btn-gold px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 w-fit">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tạo Tài Khoản Mới</span>
        </a>
    </div>

    {{-- 5 thẻ thống kê nhanh theo nhóm tài khoản ($stats từ UserController) --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3" data-reveal-group>
        @foreach([
            ['label' => 'Tổng tài khoản', 'value' => $stats['total'], 'icon' => 'fa-users', 'color' => 'text-white'],
            ['label' => 'Nhân viên', 'value' => $stats['staff'], 'icon' => 'fa-user-tie', 'color' => 'text-sky-400'],
            ['label' => 'Khách hàng', 'value' => $stats['customers'], 'icon' => 'fa-user', 'color' => 'text-emerald-400'],
            ['label' => 'Thành viên VIP', 'value' => $stats['vip'], 'icon' => 'fa-gem', 'color' => 'text-amber-400'],
            ['label' => 'Đang bị khóa', 'value' => $stats['locked'], 'icon' => 'fa-user-lock', 'color' => 'text-rose-400'],
        ] as $stat)
            <div class="lux-kpi-card p-4" data-lux-card data-reveal-item>
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-zinc-400 font-bold">{{ $stat['label'] }}</p>
                        <p class="text-2xl font-black mt-1 lux-tabular {{ $stat['color'] }}">{{ number_format($stat['value']) }}</p>
                    </div>
                    <i class="fa-solid {{ $stat['icon'] }} {{ $stat['color'] }} text-base opacity-75"></i>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Form bộ lọc GET: tìm kiếm từ khóa, lọc theo vai trò RBAC, trạng thái khóa và bộ lọc riêng thành viên VIP --}}
    <form action="{{ route('admin.users.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div class="flex-1" style="min-width: 220px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tên, email, SĐT, username..."
                class="lux-input">
        </div>

        <div style="min-width: 175px;">
            <select name="role" class="lux-select">
                <option value="">Tất cả vai trò</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ $role->display_name }}</option>
                @endforeach
            </select>
        </div>

        <div style="min-width: 175px;">
            <select name="status" class="lux-select">
                <option value="">Tất cả trạng thái</option>
                <option value="ACTIVE" {{ request('status') === 'ACTIVE' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="LOCKED" {{ request('status') === 'LOCKED' ? 'selected' : '' }}>Đang bị khóa</option>
            </select>
        </div>

        <label class="lux-glass inline-flex items-center gap-2 text-xs text-zinc-200 font-semibold px-3.5 py-2.5 rounded-xl cursor-pointer">
            <input type="checkbox" name="vip" value="1" {{ request()->boolean('vip') ? 'checked' : '' }} class="accent-amber-500">
            <span>Chỉ VIP</span>
        </label>

        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Lọc</span>
        </button>
        @if(request()->hasAny(['keyword', 'role', 'status', 'vip']))
            <a href="{{ route('admin.users.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    {{-- Bảng quản lý danh sách tài khoản, huy hiệu vai trò & nút thao tác nhanh (VIP / Khóa / Chỉnh sửa) --}}
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Tài Khoản</th>
                        <th class="p-3.5">Vai Trò</th>
                        <th class="p-3.5">Mã / Showroom</th>
                        <th class="p-3.5">Đăng Nhập</th>
                        <th class="p-3.5">Trạng Thái</th>
                        <th class="p-3.5 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $account)
                        @php
                            // Xác định vai trò chính và chuẩn hóa đường dẫn ảnh đại diện (URL ngoài hoặc tệp nội bộ uploads/avatars/...)
                            $role = $account->roles->first();
                            $isCustomer = $role?->name === 'CUSTOMER';
                            $avatarUrl = $account->avatar
                                ? (\Illuminate\Support\Str::startsWith($account->avatar, ['http://', 'https://'])
                                    ? $account->avatar
                                    : asset(ltrim($account->avatar, '/')))
                                : null;
                        @endphp
                        <tr>
                            <td class="p-3.5">
                                <div class="flex items-center gap-3 min-w-64">
                                    <div class="relative flex-shrink-0">
                                        @if($avatarUrl)
                                            <img src="{{ $avatarUrl }}" alt="{{ $account->full_name }}"
                                                class="w-10 h-10 rounded-full object-cover border border-amber-500/40">
                                        @else
                                            <span class="lux-avatar-crest lux-avatar-crest--md">{{ $makeInitials($account->full_name) }}</span>
                                        @endif
                                        @if($account->customer?->is_vip)
                                            <span class="absolute -right-1 -bottom-1 w-5 h-5 rounded-full bg-amber-500 text-black flex items-center justify-center border-2 border-zinc-900" title="Thành viên VIP">
                                                <i class="fa-solid fa-gem text-[8px]"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">{{ $account->full_name }}</p>
                                        <p class="text-[11px] text-zinc-400">{{ $account->email }}</p>
                                        <p class="text-[10px] text-zinc-500 font-mono lux-tabular">{{ $account->phone ?: 'Chưa có SĐT' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5">
                                <span class="{{ $isCustomer ? 'lux-badge-emerald' : 'lux-badge-sapphire' }}">
                                    {{ $role?->display_name ?? 'Chưa phân quyền' }}
                                </span>
                                @if($account->customer?->is_vip)
                                    <span class="block mt-1.5 text-[10px] font-black text-amber-400">
                                        <i class="fa-solid fa-gem mr-1"></i>VIP MEMBER
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-zinc-300">
                                <p class="font-mono font-semibold text-amber-400 lux-tabular">{{ $account->employee?->employee_code ?? $account->customer?->customer_code ?? 'N/A' }}</p>
                                <p class="text-[10px] text-zinc-400 mt-1">{{ $account->employee?->showroom?->name ?? ($isCustomer ? 'Khách hàng AutoLux' : 'Chưa gán showroom') }}</p>
                            </td>
                            <td class="p-3.5">
                                <span class="text-zinc-200">{{ $account->provider === 'GOOGLE' ? 'Google' : 'Email & mật khẩu' }}</span>
                                <p class="text-[10px] text-zinc-400 mt-1 lux-tabular">{{ $account->created_at->format('d/m/Y') }}</p>
                            </td>
                            <td class="p-3.5">
                                <span class="{{ $account->is_active ? 'lux-badge-emerald' : 'lux-badge-ruby' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $account->is_active ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                    {{ $account->is_active ? 'Hoạt động' : 'Đã khóa' }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                {{-- Nhóm thao tác nhanh: bật/tắt VIP (chỉ khách hàng), khóa/mở khóa (trừ chính mình) và sửa phân quyền --}}
                                <div class="flex items-center justify-end gap-2 min-w-44">
                                    @if($isCustomer && $account->customer)
                                        <form action="{{ route('admin.users.vip', $account) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-2 rounded-xl border transition-colors {{ $account->customer->is_vip ? 'bg-amber-500/20 border-amber-500/40 text-amber-400' : 'lux-btn-crystal text-zinc-400' }}"
                                                title="{{ $account->customer->is_vip ? 'Thu hồi VIP' : 'Cấp VIP' }}">
                                                <i class="fa-solid fa-gem"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if(!$account->is(auth()->user()))
                                        <form action="{{ route('admin.users.status', $account) }}" method="POST"
                                            onsubmit="return confirm('{{ $account->is_active ? 'Khóa tài khoản này?' : 'Mở khóa tài khoản này?' }}');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="p-2 rounded-xl border transition-colors {{ $account->is_active ? 'bg-rose-500/10 border-rose-500/30 text-rose-400 hover:bg-rose-500/20' : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/20' }}"
                                                title="{{ $account->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}">
                                                <i class="fa-solid {{ $account->is_active ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.users.edit', $account) }}"
                                        class="lux-btn-crystal px-3 py-2 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-user-pen text-amber-400 text-[10px]"></i>
                                        <span>Quản lý</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-users text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Không tìm thấy tài khoản phù hợp với điều kiện lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}
</div>
@endsection
