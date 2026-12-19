@extends('layouts.app')

@section('title', 'Danh Sách Đặt Cọc Của Tôi – AutoLux')

@section('content')
<!-- Tiêu đề trang lịch sử đặt cọc giữ xe -->
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="lux-eyebrow">Tài Khoản Khách Hàng</span>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-2">
                Lịch Sử Đặt Cọc <span class="lux-text-foil">Giữ Xe</span>
            </h1>
            <p class="text-xs text-zinc-400 mt-1.5">Theo dõi các phiếu giữ mã VIN độc quyền, trạng thái cọc và thời hạn bảo lưu xe của quý khách.</p>
        </div>

        <a href="{{ route('vehicles.index') }}" class="lux-btn-gold gold-gradient-bg px-5 py-3 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 shadow-lg whitespace-nowrap">
            <i class="fa-solid fa-car-side"></i>
            <span>Khám Phá Kho Xe</span>
        </a>
    </div>
</div>

<!-- Nội dung danh sách giao dịch đặt cọc -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($reservations->isEmpty())
        <!-- Thông báo khi khách hàng chưa có giao dịch đặt cọc -->
        <div class="lux-empty-state max-w-lg mx-auto space-y-4" data-lux-card>
            <div class="w-16 h-16 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <h3 class="font-editorial text-2xl font-bold text-white">Quý khách chưa có giao dịch đặt cọc nào</h3>
            <p class="text-xs text-zinc-400 leading-relaxed">Duyệt qua bộ sưu tập siêu xe tuyển chọn và đặt cọc trực tuyến để giữ chỗ độc quyền chiếc xe mơ ước.</p>
            <div class="pt-2">
                <a href="{{ route('vehicles.index') }}" class="lux-btn-gold gold-gradient-bg inline-flex items-center gap-2 px-6 py-3 rounded-full text-xs font-bold shadow-lg">
                    <i class="fa-solid fa-gem"></i>
                    <span>Xem Kho Xe Có Sẵn</span>
                </a>
            </div>
        </div>
    @else
        <!-- Bảng danh sách đặt cọc và phân trang -->
        <div class="lux-table-wrap" data-lux-card>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr>
                            <th class="p-4 whitespace-nowrap">Mã Đặt Cọc</th>
                            <th class="p-4">Mẫu Xe</th>
                            <th class="p-4 whitespace-nowrap">Tiền Cọc</th>
                            <th class="p-4 whitespace-nowrap">Phương Thức</th>
                            <th class="p-4 whitespace-nowrap">Trạng Thái</th>
                            <th class="p-4 whitespace-nowrap">Thời Hạn Giữ Chỗ</th>
                            <th class="p-4 whitespace-nowrap">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $res)
                            @php
                                $resStatusMap = [
                                    'PAID'               => ['label' => 'Đã Đặt Cọc', 'class' => 'lux-badge-emerald'],
                                    'CONVERTED_TO_ORDER' => ['label' => 'Đã Lập Hợp Đồng', 'class' => 'lux-badge-sapphire'],
                                    'CANCELLED'          => ['label' => 'Đã Hủy', 'class' => 'lux-badge-ruby'],
                                    'EXPIRED'            => ['label' => 'Hết Hạn', 'class' => 'lux-badge-ruby'],
                                    'PENDING_PAYMENT'    => ['label' => 'Chờ Thanh Toán', 'class' => 'lux-badge-gold'],
                                ];
                                $st = $resStatusMap[$res->status] ?? ['label' => $res->status, 'class' => 'lux-badge-gold'];
                            @endphp
                            <tr>
                                <td class="p-4 font-mono font-bold text-amber-400 whitespace-nowrap lux-tabular">{{ $res->reservation_code }}</td>
                                <td class="p-4">
                                    <p class="font-bold text-white">{{ $res->vehicle->title }}</p>
                                    @if($res->vehicle->variant?->model?->brand)
                                        <p class="text-[10px] text-zinc-400 uppercase tracking-wider mt-0.5">{{ $res->vehicle->variant->model->brand->name }}</p>
                                    @endif
                                </td>
                                <td class="p-4 font-bold text-white whitespace-nowrap lux-tabular">{{ number_format($res->deposit_amount, 0, ',', '.') }} VNĐ</td>
                                <td class="p-4 text-zinc-300 whitespace-nowrap">
                                    <span class="lux-badge-platinum">{{ $res->payment_method }}</span>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <span class="{{ $st['class'] }}">{{ $st['label'] }}</span>
                                </td>
                                <td class="p-4 text-zinc-400 whitespace-nowrap lux-tabular">{{ $res->expires_at->format('d/m/Y') }}</td>
                                <td class="p-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('reservations.show', $res->id) }}" class="lux-btn-crystal px-3 py-1.5 rounded-lg text-xs font-semibold">
                                            Xem Chi Tiết
                                        </a>
                                        @if($res->payment_status !== 'PAID' && $res->status === 'PENDING_PAYMENT')
                                            <a href="{{ route('payments.checkout', ['type' => 'reservation', 'id' => $res->id]) }}" class="lux-btn-gold px-3 py-1.5 rounded-lg text-xs font-bold">
                                                Thanh Toán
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

        @if(method_exists($reservations, 'links'))
            <div class="mt-6">
                {{ $reservations->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
