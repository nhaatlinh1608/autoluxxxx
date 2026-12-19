@extends('layouts.admin')

@section('title', 'Quản Lý Lịch Lái Thử – AutoLux Admin')
@section('page_title', 'Quản Lý Lịch Hẹn Trải Nghiệm Lái Thử Xe')

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang quản lý lịch lái thử -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-calendar-check mr-1.5"></i> Trải Nghiệm Showroom</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Lịch Hẹn <span class="lux-text-foil font-editorial italic">Lái Thử VIP</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Phê duyệt khung giờ trải nghiệm siêu xe, xác minh GPLX và cập nhật tiến độ thực tế tại showroom.</p>
        </div>
        <span class="lux-badge-gold px-3.5 py-1.5 rounded-full text-xs font-bold lux-tabular w-fit">
            {{ $bookings->total() }} Lịch Hẹn
        </span>
    </div>

    <!-- Bộ lọc lịch hẹn lái thử theo trạng thái -->
    <form action="{{ route('admin.test-drives.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div style="min-width: 240px;">
            <select name="status" class="lux-select">
                <option value="">Tất cả trạng thái</option>
                <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Chờ xác nhận (Pending)</option>
                <option value="CONFIRMED" {{ request('status') === 'CONFIRMED' ? 'selected' : '' }}>Đã chốt lịch (Confirmed)</option>
                <option value="COMPLETED" {{ request('status') === 'COMPLETED' ? 'selected' : '' }}>Đã hoàn tất lái thử (Completed)</option>
                <option value="CANCELLED" {{ request('status') === 'CANCELLED' ? 'selected' : '' }}>Đã hủy (Cancelled)</option>
                <option value="NO_SHOW" {{ request('status') === 'NO_SHOW' ? 'selected' : '' }}>Khách không đến (No-show)</option>
            </select>
        </div>
        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Lọc Lịch</span>
        </button>
        @if(request()->filled('status'))
            <a href="{{ route('admin.test-drives.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    <!-- Bảng danh sách lịch hẹn lái thử -->
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã Hẹn</th>
                        <th class="p-3.5">Khách Hàng</th>
                        <th class="p-3.5">Mẫu Xe Lái Thử</th>
                        <th class="p-3.5">Số GPLX</th>
                        <th class="p-3.5">Ngày Lái Thử</th>
                        <th class="p-3.5">Khung Giờ</th>
                        <th class="p-3.5">Showroom</th>
                        <th class="p-3.5">Trạng Thái</th>
                        <th class="p-3.5 text-right">Cập Nhật</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-amber-400 lux-tabular">{{ $b->booking_code }}</td>
                            <td class="p-3.5">
                                <p class="font-bold text-white">{{ $b->customer_name }}</p>
                                <span class="text-[10px] text-zinc-400 font-mono lux-tabular">{{ $b->phone }}</span>
                            </td>
                            <td class="p-3.5 font-bold text-white">{{ $b->vehicle->title }}</td>
                            <td class="p-3.5 font-mono text-zinc-300 lux-tabular">{{ $b->driver_license_number }}</td>
                            <td class="p-3.5 text-zinc-200 lux-tabular">{{ $b->preferred_date->format('d/m/Y') }}</td>
                            <td class="p-3.5">
                                <span class="lux-chip text-[10px] lux-tabular">{{ $b->time_slot }}</span>
                            </td>
                            <td class="p-3.5 text-zinc-400">{{ $b->showroom->name }}</td>
                            <td class="p-3.5">
                                <span class="
                                    @if($b->status === 'CONFIRMED') lux-badge-emerald
                                    @elseif($b->status === 'COMPLETED') lux-badge-sapphire
                                    @elseif($b->status === 'CANCELLED') lux-badge-ruby
                                    @else lux-badge-gold @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <form action="{{ route('admin.test-drives.update_status', $b->id) }}" method="POST" class="inline-flex gap-1.5 items-center">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="lux-select" style="width: auto; min-width: 112px; padding: 0.35rem 2rem 0.35rem 0.65rem; font-size: 11px;">
                                        <option value="CONFIRMED" {{ $b->status === 'CONFIRMED' ? 'selected' : '' }}>Duyệt Lịch</option>
                                        <option value="COMPLETED" {{ $b->status === 'COMPLETED' ? 'selected' : '' }}>Hoàn Tất</option>
                                        <option value="CANCELLED" {{ $b->status === 'CANCELLED' ? 'selected' : '' }}>Hủy Hẹn</option>
                                    </select>
                                    <button type="submit" class="lux-btn-gold px-3 py-1.5 rounded-lg font-bold text-[10px] shrink-0">Lưu</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-10 text-center text-zinc-400">
                                <i class="fa-regular fa-calendar-check text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Chưa có lịch hẹn lái thử nào phù hợp bộ lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $bookings->links() }}
    </div>
</div>
@endsection
