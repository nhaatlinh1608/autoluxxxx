@extends('layouts.app')

@section('title', 'Biên Nhận Thanh Toán #' . $payment->payment_code . ' – AutoLux')

@push('styles')
<style>
    .rcpt-cert-shell {
        position: relative;
    }
    .rcpt-cert-frame {
        position: absolute;
        inset: 14px;
        border: 1px solid rgba(212, 175, 55, 0.24);
        border-radius: 20px;
        pointer-events: none;
    }
    html.light .rcpt-cert-frame {
        border-color: rgba(180, 134, 34, 0.34);
    }
    .rcpt-medallion-ok {
        width: 74px;
        height: 74px;
        border-radius: 9999px;
        background: radial-gradient(circle at 35% 30%, rgba(52, 211, 153, 0.28), rgba(16, 185, 129, 0.08));
        border: 1.5px solid rgba(52, 211, 153, 0.55);
        box-shadow: 0 0 0 6px rgba(52, 211, 153, 0.08), 0 12px 30px -8px rgba(16, 185, 129, 0.4);
    }
    .rcpt-medallion-pending {
        width: 74px;
        height: 74px;
        border-radius: 9999px;
        background: radial-gradient(circle at 35% 30%, rgba(243, 217, 139, 0.28), rgba(212, 175, 55, 0.08));
        border: 1.5px solid rgba(243, 217, 139, 0.58);
        box-shadow: 0 0 0 6px rgba(212, 175, 55, 0.1), 0 12px 30px -8px rgba(212, 175, 55, 0.42);
    }
    .rcpt-ledger {
        background: rgba(8, 12, 22, 0.62);
        border: 1px solid rgba(255, 245, 214, 0.13);
    }
    html.light .rcpt-ledger {
        background: rgba(255, 253, 248, 0.92);
        border-color: rgba(180, 134, 34, 0.26);
    }
    .rcpt-row {
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }
    html.light .rcpt-row {
        border-bottom-color: rgba(180, 134, 34, 0.16);
    }
    .rcpt-office-box {
        background: rgba(212, 175, 55, 0.09);
        border: 1px solid rgba(212, 175, 55, 0.28);
    }
    html.light .rcpt-office-box {
        background: #FEF9E7;
        border-color: rgba(180, 134, 34, 0.36);
    }
</style>
@endpush

@section('content')
<!-- Khung hiển thị chứng nhận biên nhận thanh toán -->
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    @php
        // Kiểm tra xem giao dịch có đang ở trạng thái chờ thanh toán tại văn phòng hay không
        $isPending = $payment->status === 'PENDING';
    @endphp
    <div class="rcpt-cert-shell lux-glass-gold glass-card-gold p-6 sm:p-12 rounded-3xl text-center space-y-6 shadow-2xl" data-lux-card>
        <div class="rcpt-cert-frame" aria-hidden="true"></div>

        <div class="relative z-10 space-y-4">
            <div class="{{ $isPending ? 'rcpt-medallion-pending text-amber-400' : 'rcpt-medallion-ok text-emerald-400' }} flex items-center justify-center mx-auto text-3xl">
                <i class="fa-solid {{ $isPending ? 'fa-clock' : 'fa-check' }}"></i>
            </div>

            <div>
                <span class="{{ $isPending ? 'lux-badge-gold' : 'lux-badge-emerald' }} uppercase tracking-widest text-[10px]">
                    <i class="fa-solid {{ $isPending ? 'fa-building' : 'fa-shield-halved' }}"></i>
                    {{ $isPending ? 'Chờ Thanh Toán Tại Văn Phòng' : 'Giao Dịch Đã Xác Thực' }}
                </span>
                <h1 class="font-editorial text-2xl sm:text-4xl font-bold text-white mt-3 leading-tight">
                    @if($isPending)
                        Phiếu Đăng Ký <span class="lux-text-foil">Thanh Toán Tiền Mặt</span>
                    @else
                        Biên Nhận <span class="lux-text-foil">Thanh Toán Điện Tử</span>
                    @endif
                </h1>
                <p class="text-xs text-zinc-300 mt-2 max-w-md mx-auto leading-relaxed">
                    {{ $isPending ? 'Khoản cọc chưa được ghi nhận là đã thanh toán. Vui lòng đến đúng địa điểm bên dưới để hoàn tất thủ tục tại quầy.' : 'Hệ thống AutoLux đã ghi nhận chính thức số tiền thanh toán của quý khách vào sổ kế toán điện tử.' }}
                </p>
            </div>
        </div>

        <div class="lux-divider relative z-10"></div>

        <!-- Thông tin văn phòng tiếp nhận thanh toán tiền mặt (nếu đang chờ thanh toán) -->
        @if($isPending && ($paymentMethod['type'] ?? '') === 'cash' && $cashOffice)
            <div class="relative z-10 rcpt-office-box p-5 rounded-2xl text-left text-xs text-zinc-300 space-y-2">
                <p class="text-amber-400 font-bold text-sm flex items-center gap-2">
                    <i class="fa-solid fa-crown"></i> {{ $cashOffice['city'] }}
                </p>
                @if($cashOffice['name'])<p><i class="fa-solid fa-building w-5 text-amber-400"></i><strong class="text-white">{{ $cashOffice['name'] }}</strong></p>@endif
                @if($cashOffice['address'])<p><i class="fa-solid fa-location-dot w-5 text-amber-400"></i>{{ $cashOffice['address'] }}</p>@endif
                @if($cashOffice['phone'])<p class="lux-tabular"><i class="fa-solid fa-phone w-5 text-amber-400"></i>{{ $cashOffice['phone'] }}</p>@endif
                @if($cashOffice['hours'])<p><i class="fa-solid fa-clock w-5 text-amber-400"></i>{{ $cashOffice['hours'] }}</p>@endif
                @if($cashOffice['instructions'])<p class="pt-2 border-t border-white/10 text-amber-300">{{ $cashOffice['instructions'] }}</p>@endif
            </div>
        @endif

        <!-- Chi tiết thông tin biên nhận giao dịch -->
        <div class="relative z-10 rcpt-ledger p-6 rounded-2xl text-left text-xs space-y-3">
            <div class="rcpt-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Mã giao dịch:</span>
                <span class="font-mono font-bold text-amber-400 lux-tabular">{{ $payment->payment_code }}</span>
            </div>
            <div class="rcpt-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">{{ $isPending ? 'Mã đăng ký:' : 'Mã tham chiếu ngân hàng:' }}</span>
                <span class="font-mono text-zinc-300 lux-tabular text-right break-words">{{ $payment->transaction_reference }}</span>
            </div>
            <div class="rcpt-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Số tiền thanh toán:</span>
                <span class="font-black text-base lux-text-foil lux-tabular">{{ number_format($payment->amount, 0, ',', '.') }} VNĐ</span>
            </div>
            <div class="rcpt-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">Phương thức:</span>
                <span class="lux-badge-platinum">{{ $payment->payment_method }}</span>
            </div>
            <div class="rcpt-row flex items-center justify-between gap-4 pb-2">
                <span class="text-zinc-400">{{ $isPending ? 'Thời gian đăng ký:' : 'Thời gian giao dịch:' }}</span>
                <span class="text-zinc-300 lux-tabular">{{ ($payment->paid_at ?? $payment->created_at)->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="flex items-center justify-between gap-4 pt-2">
                <span class="text-zinc-400">Khách hàng:</span>
                <span class="font-bold text-white">{{ $payment->customer->user->full_name }}</span>
            </div>
        </div>

        <!-- Các nút điều hướng sau thanh toán -->
        <div class="relative z-10 flex flex-col sm:flex-row gap-3 pt-2">
            @if($payment->order_id)
                <a href="{{ route('orders.show', $payment->order_id) }}" class="lux-btn-gold gold-gradient-bg flex-grow py-3.5 px-5 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-file-contract"></i>
                    <span>Xem Đơn Mua Xe</span>
                </a>
            @elseif($payment->reservation_id)
                <a href="{{ route('reservations.show', $payment->reservation_id) }}" class="lux-btn-gold gold-gradient-bg flex-grow py-3.5 px-5 rounded-xl text-xs font-bold text-center flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-bookmark"></i>
                    <span>Xem Giấy Đặt Cọc</span>
                </a>
            @endif
            <a href="{{ route('home') }}" class="lux-btn-crystal py-3.5 px-6 rounded-xl text-xs font-semibold flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left text-amber-400"></i>
                <span>Về Trang Chủ</span>
            </a>
        </div>
    </div>
</div>
@endsection
