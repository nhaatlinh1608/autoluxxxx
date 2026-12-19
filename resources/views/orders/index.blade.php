@extends('layouts.app')

@section('title', 'Đơn Hàng Mua Xe Của Tôi – AutoLux')

@section('content')
<!-- Tiêu đề trang danh sách đơn hàng mua xe -->
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="lux-eyebrow">Tài Khoản Khách Hàng</span>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-2">
                Hợp Đồng Mua Bán Xe <span class="lux-text-foil">Của Tôi</span>
            </h1>
            <p class="text-xs text-zinc-400 mt-1.5">Quản lý hợp đồng sở hữu xe, theo dõi thanh toán, xuất hóa đơn VAT và lịch trình bàn giao.</p>
        </div>

        <a href="{{ route('vehicles.index') }}" class="lux-btn-gold gold-gradient-bg px-5 py-3 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 shadow-lg whitespace-nowrap">
            <i class="fa-solid fa-car-side"></i>
            <span>Khám Phá Kho Xe</span>
        </a>
    </div>
</div>

<!-- Danh sách hợp đồng mua bán xe của khách hàng -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($orders->isEmpty())
        <!-- Trạng thái trống khi khách hàng chưa có đơn mua xe -->
        <div class="lux-empty-state max-w-lg mx-auto space-y-4" data-lux-card>
            <div class="w-16 h-16 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="font-editorial text-2xl font-bold text-white">Quý khách chưa có hợp đồng mua xe nào</h3>
            <p class="text-xs text-zinc-400 leading-relaxed">Khám phá bộ sưu tập siêu xe &amp; xe sang nhập khẩu chính hãng để tiến hành đặt cọc hoặc lập hợp đồng trực tuyến.</p>
            <div class="pt-2">
                <a href="{{ route('vehicles.index') }}" class="lux-btn-gold gold-gradient-bg inline-flex items-center gap-2 px-6 py-3 rounded-full text-xs font-bold shadow-lg">
                    <i class="fa-solid fa-gem"></i>
                    <span>Khám Phá Kho Xe Có Sẵn</span>
                </a>
            </div>
        </div>
    @else
        <!-- Bảng danh sách hợp đồng mua xe -->
        <div class="lux-table-wrap" data-lux-card>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr>
                            <th class="p-4 whitespace-nowrap">Mã Hợp Đồng</th>
                            <th class="p-4">Mẫu Xe</th>
                            <th class="p-4 whitespace-nowrap">Tổng Tiền Trọn Gói</th>
                            <th class="p-4 whitespace-nowrap">Đã Thanh Toán</th>
                            <th class="p-4 whitespace-nowrap">Còn Lại</th>
                            <th class="p-4 whitespace-nowrap">Trạng Thái Đơn</th>
                            <th class="p-4 whitespace-nowrap">Thanh Toán</th>
                            <th class="p-4 whitespace-nowrap">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $ord)
                            @php
                                $orderStatusMap = [
                                    'COMPLETED'  => ['label' => 'Hoàn Tất', 'class' => 'lux-badge-emerald'],
                                    'PROCESSING' => ['label' => 'Đang Xử Lý', 'class' => 'lux-badge-sapphire'],
                                    'CONFIRMED'  => ['label' => 'Đã Xác Nhận', 'class' => 'lux-badge-gold'],
                                    'CANCELLED'  => ['label' => 'Đã Hủy', 'class' => 'lux-badge-ruby'],
                                    'PENDING'    => ['label' => 'Chờ Xác Nhận', 'class' => 'lux-badge-platinum'],
                                ];
                                $ordSt = $orderStatusMap[$ord->status] ?? ['label' => $ord->status, 'class' => 'lux-badge-platinum'];

                                $payStatusMap = [
                                    'FULLY_PAID' => ['label' => 'Đã Thanh Toán Đủ', 'class' => 'lux-badge-emerald'],
                                    'PARTIAL'    => ['label' => 'Thanh Toán Một Phần', 'class' => 'lux-badge-gold'],
                                    'UNPAID'     => ['label' => 'Chưa Thanh Toán', 'class' => 'lux-badge-ruby'],
                                ];
                                $paySt = $payStatusMap[$ord->payment_status] ?? ['label' => $ord->payment_status, 'class' => 'lux-badge-ruby'];
                            @endphp
                            <tr>
                                <td class="p-4 font-mono font-bold text-amber-400 whitespace-nowrap lux-tabular">{{ $ord->order_code }}</td>
                                <td class="p-4">
                                    <p class="font-bold text-white">{{ $ord->vehicle->title }}</p>
                                    @if($ord->vehicle->variant?->model?->brand)
                                        <p class="text-[10px] text-zinc-400 uppercase tracking-wider mt-0.5">{{ $ord->vehicle->variant->model->brand->name }}</p>
                                    @endif
                                </td>
                                <td class="p-4 font-bold text-white whitespace-nowrap lux-tabular">{{ number_format($ord->total_amount, 0, ',', '.') }} VNĐ</td>
                                <td class="p-4 text-emerald-400 font-bold whitespace-nowrap lux-tabular">{{ number_format($ord->paid_amount, 0, ',', '.') }} VNĐ</td>
                                <td class="p-4 text-rose-400 font-bold whitespace-nowrap lux-tabular">{{ number_format($ord->remaining_balance, 0, ',', '.') }} VNĐ</td>
                                <td class="p-4 whitespace-nowrap">
                                    <span class="{{ $ordSt['class'] }}">{{ $ordSt['label'] }}</span>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <span class="{{ $paySt['class'] }}">{{ $paySt['label'] }}</span>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('orders.show', $ord->id) }}" class="lux-btn-crystal px-3 py-1.5 rounded-lg text-xs font-semibold">
                                            Chi Tiết
                                        </a>
                                        @if($ord->remaining_balance > 0)
                                            <a href="{{ route('payments.checkout', ['type' => 'order', 'id' => $ord->id]) }}" class="lux-btn-gold px-3 py-1.5 rounded-lg text-xs font-bold">
                                                Nộp Tiền
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($orders, 'links'))
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
