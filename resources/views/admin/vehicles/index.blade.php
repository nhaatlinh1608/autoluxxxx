{{-- =======================================================================
     QUẢN LÝ DANH SÁCH KHO XE TOÀN HỆ THỐNG (CRUD INDEX)
     Controller: Admin\VehicleController@index
     Chức năng: Lọc kho xe theo VIN/mã kho/trạng thái, phân quyền thêm/sửa/xóa
                (chỉ tài khoản Quản trị toàn quyền mới được chỉnh sửa kho).
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Quản Lý Kho Xe – AutoLux Admin')
@section('page_title', 'Danh Sách & Quản Lý Kho Xe Toàn Hệ Thống')

@section('content')
{{-- Kiểm tra quyền quản trị kho xe (Admin/Manager được phép thêm/sửa/xóa, Sales chỉ xem) --}}
@php($canManageInventory = auth()->user()->hasFullAdminAccess())
<div class="space-y-6 max-w-[1600px] mx-auto">
    {{-- Đầu trang & nút điều hướng sang biểu mẫu nhập xe mới (ẩn khi chỉ có quyền xem) --}}
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-car-side mr-1.5"></i> Tài Sản Trưng Bày</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Kho Siêu Xe <span class="lux-text-foil font-editorial italic">Toàn Hệ Thống</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Quản lý danh mục xe nhập khẩu, số khung VIN, giá bán niêm yết và trạng thái phân bổ tại showroom.</p>
        </div>

        @if($canManageInventory)
            <a href="{{ route('admin.vehicles.create') }}"
                class="lux-btn-gold px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 w-fit">
                <i class="fa-solid fa-plus"></i>
                <span>Nhập Xe Mới Vào Kho</span>
            </a>
        @else
            <span class="lux-badge-platinum px-4 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 w-fit">
                <i class="fa-solid fa-eye"></i>
                <span>Chế độ chỉ xem kho xe</span>
            </span>
        @endif
    </div>

    {{-- Form lọc GET: tìm kiếm theo số khung VIN / mã kho và lọc theo trạng thái AVAILABLE / RESERVED / SOLD --}}
    <form action="{{ route('admin.vehicles.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div class="flex-1" style="min-width: 220px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo VIN, mã xe..."
                class="lux-input">
        </div>

        <div style="min-width: 210px;">
            <select name="status" class="lux-select">
                <option value="">Tất cả trạng thái</option>
                <option value="AVAILABLE" {{ request('status') === 'AVAILABLE' ? 'selected' : '' }}>Sẵn sàng (Available)</option>
                <option value="RESERVED" {{ request('status') === 'RESERVED' ? 'selected' : '' }}>Đang giữ chỗ (Reserved)</option>
                <option value="SOLD" {{ request('status') === 'SOLD' ? 'selected' : '' }}>Đã bán (Sold)</option>
            </select>
        </div>

        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Lọc Kho Xe</span>
        </button>
        @if(request()->hasAny(['keyword', 'status']))
            <a href="{{ route('admin.vehicles.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    {{-- Bảng CRUD danh sách xe: hiển thị mã kho, ảnh thu nhỏ, VIN, giá bán, huy hiệu trạng thái & thao tác Sửa/Xóa --}}
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã Kho</th>
                        <th class="p-3.5">Mẫu Xe &amp; Dòng Xe</th>
                        <th class="p-3.5">Số Khung (VIN)</th>
                        <th class="p-3.5">Màu Sắc</th>
                        <th class="p-3.5">Showroom</th>
                        <th class="p-3.5">Giá Bán Niêm Yết</th>
                        <th class="p-3.5">Trạng Thái</th>
                        <th class="p-3.5 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $v)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-amber-400 lux-tabular">{{ $v->stock_code }}</td>
                            <td class="p-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $v->thumbnail_url }}" alt="{{ $v->title }}"
                                        class="w-14 h-9 rounded-lg object-cover flex-shrink-0 border border-amber-500/25">
                                    <div class="min-w-0">
                                        <p class="font-bold text-white truncate max-w-xs">{{ $v->title }}</p>
                                        <span class="text-[10px] text-zinc-400 lux-tabular">Năm SX {{ $v->manufacturing_year }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5 font-mono text-zinc-300 lux-tabular">{{ $v->vin }}</td>
                            <td class="p-3.5 text-zinc-400">{{ $v->exterior_color }}</td>
                            <td class="p-3.5 text-zinc-300">{{ $v->showroom->name ?? 'N/A' }}</td>
                            <td class="p-3.5 font-bold text-white lux-tabular">{{ number_format($v->selling_price, 0, ',', '.') }} VNĐ</td>
                            <td class="p-3.5">
                                <span class="
                                    @if($v->status === 'AVAILABLE') lux-badge-emerald
                                    @elseif($v->status === 'RESERVED') lux-badge-gold
                                    @elseif($v->status === 'SOLD') lux-badge-sapphire
                                    @else lux-badge-platinum @endif">
                                    {{ $v->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                {{-- Chỉ hiển thị nút Sửa & Form Xóa (method DELETE + CSRF) với tài khoản có quyền quản trị kho --}}
                                @if($canManageInventory)
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.vehicles.edit', $v->id) }}"
                                            class="lux-btn-crystal px-2.5 py-1.5 rounded-lg text-[11px] font-semibold" title="Chỉnh sửa xe">
                                            <i class="fa-solid fa-pen-to-square text-amber-400"></i>
                                        </a>
                                        <form action="{{ route('admin.vehicles.destroy', $v->id) }}" method="POST" class="inline-block"
                                            onsubmit="return confirm('Quý khách có chắc chắn muốn xoá xe này khỏi kho?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-rose-400 transition-colors"
                                                title="Xóa khỏi kho">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[10px] font-semibold text-zinc-500">Chỉ xem</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-car-side text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Không tìm thấy mẫu xe nào phù hợp với điều kiện lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Thanh phân trang tự động của Laravel Paginator --}}
    <div>
        {{ $vehicles->links() }}
    </div>
</div>
@endsection
