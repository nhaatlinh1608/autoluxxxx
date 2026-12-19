@extends('layouts.admin')

@section('title', 'Quản Lý Hệ Thống Showroom – AutoLux Admin')
@section('page_title', 'Quản Lý Hệ Thống Showroom & Chi Nhánh')

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang quản lý mạng lưới showroom -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-store mr-1.5"></i> Mạng Lưới Chi Nhánh</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Hệ Thống <span class="lux-text-foil font-editorial italic">Showroom Flagship</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Quản lý thông tin định vị, giờ mở cửa, đường dây nóng và nhân sự trưng bày từng chi nhánh.</p>
        </div>

        <a href="{{ route('admin.showrooms.create') }}"
            class="lux-btn-gold px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 w-fit">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Thêm Showroom Mới</span>
        </a>
    </div>

    <!-- Thanh bộ lọc tìm kiếm showroom -->
    <form action="{{ route('admin.showrooms.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div class="relative flex-1" style="min-width: 240px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm tên, TP, hotline, địa chỉ..."
                class="lux-input" style="padding-left: 2.25rem;">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-amber-400 opacity-70 text-xs"></i>
        </div>

        <div style="min-width: 215px;">
            <select name="status" class="lux-select">
                <option value="">Tất cả trạng thái</option>
                <option value="ACTIVE" {{ request('status') === 'ACTIVE' ? 'selected' : '' }}>Đang Hoạt Động (ACTIVE)</option>
                <option value="INACTIVE" {{ request('status') === 'INACTIVE' ? 'selected' : '' }}>Tạm Ngừng (INACTIVE)</option>
            </select>
        </div>

        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Lọc Chi Nhánh</span>
        </button>
        @if(request()->hasAny(['keyword', 'status']))
            <a href="{{ route('admin.showrooms.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    <!-- Bảng danh sách hệ thống showroom -->
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã &amp; Tên Showroom</th>
                        <th class="p-3.5">Khu Vực</th>
                        <th class="p-3.5">Địa Chỉ Chi Tiết</th>
                        <th class="p-3.5">Hotline &amp; Email</th>
                        <th class="p-3.5">Khung Giờ Mở Cửa</th>
                        <th class="p-3.5 text-center">Xe &amp; Nhân Sự</th>
                        <th class="p-3.5">Trạng Thái</th>
                        <th class="p-3.5 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($showrooms as $s)
                        <tr>
                            <td class="p-3.5">
                                <span class="font-mono text-[10px] text-amber-400 font-bold uppercase block lux-tabular">{{ $s->code }}</span>
                                <span class="font-bold text-white text-sm">{{ $s->name }}</span>
                            </td>
                            <td class="p-3.5">
                                <span class="lux-chip text-[10px]">
                                    <i class="fa-solid fa-location-dot text-amber-400"></i> {{ $s->city }}
                                </span>
                            </td>
                            <td class="p-3.5 text-zinc-300 max-w-xs">{{ $s->address }}</td>
                            <td class="p-3.5">
                                <p class="font-mono font-bold text-amber-400 lux-tabular"><i class="fa-solid fa-phone mr-1 text-[10px]"></i> {{ $s->phone }}</p>
                                <p class="text-[11px] text-zinc-400">{{ $s->email ?? 'Chưa cập nhật' }}</p>
                            </td>
                            <td class="p-3.5 text-zinc-300 font-mono text-[11px] lux-tabular">
                                {{ \Carbon\Carbon::parse($s->opening_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($s->closing_time)->format('H:i') }}
                            </td>
                            <td class="p-3.5 text-center lux-tabular">
                                <span class="text-white font-bold">{{ $s->vehicles_count }}</span> <span class="text-zinc-400">xe</span>
                                <span class="px-1 text-zinc-600">/</span>
                                <span class="text-amber-400 font-bold">{{ $s->employees_count }}</span> <span class="text-zinc-400">NV</span>
                            </td>
                            <td class="p-3.5">
                                @if($s->status === 'ACTIVE')
                                    <span class="lux-badge-emerald">
                                        <i class="fa-solid fa-circle-check"></i> Hoạt Động
                                    </span>
                                @else
                                    <span class="lux-badge-ruby">
                                        <i class="fa-solid fa-circle-xmark"></i> Tạm Ngừng
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.showrooms.edit', $s->id) }}"
                                        class="lux-btn-crystal inline-flex items-center px-3 py-1.5 rounded-lg text-[11px] font-semibold" title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen-to-square text-amber-400 mr-1.5"></i> Sửa
                                    </a>
                                    <form action="{{ route('admin.showrooms.destroy', $s->id) }}" method="POST" class="inline-block"
                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa showroom này không?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 text-[11px] font-semibold transition-colors"
                                            title="Xóa">
                                            <i class="fa-solid fa-trash mr-1"></i> Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-store text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Không tìm thấy showroom nào phù hợp với bộ lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($showrooms->hasPages())
            <div class="p-4 border-t border-white/10">
                {{ $showrooms->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
