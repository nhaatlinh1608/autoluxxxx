@extends('layouts.app')

@section('title', 'Lịch Hẹn Lái Thử Của Tôi – AutoLux')

@section('content')
<!-- Tiêu đề trang lịch hẹn lái thử của tôi -->
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="lux-eyebrow text-xs font-bold text-amber-500 uppercase tracking-widest">
                <i class="fa-solid fa-crown mr-1.5"></i> Tài Khoản Khách Hàng
            </span>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-1.5">
                Lịch Hẹn Lái Thử <span class="lux-text-foil">Của Tôi</span>
            </h1>
            <p class="text-xs text-zinc-400 mt-1.5">Theo dõi toàn bộ lịch trải nghiệm siêu xe riêng tư đã đăng ký cùng chuyên viên AutoLux.</p>
        </div>

        <a href="{{ route('test-drive.create') }}" class="lux-btn-gold gold-gradient-bg px-5 py-3 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 shadow-lg whitespace-nowrap">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Đặt Lịch Lái Thử Mới</span>
        </a>
    </div>
</div>

<!-- Danh sách lịch hẹn lái thử của khách hàng -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($bookings->isEmpty())
        <!-- Thông báo khi chưa có lịch hẹn lái thử -->
        <div class="lux-empty-state max-w-lg mx-auto space-y-4" data-lux-card>
            <div class="w-16 h-16 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h3 class="font-editorial text-2xl font-bold text-white">Quý khách chưa có lịch hẹn lái thử nào</h3>
            <p class="text-xs text-zinc-400 leading-relaxed">Hãy đăng ký lái thử bất kỳ mẫu xe sang nào trong bộ sưu tập để trực tiếp cảm nhận hiệu năng và đẳng cấp chế tác.</p>
            <div class="pt-2">
                <a href="{{ route('test-drive.create') }}" class="lux-btn-gold gold-gradient-bg inline-flex items-center gap-2 px-6 py-3 rounded-full text-xs font-bold shadow-lg">
                    <i class="fa-solid fa-car-side"></i>
                    <span>Đăng Ký Lái Thử Ngay</span>
                </a>
            </div>
        </div>
    @else
        <!-- Bảng lịch sử đặt lịch lái thử và phân trang -->
        <div class="lux-table-wrap" data-lux-card>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr>
                            <th class="p-4 whitespace-nowrap">Mã Lịch Hẹn</th>
                            <th class="p-4">Mẫu Xe</th>
                            <th class="p-4">Showroom</th>
                            <th class="p-4 whitespace-nowrap">Ngày Hẹn</th>
                            <th class="p-4 whitespace-nowrap">Khung Giờ</th>
                            <th class="p-4 whitespace-nowrap">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $b)
                            @php
                                $statusMap = [
                                    'CONFIRMED' => ['label' => 'Đã Xác Nhận', 'class' => 'lux-badge-emerald'],
                                    'COMPLETED' => ['label' => 'Hoàn Tất', 'class' => 'lux-badge-sapphire'],
                                    'CANCELLED' => ['label' => 'Đã Hủy', 'class' => 'lux-badge-ruby'],
                                    'PENDING'   => ['label' => 'Chờ Xác Nhận', 'class' => 'lux-badge-gold'],
                                ];
                                $st = $statusMap[$b->status] ?? ['label' => $b->status, 'class' => 'lux-badge-gold'];
                            @endphp
                            <tr>
                                <td class="p-4 font-mono font-bold text-amber-400 whitespace-nowrap lux-tabular">{{ $b->booking_code }}</td>
                                <td class="p-4">
                                    <p class="font-bold text-white">{{ $b->vehicle->title }}</p>
                                    @if($b->vehicle->variant?->model?->brand)
                                        <p class="text-[10px] text-zinc-400 uppercase tracking-wider mt-0.5">{{ $b->vehicle->variant->model->brand->name }}</p>
                                    @endif
                                </td>
                                <td class="p-4 text-zinc-300">{{ $b->showroom->name }}</td>
                                <td class="p-4 text-zinc-300 whitespace-nowrap lux-tabular">{{ $b->preferred_date->format('d/m/Y') }}</td>
                                <td class="p-4 text-zinc-300 whitespace-nowrap lux-tabular">{{ $b->time_slot }}</td>
                                <td class="p-4 whitespace-nowrap">
                                    <span class="{{ $st['class'] }}">{{ $st['label'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
