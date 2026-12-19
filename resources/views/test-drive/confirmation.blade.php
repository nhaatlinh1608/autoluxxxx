@extends('layouts.app')

@section('title', 'Xác Nhận Lịch Lái Thử – AutoLux')

@push('styles')
<style>
    .cert-shell {
        position: relative;
    }
    .cert-inner-frame {
        position: absolute;
        inset: 14px;
        border: 1px solid rgba(212, 175, 55, 0.24);
        border-radius: 20px;
        pointer-events: none;
    }
    html.light .cert-inner-frame {
        border-color: rgba(180, 140, 50, 0.34);
    }
    .cert-medallion {
        width: 72px;
        height: 72px;
        border-radius: 9999px;
        background: radial-gradient(circle at 35% 30%, rgba(52, 211, 153, 0.28), rgba(16, 185, 129, 0.08));
        border: 1.5px solid rgba(52, 211, 153, 0.55);
        box-shadow: 0 0 0 6px rgba(52, 211, 153, 0.08), 0 12px 30px -8px rgba(16, 185, 129, 0.4);
    }
    .cert-ledger {
        background: rgba(8, 12, 22, 0.62);
        border: 1px solid rgba(255, 244, 204, 0.14);
    }
    html.light .cert-ledger {
        background: rgba(255, 253, 247, 0.88);
        border-color: rgba(180, 140, 50, 0.28);
    }
    .cert-row {
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }
    html.light .cert-row {
        border-bottom-color: rgba(180, 140, 50, 0.16);
    }
</style>
@endpush

@section('content')
@php
    $statusMap = [
        'CONFIRMED' => ['label' => 'Đã Xác Nhận', 'class' => 'lux-badge-emerald'],
        'COMPLETED' => ['label' => 'Đã Hoàn Tất', 'class' => 'lux-badge-sapphire'],
        'CANCELLED' => ['label' => 'Đã Hủy', 'class' => 'lux-badge-ruby'],
        'PENDING'   => ['label' => 'Chờ Xác Nhận', 'class' => 'lux-badge-gold'],
    ];
    $statusInfo = $statusMap[$booking->status] ?? ['label' => $booking->status, 'class' => 'lux-badge-gold'];
@endphp

<!-- Khung thư mời xác nhận đặt lịch lái thử thành công -->
<div class="py-12 sm:py-16">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <div class="cert-shell lux-glass-gold glass-card-gold p-8 sm:p-12 rounded-3xl text-center space-y-6 shadow-2xl" data-lux-card>
            <div class="cert-inner-frame" aria-hidden="true"></div>

            <!-- Biểu tượng và thông báo xác nhận -->
            <div class="relative z-10 space-y-4">
                <div class="cert-medallion text-emerald-400 flex items-center justify-center mx-auto text-3xl">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>
                    <span class="lux-badge-gold inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest lux-tabular">
                        <i class="fa-solid fa-crown"></i> Mã Xác Nhận: {{ $booking->booking_code }}
                    </span>
                    <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-3 leading-tight">
                        Đặt Lịch Lái Thử <span class="lux-text-foil">Thành Công</span>
                    </h1>
                    <p class="text-xs text-zinc-300 mt-2 max-w-md mx-auto leading-relaxed">
                        Hệ thống AutoLux đã tiếp nhận lịch hẹn riêng tư của quý khách. Chuyên viên chăm sóc VIP sẽ liên hệ trong ít phút để chuẩn bị xe hoàn hảo nhất.
                    </p>
                </div>
            </div>

            <div class="lux-divider relative z-10"></div>

            <!-- Khung tóm tắt mẫu xe -->
            @if($booking->vehicle)
                <div class="relative z-10 cert-ledger p-4 rounded-2xl flex items-center gap-4 text-left">
                    <img src="{{ $booking->vehicle->thumbnail_url }}" alt="{{ $booking->vehicle->title }}" class="w-24 h-16 object-cover rounded-xl flex-shrink-0 border border-amber-500/30">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">
                            {{ $booking->vehicle->variant->model->brand->name ?? 'AutoLux Collection' }}
                        </span>
                        <h3 class="text-sm font-bold text-white truncate mt-0.5">{{ $booking->vehicle->title }}</h3>
                        <p class="text-xs font-bold lux-text-foil lux-tabular mt-0.5">
                            {{ number_format($booking->vehicle->selling_price, 0, ',', '.') }} VNĐ
                        </p>
                    </div>
                </div>
            @endif

            <!-- Thẻ tóm tắt thông tin lịch hẹn lái thử -->
            <div class="relative z-10 cert-ledger p-6 rounded-2xl text-left text-xs space-y-3">
                <div class="cert-row flex items-center justify-between gap-4 pb-2">
                    <span class="text-zinc-400">Mẫu xe đăng ký:</span>
                    <span class="font-bold text-white text-right">{{ $booking->vehicle->title }}</span>
                </div>
                <div class="cert-row flex items-center justify-between gap-4 pb-2">
                    <span class="text-zinc-400">Thời gian lái thử:</span>
                    <span class="font-bold text-amber-400 lux-tabular text-right">{{ $booking->preferred_date->format('d/m/Y') }} ({{ $booking->time_slot }})</span>
                </div>
                <div class="cert-row flex items-center justify-between gap-4 pb-2">
                    <span class="text-zinc-400">Showroom tiếp đón:</span>
                    <span class="font-bold text-white text-right">{{ $booking->showroom->name }}</span>
                </div>
                <div class="cert-row flex items-start justify-between gap-4 pb-2">
                    <span class="text-zinc-400 flex-shrink-0">Địa chỉ showroom:</span>
                    <span class="text-zinc-300 text-right">{{ $booking->showroom->address }}</span>
                </div>
                <div class="cert-row flex items-center justify-between gap-4 pb-2">
                    <span class="text-zinc-400">Khách hàng:</span>
                    <span class="font-bold text-white text-right">{{ $booking->customer_name }} ({{ $booking->phone }})</span>
                </div>
                @if($booking->assignedEmployee?->user)
                    <div class="cert-row flex items-center justify-between gap-4 pb-2">
                        <span class="text-zinc-400">Chuyên viên đón tiếp:</span>
                        <span class="font-semibold text-white text-right">{{ $booking->assignedEmployee->user->full_name }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between gap-4 pt-2">
                    <span class="text-zinc-400">Trạng thái:</span>
                    <span class="{{ $statusInfo['class'] }} inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        {{ $statusInfo['label'] }}
                    </span>
                </div>
            </div>

            <!-- Các nút điều hướng sau khi đặt lịch -->
            <div class="relative z-10 flex flex-col sm:flex-row gap-3 pt-2">
                @auth
                    <a href="{{ route('my-test-drives') }}" class="lux-btn-crystal flex-grow py-3.5 px-5 rounded-xl text-xs font-semibold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calendar-days text-amber-400"></i>
                        <span>Lịch Hẹn Của Tôi</span>
                    </a>
                @else
                    <a href="{{ route('home') }}" class="lux-btn-crystal flex-grow py-3.5 px-5 rounded-xl text-xs font-semibold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-arrow-left text-amber-400"></i>
                        <span>Về Trang Chủ</span>
                    </a>
                @endauth
                <a href="{{ route('vehicles.index') }}" class="lux-btn-gold gold-gradient-bg flex-grow py-3.5 px-5 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-car-side"></i>
                    <span>Khám Phá Các Xe Khác</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
