@extends('layouts.app')

@section('title', 'Thông Tin Đặt Cọc #' . $reservation->reservation_code . ' – AutoLux')

@push('styles')
<style>
    .res-cert-shell {
        position: relative;
    }
    .res-cert-frame {
        position: absolute;
        inset: 14px;
        border: 1px solid rgba(212, 175, 55, 0.24);
        border-radius: 20px;
        pointer-events: none;
    }
    html.light .res-cert-frame {
        border-color: rgba(180, 134, 34, 0.34);
    }
    .res-cert-box {
        background: rgba(8, 12, 22, 0.58);
        border: 1px solid rgba(255, 245, 214, 0.12);
    }
    html.light .res-cert-box {
        background: rgba(255, 253, 248, 0.9);
        border-color: rgba(180, 134, 34, 0.24);
    }
    .res-cert-row {
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }
    html.light .res-cert-row {
        border-bottom-color: rgba(180, 134, 34, 0.16);
    }
    .res-thumb {
        width: 100%;
        height: 144px;
    }
    @media (min-width: 640px) {
        .res-thumb {
            width: 112px;
            height: 80px;
        }
    }
</style>
@endpush

@section('content')
@php
    $resStatusMap = [
        'PAID'               => ['label' => 'ĐÃ ĐẶT CỌC THÀNH CÔNG', 'class' => 'lux-badge-emerald'],
        'CONVERTED_TO_ORDER' => ['label' => 'ĐÃ CHUYỂN HỢP ĐỒNG MUA XE', 'class' => 'lux-badge-sapphire'],
        'CANCELLED'          => ['label' => 'ĐÃ HỦY', 'class' => 'lux-badge-ruby'],
        'EXPIRED'            => ['label' => 'HẾT HẠN BẢO LƯU', 'class' => 'lux-badge-ruby'],
        'PENDING_PAYMENT'    => ['label' => 'CHỜ THANH TOÁN CỌC', 'class' => 'lux-badge-gold'],
    ];
    $st = $resStatusMap[$reservation->status] ?? ['label' => $reservation->status, 'class' => 'lux-badge-gold'];
    $payStatusBadge = $reservation->payment_status === 'PAID' ? 'lux-badge-emerald' : 'lux-badge-gold';
    $payStatusLabel = $reservation->payment_status === 'PAID' ? 'Đã Thanh Toán' : ($reservation->payment_status === 'UNPAID' ? 'Chưa Thanh Toán' : $reservation->payment_status);
@endphp

<!-- Khung chứng nhận biên nhận đặt cọc giữ xe -->
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
    <div class="res-cert-shell lux-glass-gold glass-card-gold p-6 sm:p-12 rounded-3xl shadow-2xl space-y-6" data-lux-card>
        <div class="res-cert-frame" aria-hidden="true"></div>

        <!-- Phần đầu biên nhận: Mã đặt cọc và trạng thái -->
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="lux-eyebrow">Chứng Nhận Đặt Cọc Giữ Xe</span>
                <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-2 lux-tabular">
                    <span class="lux-text-foil">{{ $reservation->reservation_code }}</span>
                </h1>
                <p class="text-xs text-zinc-400 mt-1 lux-tabular">
                    <i class="fa-regular fa-clock text-amber-400 mr-1"></i>
                    Ngày tạo: {{ $reservation->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <div>
                <span class="{{ $st['class'] }} px-3.5 py-1.5 text-[11px] uppercase tracking-wider">
                    <i class="fa-solid fa-shield-halved"></i>
                    {{ $st['label'] }}
                </span>
            </div>
        </div>

        <div class="lux-divider relative z-10"></div>

        <!-- Thông tin mẫu xe đã đặt cọc -->
        <div class="relative z-10 res-cert-box flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl">
            <img src="{{ $reservation->vehicle->thumbnail_url }}" alt="{{ $reservation->vehicle->title }}" class="res-thumb object-cover rounded-xl flex-shrink-0 border border-amber-500/30">
            <div class="min-w-0">
                @if($reservation->vehicle->variant?->model?->brand)
                    <span class="lux-badge-gold text-[10px] uppercase">{{ $reservation->vehicle->variant->model->brand->name }}</span>
                @endif
                <h3 class="font-editorial text-lg font-bold text-white mt-1">{{ $reservation->vehicle->title }}</h3>
                <p class="text-xs text-zinc-400 font-mono lux-tabular">VIN: {{ $reservation->vehicle->vin }}</p>
                <p class="text-xs text-amber-400 font-bold mt-1 lux-tabular">
                    Giá niêm yết: {{ number_format($reservation->vehicle->selling_price, 0, ',', '.') }} VNĐ
                </p>
            </div>
        </div>

        <!-- Chi tiết tài chính và thời hạn bảo lưu -->
        <div class="relative z-10 res-cert-box p-5 sm:p-6 rounded-2xl space-y-3 text-xs">
            <div class="res-cert-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Số tiền đặt cọc:</span>
                <span class="font-black text-base lux-text-foil lux-tabular">{{ number_format($reservation->deposit_amount, 0, ',', '.') }} VNĐ</span>
            </div>
            <div class="res-cert-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Phương thức thanh toán:</span>
                <span class="lux-badge-platinum">{{ $reservation->payment_method }}</span>
            </div>
            <div class="res-cert-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Trạng thái thanh toán:</span>
                <span class="{{ $payStatusBadge }}">{{ $payStatusLabel }}</span>
            </div>
            <div class="res-cert-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Thời hạn bảo lưu:</span>
                <span class="font-bold text-white lux-tabular">{{ $reservation->expires_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex items-center justify-between gap-4 pt-2">
                <span class="text-zinc-400">Chuyên viên phụ trách:</span>
                <span class="font-bold text-white">{{ $reservation->consultant->user->full_name ?? 'Lê Thanh Thảo' }}</span>
            </div>
        </div>

        <!-- Các nút thao tác tiếp theo -->
        <div class="relative z-10 flex flex-col sm:flex-row gap-3 pt-2">
            @if($reservation->payment_status !== 'PAID' && $reservation->status === 'PENDING_PAYMENT')
                <a href="{{ route('payments.checkout', ['type' => 'reservation', 'id' => $reservation->id]) }}" class="lux-btn-gold gold-gradient-bg flex-grow py-3.5 px-5 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Thanh Toán Tiền Cọc Ngay</span>
                </a>
                <a href="{{ route('orders.create', ['reservation_id' => $reservation->id]) }}" class="lux-btn-crystal py-3.5 px-5 rounded-xl text-xs font-semibold text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-contract text-amber-400"></i>
                    <span>Lập Hợp Đồng</span>
                </a>
            @else
                <a href="{{ route('orders.create', ['reservation_id' => $reservation->id]) }}" class="lux-btn-gold gold-gradient-bg flex-grow py-3.5 px-5 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-file-contract"></i>
                    <span>Chuyển Sang Ký Hợp Đồng Mua Xe</span>
                </a>
            @endif
            <a href="{{ route('my-reservations') }}" class="lux-btn-crystal py-3.5 px-6 rounded-xl text-xs font-semibold text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left text-amber-400"></i>
                <span>Quay Lại</span>
            </a>
        </div>
    </div>
</div>
@endsection
