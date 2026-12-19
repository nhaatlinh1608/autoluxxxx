@extends('layouts.admin')

@section('title', 'Nhật Ký Kiểm Toán Hệ Thống – AutoLux Admin')
@section('page_title', 'Nhật Ký Kiểm Toán An Toàn & Bảo Mật Hệ Thống (Audit Trail)')

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang nhật ký kiểm toán -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-shield-halved mr-1.5"></i> Giám Sát &amp; Truy Vết</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Nhật Ký <span class="lux-text-foil font-editorial italic">Kiểm Toán Bảo Mật</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Ghi nhận chi tiết mọi thao tác đăng nhập, thay đổi kho xe, hợp đồng và xác nhận thanh toán theo địa chỉ IP.</p>
        </div>
        <span class="lux-badge-gold px-3.5 py-1.5 rounded-full text-xs font-bold lux-tabular w-fit">
            {{ $logs->total() }} Bản Ghi
        </span>
    </div>

    <!-- Bộ lọc nhật ký kiểm toán -->
    <form action="{{ route('admin.audit-logs.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div class="flex-1" style="min-width: 220px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo IP, tên người dùng..."
                class="lux-input">
        </div>

        <div style="min-width: 220px;">
            <select name="action" class="lux-select">
                <option value="">Tất cả hành động</option>
                <option value="LOGIN" {{ request('action') === 'LOGIN' ? 'selected' : '' }}>LOGIN (Đăng nhập)</option>
                <option value="CREATE_VEHICLE" {{ request('action') === 'CREATE_VEHICLE' ? 'selected' : '' }}>CREATE_VEHICLE (Tạo xe)</option>
                <option value="UPDATE_VEHICLE" {{ request('action') === 'UPDATE_VEHICLE' ? 'selected' : '' }}>UPDATE_VEHICLE (Sửa xe)</option>
                <option value="CREATE_ORDER" {{ request('action') === 'CREATE_ORDER' ? 'selected' : '' }}>CREATE_ORDER (Tạo đơn hàng)</option>
                <option value="PAYMENT_ORDER" {{ request('action') === 'PAYMENT_ORDER' ? 'selected' : '' }}>PAYMENT_ORDER (Thanh toán)</option>
            </select>
        </div>

        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Lọc Nhật Ký</span>
        </button>
        @if(request()->hasAny(['keyword', 'action']))
            <a href="{{ route('admin.audit-logs.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    <!-- Bảng danh sách nhật ký kiểm toán -->
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">ID</th>
                        <th class="p-3.5">Hành Động</th>
                        <th class="p-3.5">Phân Hệ</th>
                        <th class="p-3.5">Người Thực Hiện</th>
                        <th class="p-3.5">Địa Chỉ IP</th>
                        <th class="p-3.5">Dữ Liệu Thay Đổi</th>
                        <th class="p-3.5">Thời Gian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="p-3.5 font-mono text-zinc-400 lux-tabular">#{{ $log->id }}</td>
                            <td class="p-3.5 font-mono font-bold text-amber-400">{{ $log->action }}</td>
                            <td class="p-3.5">
                                <span class="lux-chip text-[10px]">{{ $log->module }}</span>
                            </td>
                            <td class="p-3.5 font-bold text-white">{{ $log->user->full_name ?? 'Khách vãng lai / Hệ thống' }}</td>
                            <td class="p-3.5 font-mono text-zinc-400 lux-tabular">{{ $log->ip_address }}</td>
                            <td class="p-3.5 max-w-xs truncate text-[11px] text-zinc-400 font-mono" title="{{ $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '' }}">
                                {{ $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '-' }}
                            </td>
                            <td class="p-3.5 text-zinc-400 lux-tabular">{{ $log->created_at->format('H:i:s d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-shield-halved text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Không tìm thấy bản ghi kiểm toán nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phân trang -->
    <div>
        {{ $logs->links() }}
    </div>
</div>
@endsection
