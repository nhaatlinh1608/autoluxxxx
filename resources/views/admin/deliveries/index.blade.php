@extends('layouts.admin')

@section('title', 'Quản Lý Bàn Giao Xe & PDI – AutoLux Admin')
@section('page_title', 'Quy Trình Kiểm Tra Kỹ Thuật PDI & Lễ Bàn Giao Xe')

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang quản lý bàn giao xe & PDI -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-truck-ramp-box mr-1.5"></i> Bàn Giao &amp; Kiểm Định 168 Điểm</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Quy Trình <span class="lux-text-foil font-editorial italic">PDI &amp; Lễ Bàn Giao</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Điều phối lịch kiểm tra kỹ thuật trước giao xe, tình trạng bấm biển số và cập nhật trạng thái trao chìa khóa.</p>
        </div>
        <span class="lux-badge-gold px-3.5 py-1.5 rounded-full text-xs font-bold lux-tabular w-fit">
            {{ $deliveries->total() }} Lịch Bàn Giao
        </span>
    </div>

    <!-- Bảng quản lý danh sách lịch bàn giao xe & PDI -->
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã Giao Xe</th>
                        <th class="p-3.5">Mã HĐ</th>
                        <th class="p-3.5">Mẫu Xe</th>
                        <th class="p-3.5">Khách Nhận Xe</th>
                        <th class="p-3.5">Địa Điểm Bàn Giao</th>
                        <th class="p-3.5">Thời Gian</th>
                        <th class="p-3.5">Biển Số</th>
                        <th class="p-3.5">Trạng Thái</th>
                        <th class="p-3.5 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries as $del)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-amber-400 lux-tabular">{{ $del->delivery_code }}</td>
                            <td class="p-3.5 font-mono text-zinc-300 lux-tabular">{{ $del->order->order_code }}</td>
                            <td class="p-3.5 font-bold text-white">{{ $del->vehicle->title }}</td>
                            <td class="p-3.5">
                                <p class="font-bold text-white">{{ $del->recipient_name }}</p>
                                <span class="text-[10px] text-zinc-400 font-mono lux-tabular">{{ $del->recipient_phone }}</span>
                            </td>
                            <td class="p-3.5 text-zinc-300 max-w-[180px] truncate">{{ $del->delivery_location }}</td>
                            <td class="p-3.5 text-zinc-200 lux-tabular">{{ $del->delivery_date->format('H:i d/m/Y') }}</td>
                            <td class="p-3.5">
                                <span class="lux-chip font-mono font-bold text-[11px] lux-tabular">
                                    {{ $del->license_plate ?? 'Đang bấm biển' }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                <span class="
                                    @if($del->status === 'COMPLETED') lux-badge-emerald
                                    @elseif($del->status === 'DELIVERING') lux-badge-sapphire
                                    @else lux-badge-gold @endif">
                                    {{ $del->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <form action="{{ route('admin.deliveries.update_status', $del->id) }}" method="POST" class="inline-flex gap-1.5 items-center">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="lux-select" style="width: auto; min-width: 126px; padding: 0.35rem 2rem 0.35rem 0.65rem; font-size: 11px;">
                                        <option value="SCHEDULED" {{ $del->status === 'SCHEDULED' ? 'selected' : '' }}>Đã Xếp Lịch</option>
                                        <option value="DELIVERING" {{ $del->status === 'DELIVERING' ? 'selected' : '' }}>Đang Bàn Giao</option>
                                        <option value="COMPLETED" {{ $del->status === 'COMPLETED' ? 'selected' : '' }}>Đã Hoàn Tất</option>
                                    </select>
                                    <button type="submit" class="lux-btn-gold px-3 py-1.5 rounded-lg font-bold text-[10px] shrink-0">Lưu</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-truck-ramp-box text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Chưa có lịch bàn giao xe nào được xếp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phân trang -->
    <div>
        {{ $deliveries->links() }}
    </div>
</div>
@endsection
