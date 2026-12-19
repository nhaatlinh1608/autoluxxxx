@extends('layouts.app')

@section('title', 'Chi Tiết Đơn Hàng #' . $order->order_code . ' – AutoLux')

@push('styles')
<style>
    .ord-step-done-emerald {
        background: linear-gradient(155deg, rgba(52, 211, 153, 0.16) 0%, rgba(12, 22, 32, 0.88) 100%) !important;
        border-color: rgba(52, 211, 153, 0.48) !important;
        box-shadow: inset 0 1px 0 rgba(167, 243, 208, 0.3), 0 12px 28px -16px rgba(16, 185, 129, 0.42) !important;
    }
    html.light .ord-step-done-emerald {
        background: linear-gradient(155deg, #F0FDF4 0%, #DCFCE7 100%) !important;
        border-color: rgba(16, 185, 129, 0.45) !important;
    }
    .ord-ledger-row {
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        padding-bottom: 0.6rem;
    }
    html.light .ord-ledger-row {
        border-bottom-color: rgba(180, 134, 34, 0.16);
    }
    .ord-delivery-box {
        background: rgba(8, 12, 22, 0.65);
        border: 1px solid rgba(243, 217, 139, 0.28);
    }
    html.light .ord-delivery-box {
        background: rgba(255, 253, 247, 0.92);
        border-color: rgba(180, 134, 34, 0.34);
    }
</style>
@endpush

@section('content')
@php
    $step1Done = in_array($order->status, ['CONFIRMED', 'PROCESSING', 'COMPLETED']);
    $step2Done = in_array($order->payment_status, ['PARTIAL', 'FULLY_PAID']);
    $step3Done = in_array($order->delivery_status, ['SCHEDULED', 'DELIVERED']);
    $step4Done = $order->delivery_status === 'DELIVERED';

    $payLabelMap = [
        'FULLY_PAID' => 'Đã thanh toán đủ',
        'PARTIAL'    => 'Đã thanh toán một phần',
        'UNPAID'     => 'Chờ thanh toán',
    ];
    $payLabel = $payLabelMap[$order->payment_status] ?? $order->payment_status;
@endphp

<!-- Tiêu đề chi tiết hợp đồng và các nút thao tác -->
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="lux-eyebrow">Hồ Sơ Hợp Đồng Mua Bán Xe</span>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-2 lux-tabular">
                <span class="lux-text-foil">{{ $order->order_code }}</span>
            </h1>
            <p class="text-xs text-zinc-400 mt-1.5 lux-tabular">
                <i class="fa-regular fa-clock text-amber-400 mr-1"></i>
                Ngày lập hợp đồng: {{ $order->created_at->format('d/m/Y H:i') }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="lux-btn-crystal px-4 py-2.5 rounded-xl text-xs font-bold flex items-center gap-2">
                <i class="fa-solid fa-print text-amber-400"></i>
                <span>Xem &amp; In Hóa Đơn VAT</span>
            </a>
            @if($order->remaining_balance > 0)
                <a href="{{ route('payments.checkout', ['type' => 'order', 'id' => $order->id]) }}" class="lux-btn-gold gold-gradient-bg px-5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Thanh Toán Số Còn Lại</span>
                </a>
            @endif
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Tiến trình thực hiện hợp đồng và bàn giao xe -->
    <div class="lux-glass glass-card p-6 sm:p-8 rounded-3xl shadow-2xl" data-lux-card>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
                <span class="lux-eyebrow">Hành Trình Sở Hữu</span>
                <h2 class="font-editorial text-2xl font-bold text-white mt-1">Tiến Trình Thực Hiện Hợp Đồng &amp; Bàn Giao Xe</h2>
            </div>
            <span class="{{ $step4Done ? 'lux-badge-emerald' : 'lux-badge-gold' }}">
                <i class="fa-solid {{ $step4Done ? 'fa-circle-check' : 'fa-crown' }}"></i>
                {{ $step4Done ? 'Đã Bàn Giao Xe' : 'Đang Triển Khai' }}
            </span>
        </div>

        <div class="lux-stepper">
            <!-- Bước 1: Ký hợp đồng -->
            <div class="lux-step {{ $step1Done ? 'is-done' : '' }}">
                <div class="w-11 h-11 rounded-full mx-auto mb-3 flex items-center justify-center font-bold text-sm {{ $step1Done ? 'gold-gradient-bg shadow-lg' : 'bg-zinc-800 text-zinc-500 border border-white/10' }}">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <h4 class="text-xs font-bold text-white">1. Ký Hợp Đồng</h4>
                <p class="text-[11px] text-zinc-400 mt-1">{{ $step1Done ? 'Đã xác nhận' : 'Chờ xác nhận' }}</p>
            </div>

            <!-- Bước 2: Thanh toán -->
            <div class="lux-step {{ $step2Done ? 'is-done' : '' }}">
                <div class="w-11 h-11 rounded-full mx-auto mb-3 flex items-center justify-center font-bold text-sm {{ $step2Done ? 'gold-gradient-bg shadow-lg' : 'bg-zinc-800 text-zinc-500 border border-white/10' }}">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <h4 class="text-xs font-bold text-white">2. Thanh Toán</h4>
                <p class="text-[11px] text-zinc-400 mt-1">{{ $payLabel }}</p>
            </div>

            <!-- Bước 3: Kiểm tra kỹ thuật PDI -->
            <div class="lux-step {{ $step3Done ? 'is-done' : '' }}">
                <div class="w-11 h-11 rounded-full mx-auto mb-3 flex items-center justify-center font-bold text-sm {{ $step3Done ? 'gold-gradient-bg shadow-lg' : 'bg-zinc-800 text-zinc-500 border border-white/10' }}">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <h4 class="text-xs font-bold text-white">3. Kiểm Tra PDI</h4>
                <p class="text-[11px] text-zinc-400 mt-1">168 Tiêu chuẩn kỹ thuật</p>
            </div>

            <!-- Bước 4: Bàn giao xe -->
            <div class="lux-step {{ $step4Done ? 'is-done ord-step-done-emerald' : '' }}">
                <div class="w-11 h-11 rounded-full mx-auto mb-3 flex items-center justify-center font-bold text-sm {{ $step4Done ? 'bg-emerald-500 text-black shadow-lg' : 'bg-zinc-800 text-zinc-500 border border-white/10' }}">
                    <i class="fa-solid fa-champagne-glasses"></i>
                </div>
                <h4 class="text-xs font-bold text-white">4. Bàn Giao Xe</h4>
                <p class="text-[11px] text-zinc-400 mt-1">{{ $step4Done ? 'Hoàn tất bàn giao' : 'Đang chuẩn bị' }}</p>
            </div>
        </div>
    </div>

    <!-- Lưới thông tin chi tiết đơn hàng -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Thông tin mẫu xe được đặt hàng -->
        <div class="lux-glass glass-card p-6 sm:p-8 rounded-3xl space-y-5 shadow-2xl" data-lux-card>
            <h3 class="text-sm font-bold text-white uppercase tracking-wider border-b border-white/10 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-car text-amber-400"></i> Mẫu Xe Được Đặt Hàng
            </h3>
            <div class="lux-stage-frame rounded-2xl overflow-hidden">
                <img src="{{ $order->vehicle->thumbnail_url }}" alt="{{ $order->vehicle->title }}" class="w-full h-52 object-cover">
            </div>
            <div class="space-y-2 text-xs">
                @if($order->vehicle->variant?->model?->brand)
                    <span class="lux-badge-gold">{{ $order->vehicle->variant->model->brand->name }}</span>
                @endif
                <h4 class="font-editorial text-2xl font-bold text-white">{{ $order->vehicle->title }}</h4>
                <div class="pt-2 space-y-1.5 text-zinc-400">
                    <p class="font-mono lux-tabular"><i class="fa-solid fa-barcode text-amber-400 w-4"></i> Số VIN: <span class="text-white">{{ $order->vehicle->vin }}</span></p>
                    <p><i class="fa-solid fa-palette text-amber-400 w-4"></i> Ngoại thất: <span class="text-zinc-300">{{ $order->vehicle->exterior_color }}</span> • Nội thất: <span class="text-zinc-300">{{ $order->vehicle->interior_color }}</span></p>
                    <p><i class="fa-solid fa-building text-amber-400 w-4"></i> Showroom quản lý: <span class="text-zinc-300">{{ $order->showroom->name }}</span></p>
                    <p><i class="fa-solid fa-user-tie text-amber-400 w-4"></i> Chuyên viên hỗ trợ: <span class="text-zinc-300">{{ $order->consultant->user->full_name ?? 'Lê Thanh Thảo' }}</span></p>
                </div>
            </div>
        </div>

        <!-- Bảng kê tài chính hợp đồng -->
        <div class="lux-glass-gold glass-card-gold p-6 sm:p-8 rounded-3xl space-y-5 flex flex-col justify-between shadow-2xl" data-lux-card>
            <div>
                <div class="border-b border-white/10 pb-3 flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-file-invoice-dollar text-amber-400"></i> Bảng Kê Tài Chính Hợp Đồng
                    </h3>
                    <span class="{{ $order->payment_status === 'FULLY_PAID' ? 'lux-badge-emerald' : ($order->payment_status === 'PARTIAL' ? 'lux-badge-gold' : 'lux-badge-ruby') }}">
                        {{ $payLabel }}
                    </span>
                </div>

                <div class="space-y-3 text-xs mt-5">
                    <div class="ord-ledger-row flex items-center justify-between gap-3">
                        <span class="text-zinc-400">Giá xe niêm yết:</span>
                        <span class="text-white font-bold lux-tabular">{{ number_format($order->vehicle_price, 0, ',', '.') }} VNĐ</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="ord-ledger-row flex items-center justify-between gap-3 text-emerald-400 font-bold">
                            <span>Chiết khấu ưu đãi:</span>
                            <span class="lux-tabular">- {{ number_format($order->discount_amount, 0, ',', '.') }} VNĐ</span>
                        </div>
                    @endif
                    <div class="ord-ledger-row flex items-center justify-between gap-3">
                        <span class="text-zinc-400">Lệ phí trước bạ (10%):</span>
                        <span class="text-white lux-tabular">{{ number_format($order->registration_fee, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="ord-ledger-row flex items-center justify-between gap-3">
                        <span class="text-zinc-400">Bảo hiểm thân vỏ:</span>
                        <span class="text-white lux-tabular">{{ number_format($order->insurance_fee, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="ord-ledger-row flex items-center justify-between gap-3">
                        <span class="text-zinc-400">Dịch vụ đăng kiểm &amp; biển số:</span>
                        <span class="text-white lux-tabular">{{ number_format($order->service_fee, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="pt-2 flex items-center justify-between gap-3 text-sm">
                        <span class="font-bold text-zinc-300">Tổng Giá Trị Hợp Đồng:</span>
                        <span class="font-black text-lg lux-text-foil lux-tabular">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-emerald-400 font-bold">
                        <span>Đã Thanh Toán:</span>
                        <span class="lux-tabular">{{ number_format($order->paid_amount, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-rose-400 font-bold">
                        <span>Còn Lại Cần Nộp:</span>
                        <span class="lux-tabular">{{ number_format($order->remaining_balance, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>
            </div>

            <!-- Thông tin lịch bàn giao xe dự kiến (nếu đã xếp lịch) -->
            @if($order->delivery)
                <div class="ord-delivery-box p-4 rounded-2xl text-xs space-y-1.5">
                    <span class="lux-badge-gold text-[10px] uppercase">
                        <i class="fa-solid fa-champagne-glasses"></i> Lịch Bàn Giao Xe Dự Kiến
                    </span>
                    <p class="text-white font-bold text-sm lux-tabular pt-2">{{ $order->delivery->delivery_date->format('d/m/Y H:i') }}</p>
                    <p class="text-zinc-400"><i class="fa-solid fa-location-dot text-amber-400 mr-1.5"></i>Địa điểm: {{ $order->delivery->delivery_location }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="flex justify-start">
        <a href="{{ route('my-orders') }}" class="lux-btn-crystal px-5 py-2.5 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-amber-400"></i>
            <span>Quay Lại Danh Sách Hợp Đồng</span>
        </a>
    </div>
</div>
@endsection
