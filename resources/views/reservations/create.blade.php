{{--
    View: reservations/create.blade.php
    Mục đích: Trang tạo phiếu đặt cọc giữ chỗ xe trực tuyến (khóa số khung VIN trong số ngày quy định).
    Controller: ReservationController::create() truyền vào $vehicle, $depositAmount, $reservationHoldDays, $paymentNotice, $paymentMethods.
    Submit tới: route('reservations.store') (POST) kèm @csrf -> chuyển hướng sang cổng thanh toán.
--}}
@extends('layouts.app')

@section('title', 'Đặt Cọc Giữ Xe Trực Tuyến – AutoLux')

@push('styles')
<style>
    .res-inner-panel {
        background: rgba(8, 12, 22, 0.56);
        border: 1px solid rgba(255, 245, 214, 0.12);
    }
    html.light .res-inner-panel {
        background: rgba(255, 253, 248, 0.9);
        border-color: rgba(180, 134, 34, 0.24);
    }
    .res-pay-card {
        position: relative;
        background: rgba(10, 15, 26, 0.72);
        border: 1px solid rgba(255, 245, 214, 0.14);
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.22s ease, background 0.25s ease;
    }
    .res-pay-card:hover {
        border-color: rgba(243, 217, 139, 0.48);
        transform: translateY(-2px);
    }
    .res-pay-card.is-selected,
    .res-pay-card:has(input:checked) {
        background: linear-gradient(155deg, rgba(243, 217, 139, 0.16) 0%, rgba(16, 22, 36, 0.88) 100%);
        border-color: #D4AF37;
        box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.22), 0 14px 30px -14px rgba(212, 175, 55, 0.45);
    }
    html.light .res-pay-card {
        background: rgba(255, 255, 255, 0.92);
        border-color: rgba(148, 163, 184, 0.35);
    }
    html.light .res-pay-card.is-selected,
    html.light .res-pay-card:has(input:checked) {
        background: linear-gradient(155deg, #FFFDF7 0%, #FBF0D3 100%);
        border-color: #B48216;
        box-shadow: 0 0 0 2px rgba(180, 130, 22, 0.2), 0 14px 28px -14px rgba(180, 130, 22, 0.28);
    }
    .res-notice-box {
        background: rgba(212, 175, 55, 0.09);
        border: 1px solid rgba(212, 175, 55, 0.28);
        color: #FDE68A;
    }
    html.light .res-notice-box {
        background: #FEF9E7;
        border-color: rgba(180, 134, 34, 0.36);
        color: #78530A !important;
    }
    .res-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .res-error-msg {
        color: #BE123C !important;
    }
</style>
@endpush

@section('content')
@php
    // Xác định kênh thanh toán mặc định (ưu tiên dữ liệu vừa chọn nếu form trả về lỗi validation)
    $selectedPayCode = old('payment_method', $paymentMethods[0]['code'] ?? '');
@endphp

<!-- Tiêu đề trang đặt cọc giữ xe trực tuyến -->
<div class="lux-page-banner bg-zinc-950 py-6 sm:py-10 border-b border-white/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="lux-eyebrow">Đặc Quyền Giữ Xe Độc Bản</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-2 leading-tight">
            Đặt Cọc Giữ Xe <span class="lux-text-foil">Trực Tuyến</span>
        </h1>
        <p class="text-xs text-zinc-400 mt-2 max-w-xl mx-auto leading-relaxed">
            Bảo lưu độc quyền số khung (VIN) xe xuất xưởng trong vòng {{ $reservationHoldDays }} ngày làm việc để chuẩn bị hợp đồng mua bán chính thức.
        </p>

        <!-- Tiến trình đặt cọc giữ xe -->
        <div class="lux-stepper mt-6 max-w-3xl mx-auto">
            <div class="lux-step is-done">
                <div class="w-8 h-8 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 flex items-center justify-center mx-auto mb-2 text-xs">
                    <i class="fa-solid fa-check"></i>
                </div>
                <p class="text-xs font-bold text-white">1. Chọn Mẫu Xe</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Khóa mã VIN chính hãng</p>
            </div>
            <div class="lux-step is-active">
                <div class="w-8 h-8 rounded-full gold-gradient-bg flex items-center justify-center mx-auto mb-2 text-xs font-bold">
                    2
                </div>
                <p class="text-xs font-bold text-white">2. Tạo Phiếu Cọc</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Chọn kênh thanh toán</p>
            </div>
            <div class="lux-step">
                <div class="w-8 h-8 rounded-full bg-zinc-800 border border-white/10 text-zinc-400 flex items-center justify-center mx-auto mb-2 text-xs font-bold">
                    3
                </div>
                <p class="text-xs font-bold text-white">3. Thanh Toán Cọc</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Nhận giấy xác nhận VIP</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-8">
        <!-- Cột trái: Thẻ thông tin xe và mức tiền cọc (5 cột) -->
        <div class="md:col-span-5">
            <div class="lux-glass-gold glass-card-gold rounded-2xl sm:rounded-3xl overflow-hidden p-5 sm:p-6 space-y-5 md:sticky md:top-28 shadow-2xl" data-lux-card>
                <div class="lux-stage-frame rounded-2xl overflow-hidden">
                    <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->title }}" class="w-full h-48 object-cover">
                </div>

                <div>
                    <span class="lux-badge-gold">
                        <i class="fa-solid fa-crown text-[10px]"></i>
                        {{ $vehicle->variant->model->brand->name }}
                    </span>
                    <h2 class="font-editorial text-xl font-bold text-white mt-2 leading-snug">{{ $vehicle->title }}</h2>
                    <div class="mt-2 space-y-1 text-xs text-zinc-400">
                        <p class="font-mono lux-tabular"><i class="fa-solid fa-barcode text-amber-400 mr-1.5"></i>VIN: {{ $vehicle->vin }}</p>
                        <p><i class="fa-solid fa-location-dot text-amber-400 mr-1.5"></i>Showroom: {{ $vehicle->showroom->name }}</p>
                    </div>
                </div>

                <div class="lux-divider"></div>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-zinc-400">Giá xe niêm yết:</span>
                        <span class="font-bold text-white lux-tabular">{{ number_format($vehicle->selling_price, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-white/10">
                        <span class="text-zinc-300 font-semibold">Tiền cọc giữ xe:</span>
                        <span class="font-black text-lg lux-text-foil lux-tabular">{{ number_format($depositAmount, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phải: Biểu mẫu đặt cọc và lựa chọn phương thức thanh toán (7 cột) --}}
        <div class="md:col-span-7">
            <div class="lux-glass glass-card p-5 sm:p-8 rounded-2xl sm:rounded-3xl space-y-6 shadow-2xl" data-lux-card>
                {{-- Biểu mẫu gửi mã xe (vehicle_id), kênh thanh toán (payment_method) và ghi chú lên ReservationController::store() --}}
                <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                    {{-- 1. Hiển thị thông tin tài khoản khách hàng đang đăng nhập từ auth()->user() --}}
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-user text-amber-400"></i> 1. Thông Tin Khách Hàng
                        </h3>
                        <div class="res-inner-panel p-4 rounded-2xl text-xs space-y-1.5">
                            <p class="text-white font-bold text-sm">{{ auth()->user()->full_name }}</p>
                            <p class="text-zinc-400">
                                <i class="fa-solid fa-envelope text-amber-400 mr-1.5"></i>{{ auth()->user()->email }}
                                <span class="px-1.5">•</span>
                                <i class="fa-solid fa-phone text-amber-400 mr-1.5"></i>{{ auth()->user()->phone ?? 'Chưa cập nhật' }}
                            </p>
                            <p class="text-zinc-400">
                                <i class="fa-solid fa-location-dot text-amber-400 mr-1.5"></i>Địa chỉ: {{ auth()->user()->address ?? 'TP. Hồ Chí Minh' }}
                            </p>
                        </div>
                    </div>

                    {{-- 2. Danh sách kênh thanh toán động lấy từ SystemSetting::paymentMethods(true), bố cục bằng .lux-pay-grid --}}
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-credit-card text-amber-400"></i> 2. Phương Thức Thanh Toán Cọc
                        </h3>
                        <div class="lux-pay-grid">
                            @foreach($paymentMethods as $method)
                                @php
                                    $icon = match($method['type']) {
                                        'wallet' => 'fa-wallet text-pink-400',
                                        'bank_transfer' => 'fa-building-columns text-emerald-400',
                                        'cash' => 'fa-money-bill-wave text-amber-400',
                                        default => 'fa-qrcode text-sky-400',
                                    };
                                    $isChecked = $selectedPayCode === $method['code'];
                                @endphp
                                <label class="res-pay-card p-4 rounded-2xl flex flex-col items-center text-center cursor-pointer {{ $isChecked ? 'is-selected' : '' }}">
                                    <input type="radio" name="payment_method" value="{{ $method['code'] }}" @checked($isChecked) class="accent-amber-500 mb-2">
                                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center mb-2">
                                        <i class="fa-solid {{ $icon }} text-lg"></i>
                                    </div>
                                    <span class="text-xs font-bold text-white">{{ $method['name'] }}</span>
                                    <span class="text-[10px] text-zinc-400 mt-1 leading-relaxed">{{ $method['description'] }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')
                            <p class="res-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <!-- 3. Ghi chú bổ sung -->
                    <div>
                        <label for="reservationNotes" class="block text-xs font-semibold text-zinc-300 mb-1.5">Ghi chú bổ sung</label>
                        <textarea id="reservationNotes" name="notes" rows="3" placeholder="Ví dụ: Nhận xe trong tuần tới, yêu cầu bọc film cách nhiệt, phủ ceramic..."
                            class="lux-textarea">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="res-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <!-- Cam kết giữ xe -->
                    <div class="res-notice-box p-4 rounded-2xl text-[11px] space-y-1.5 leading-relaxed">
                        <p class="flex items-start gap-2"><i class="fa-solid fa-shield-halved text-amber-400 mt-0.5 flex-shrink-0"></i><span>{{ $paymentNotice }}</span></p>
                        <p class="flex items-start gap-2"><i class="fa-solid fa-clock text-amber-400 mt-0.5 flex-shrink-0"></i><span>Xe sẽ được khóa trạng thái giữ chỗ độc quyền trong {{ $reservationHoldDays }} ngày làm việc.</span></p>
                    </div>

                    <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-4 rounded-2xl text-sm font-bold shadow-xl flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span>Tiến Hành Thanh Toán Đặt Cọc (<span class="lux-tabular">{{ number_format($depositAmount, 0, ',', '.') }} VNĐ</span>)</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Cập nhật trạng thái viền sáng (.is-selected) cho thẻ kênh thanh toán đặt cọc khi người dùng đổi lựa chọn
document.querySelectorAll('.res-pay-card input[name="payment_method"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.querySelectorAll('.res-pay-card').forEach(function (card) {
            card.classList.remove('is-selected');
        });
        const card = radio.closest('.res-pay-card');
        if (card) card.classList.add('is-selected');
    });
});
</script>
@endpush
