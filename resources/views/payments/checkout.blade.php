{{--
    View: payments/checkout.blade.php
    Mục đích: Cổng thanh toán trực tuyến chung cho cả giao dịch Đặt cọc (reservation) và Hợp đồng mua xe (order).
    Controller: PaymentController::checkout() truyền vào $type, $id, $amount, $title, $paymentMethods, $selectedMethod.
    Submit tới: route('payments.process') (POST) kèm @csrf -> lưu Payment & chuyển sang trang biên nhận.
--}}
@extends('layouts.app')

@section('title', 'Cổng Thanh Toán Trực Tuyến – AutoLux')

@push('styles')
<style>
    .pay-amount-plinth {
        background:
            radial-gradient(ellipse 75% 80% at 50% 0%, rgba(243, 217, 139, 0.14), transparent 70%),
            rgba(7, 11, 20, 0.78);
        border: 1px solid rgba(243, 217, 139, 0.34);
        box-shadow: inset 0 1px 0 rgba(255, 249, 227, 0.24);
    }
    html.light .pay-amount-plinth {
        background:
            radial-gradient(ellipse 75% 80% at 50% 0%, rgba(232, 197, 104, 0.22), transparent 70%),
            #FFFDF7;
        border-color: rgba(180, 134, 34, 0.38);
    }
    .payment-option {
        background: rgba(10, 15, 26, 0.72);
        border: 1px solid rgba(255, 245, 214, 0.14);
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.22s ease, background 0.25s ease;
    }
    .payment-option:hover {
        border-color: rgba(243, 217, 139, 0.5);
        transform: translateY(-2px);
    }
    .payment-option.is-selected,
    .payment-option:has(input:checked) {
        background: linear-gradient(155deg, rgba(243, 217, 139, 0.16) 0%, rgba(16, 22, 36, 0.90) 100%);
        border-color: #D4AF37 !important;
        box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.24), 0 14px 30px -14px rgba(212, 175, 55, 0.45);
    }
    html.light .payment-option {
        background: rgba(255, 255, 255, 0.92);
        border-color: rgba(148, 163, 184, 0.36);
    }
    html.light .payment-option.is-selected,
    html.light .payment-option:has(input:checked) {
        background: linear-gradient(155deg, #FFFDF7 0%, #FBF0D3 100%);
        border-color: #B48216 !important;
        box-shadow: 0 0 0 2px rgba(180, 130, 22, 0.22), 0 12px 26px -14px rgba(180, 130, 22, 0.28);
    }
    .pay-detail-panel {
        background: rgba(8, 12, 22, 0.68);
        border: 1px solid rgba(243, 217, 139, 0.2);
    }
    html.light .pay-detail-panel {
        background: rgba(255, 253, 248, 0.92);
        border-color: rgba(180, 134, 34, 0.26);
    }
    .pay-qr-bezel {
        position: relative;
        display: inline-flex;
        padding: 14px;
        border-radius: 22px;
        background: linear-gradient(135deg, rgba(255, 248, 220, 0.32) 0%, rgba(212, 175, 55, 0.16) 50%, rgba(166, 123, 30, 0.28) 100%);
        border: 1.5px solid rgba(243, 217, 139, 0.62);
        box-shadow: 0 0 0 5px rgba(212, 175, 55, 0.08), 0 20px 44px -16px rgba(212, 175, 55, 0.42);
    }
    .pay-qr-corner {
        position: absolute;
        width: 14px;
        height: 14px;
        border-color: #FFF4CC;
        pointer-events: none;
    }
    html.light .pay-qr-corner {
        border-color: #A67B1E;
    }
    .pay-qr-corner--tl { top: 6px; left: 6px; border-top: 2px solid; border-left: 2px solid; border-top-left-radius: 6px; }
    .pay-qr-corner--tr { top: 6px; right: 6px; border-top: 2px solid; border-right: 2px solid; border-top-right-radius: 6px; }
    .pay-qr-corner--bl { bottom: 6px; left: 6px; border-bottom: 2px solid; border-left: 2px solid; border-bottom-left-radius: 6px; }
    .pay-qr-corner--br { bottom: 6px; right: 6px; border-bottom: 2px solid; border-right: 2px solid; border-bottom-right-radius: 6px; }
    .pay-office-card {
        background: rgba(6, 10, 18, 0.72);
        border: 1px solid rgba(255, 245, 214, 0.12);
        transition: border-color 0.24s ease, box-shadow 0.24s ease;
    }
    .pay-office-card:hover,
    .pay-office-card:has(input:checked) {
        border-color: #D4AF37;
        box-shadow: 0 0 0 1px rgba(212, 175, 55, 0.25);
    }
    html.light .pay-office-card {
        background: #FFFFFF;
        border-color: rgba(180, 134, 34, 0.24);
    }
    .pay-info-row {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 245, 214, 0.1);
    }
    html.light .pay-info-row {
        background: #FFFFFF;
        border-color: rgba(180, 134, 34, 0.2);
    }
    .pay-copy-btn {
        background: rgba(212, 175, 55, 0.16);
        border: 1px solid rgba(243, 217, 139, 0.36);
        color: #F6E09D;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }
    .pay-copy-btn:hover {
        background: rgba(212, 175, 55, 0.28);
    }
    html.light .pay-copy-btn {
        background: #FEF9E7;
        border-color: rgba(180, 134, 34, 0.38);
        color: #8A5F0B;
    }
    .pay-warning-box {
        background: rgba(212, 175, 55, 0.09);
        border: 1px solid rgba(212, 175, 55, 0.28);
        color: #FDE68A;
    }
    html.light .pay-warning-box {
        background: #FEF9E7;
        border-color: rgba(180, 134, 34, 0.36);
        color: #78530A !important;
    }
    .pay-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .pay-error-msg {
        color: #BE123C !important;
    }
</style>
@endpush

@section('content')
@php
    // Xác định mã phương thức thanh toán đang được chọn mặc định
    $activeCode = old('payment_method', $selectedMethod);
    if (!$activeCode || !collect($paymentMethods)->contains('code', $activeCode)) {
        $activeCode = $paymentMethods[0]['code'] ?? '';
    }
@endphp

<!-- Tiêu đề cổng thanh toán bảo mật -->
<div class="lux-page-banner bg-zinc-950 py-6 sm:py-10 border-b border-white/10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <span class="lux-eyebrow">Cổng Thanh Toán Bảo Mật AutoLux</span>
        <h1 class="font-editorial text-2xl sm:text-4xl font-bold text-white mt-2 leading-tight">
            {{ $title }}
        </h1>
        <p class="text-xs text-zinc-400 mt-2">
            Vui lòng kiểm tra đúng thông tin thụ hưởng và nội dung chuyển khoản trước khi xác nhận giao dịch.
        </p>

        <!-- Tiến trình thanh toán -->
        <div class="lux-stepper mt-6">
            <div class="lux-step is-done">
                <div class="w-8 h-8 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 flex items-center justify-center mx-auto mb-1.5 text-xs">
                    <i class="fa-solid fa-check"></i>
                </div>
                <p class="text-xs font-bold text-white">1. Khởi Tạo Hồ Sơ</p>
            </div>
            <div class="lux-step is-active">
                <div class="w-8 h-8 rounded-full gold-gradient-bg flex items-center justify-center mx-auto mb-1.5 text-xs font-bold">
                    2
                </div>
                <p class="text-xs font-bold text-white">2. Thanh Toán Bảo Mật</p>
            </div>
            <div class="lux-step">
                <div class="w-8 h-8 rounded-full bg-zinc-800 border border-white/10 text-zinc-400 flex items-center justify-center mx-auto mb-1.5 text-xs font-bold">
                    3
                </div>
                <p class="text-xs font-bold text-white">3. Biên Nhận Điện Tử</p>
            </div>
        </div>
    </div>
</div>

<!-- Khung cổng thanh toán trực tuyến -->
<div class="max-w-3xl mx-auto px-3 sm:px-6 py-6 sm:py-12">
    <div class="lux-glass-gold glass-card-gold p-5 sm:p-10 rounded-2xl sm:rounded-3xl shadow-2xl space-y-6 sm:space-y-8" data-lux-card>
        <!-- Hiển thị số tiền cần thanh toán -->
        <div class="pay-amount-plinth p-5 sm:p-8 rounded-2xl text-center space-y-1.5">
            <span class="lux-badge-gold text-[10px] uppercase tracking-widest">
                <i class="fa-solid fa-shield-halved"></i> Số Tiền Cần Thanh Toán
            </span>
            <p class="text-3xl sm:text-4xl font-black font-heading lux-text-foil lux-tabular pt-2 break-words">
                {{ number_format($amount, 0, ',', '.') }} VNĐ
            </p>
        </div>

        {{-- Biểu mẫu chọn kênh thanh toán và gửi xác nhận giao dịch lên PaymentController::process() --}}
        <form action="{{ route('payments.process') }}" method="POST" id="paymentForm" class="space-y-6">
            @csrf
            {{-- Hai trường ẩn xác định đối tượng cần thanh toán: type = 'order'|'reservation' và khóa chính id --}}
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="id" value="{{ $id }}">

            <div>
                <label class="block text-xs font-bold text-zinc-300 uppercase tracking-wider mb-3">
                    <i class="fa-solid fa-credit-card text-amber-400 mr-1.5"></i> Lựa Chọn Kênh Thanh Toán
                </label>
                {{-- Lưới chọn phương thức thanh toán co giãn tự động (.lux-pay-grid) cho 1 đến nhiều kênh thanh toán --}}
                <div class="lux-pay-grid">
                    @foreach($paymentMethods as $method)
                        @php
                            $icon = match($method['type']) {
                                'wallet' => 'fa-wallet text-pink-400',
                                'bank_transfer' => 'fa-building-columns text-emerald-400',
                                'cash' => 'fa-money-bill-wave text-amber-400',
                                default => 'fa-qrcode text-sky-400',
                            };
                            $isMethodActive = $activeCode === $method['code'];
                        @endphp
                        <label class="payment-option p-4 rounded-2xl flex flex-col items-center cursor-pointer text-center {{ $isMethodActive ? 'is-selected border-amber-500' : '' }}">
                            <input type="radio" name="payment_method" value="{{ $method['code'] }}" @checked($isMethodActive) class="accent-amber-500 mb-2">
                            <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center mb-2">
                                <i class="fa-solid {{ $icon }} text-xl"></i>
                            </div>
                            <span class="text-xs font-bold text-white">{{ $method['name'] }}</span>
                            <span class="text-[10px] text-zinc-400 mt-1 leading-relaxed">{{ $method['description'] }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')
                    <p class="pay-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                @enderror
                @error('cash_office')
                    <p class="pay-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                @enderror
            </div>

            {{-- Hiển thị khung hướng dẫn chi tiết tương ứng từng phương thức (QR chuyển khoản/ví điện tử hoặc chọn văn phòng tiền mặt) --}}
            @foreach($paymentMethods as $method)
                @php
                    // Sinh mã nội dung chuyển khoản duy nhất (ALUX ORDER/RESERVATION <ID>) và đường dẫn ảnh QR thụ hưởng
                    $transferContent = 'ALUX ' . strtoupper($type) . ' ' . $id;
                    $qrData = implode('|', array_filter([
                        'AUTOLUX', $method['code'], $method['bank_name'], $method['account_number'],
                        $method['account_holder'], $amount, $transferContent,
                    ]));
                    $qrUrl = !empty($method['qr_path'])
                        ? asset($method['qr_path'])
                        : 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . rawurlencode($qrData);
                @endphp
                <div class="payment-detail pay-detail-panel p-5 sm:p-8 rounded-2xl text-center space-y-5 {{ $activeCode === $method['code'] ? '' : 'hidden' }}" data-method="{{ $method['code'] }}" data-type="{{ $method['type'] }}">
                    @if($method['type'] === 'cash')
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center">
                            <i class="fa-solid fa-building text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-editorial text-xl font-bold text-white">Thanh Toán Trực Tiếp Tại Văn Phòng AutoLux</h3>
                            <p class="text-xs text-zinc-400 mt-1">Nhân viên AutoLux sẽ đón tiếp, lập phiếu thu chính thức và xác nhận khoản thanh toán tại quầy.</p>
                        </div>
                        <div class="text-left space-y-3">
                            <p class="text-xs font-bold text-zinc-300 uppercase tracking-wider">Chọn khu vực văn phòng giao dịch</p>
                            @foreach(collect($method['cash_offices'] ?? [])->where('enabled', true)->values() as $officeIndex => $office)
                                <label class="pay-office-card block p-4 rounded-2xl cursor-pointer">
                                    <div class="flex items-start gap-3">
                                        <input type="radio" name="cash_office" value="{{ $office['code'] }}" @checked(old('cash_office', $officeIndex === 0 ? $office['code'] : '') === $office['code']) class="accent-amber-500 mt-1">
                                        <div class="min-w-0 text-xs text-zinc-400 space-y-1.5 break-words">
                                            <p class="text-sm font-bold text-amber-400">{{ $office['city'] }}</p>
                                            <p><i class="fa-solid fa-building w-5 text-amber-400"></i><strong class="text-white">{{ $office['name'] }}</strong></p>
                                            <p><i class="fa-solid fa-location-dot w-5 text-amber-400"></i>{{ $office['address'] }}</p>
                                            @if($office['phone'])<p class="lux-tabular"><i class="fa-solid fa-phone w-5 text-amber-400"></i>{{ $office['phone'] }}</p>@endif
                                            @if($office['hours'])<p><i class="fa-solid fa-clock w-5 text-amber-400"></i>{{ $office['hours'] }}</p>@endif
                                            @if($office['instructions'])<p class="pt-2 border-t border-white/10 text-amber-300"><i class="fa-solid fa-circle-info w-5"></i>{{ $office['instructions'] }}</p>@endif
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <div class="pay-info-row px-4 py-2.5 rounded-xl inline-flex items-center gap-3 text-xs">
                            <span class="text-zinc-400">Mã hồ sơ đặt cọc:</span>
                            <strong class="text-amber-400 font-mono lux-tabular">{{ $transferContent }}</strong>
                            <button type="button" onclick="copyPaymentText('{{ $transferContent }}', 'mã hồ sơ')" class="pay-copy-btn px-2.5 py-1 rounded-lg text-[10px] font-bold cursor-pointer">
                                <i class="fa-regular fa-copy mr-1"></i>Sao chép
                            </button>
                        </div>
                    @else
                        <div class="space-y-1">
                            <span class="lux-eyebrow">Quét Mã Thanh Toán Nhanh</span>
                            <p class="text-xs text-zinc-300 font-medium">Quét mã QR bằng ứng dụng ngân hàng hoặc chuyển khoản theo thông tin chính xác bên dưới</p>
                        </div>

                        <!-- Khung QR pha lê viền vàng champagne -->
                        <div class="flex justify-center">
                            <div class="pay-qr-bezel">
                                <span class="pay-qr-corner pay-qr-corner--tl" aria-hidden="true"></span>
                                <span class="pay-qr-corner pay-qr-corner--tr" aria-hidden="true"></span>
                                <span class="pay-qr-corner pay-qr-corner--bl" aria-hidden="true"></span>
                                <span class="pay-qr-corner pay-qr-corner--br" aria-hidden="true"></span>
                                <div class="w-44 h-44 sm:w-52 sm:h-52 bg-white p-3 rounded-2xl shadow-xl flex items-center justify-center">
                                    <img src="{{ $qrUrl }}" alt="QR {{ $method['name'] }}" class="w-full h-full object-contain">
                                </div>
                            </div>
                        </div>

                        <!-- Thông tin thụ hưởng với nút sao chép nhanh -->
                        <div class="max-w-md mx-auto text-left text-xs space-y-2">
                            @if($method['bank_name'])
                                <div class="pay-info-row px-4 py-2.5 rounded-xl flex items-center justify-between gap-3">
                                    <span class="text-zinc-400">Ngân hàng / Ví:</span>
                                    <strong class="text-white text-right">{{ $method['bank_name'] }}</strong>
                                </div>
                            @endif
                            @if($method['account_number'])
                                <div class="pay-info-row px-4 py-2.5 rounded-xl flex items-center justify-between gap-3">
                                    <span class="text-zinc-400">Số tài khoản / Ví:</span>
                                    <div class="flex items-center gap-2">
                                        <strong class="text-white font-mono text-sm lux-tabular">{{ $method['account_number'] }}</strong>
                                        <button type="button" onclick="copyPaymentText('{{ $method['account_number'] }}', 'số tài khoản')" class="pay-copy-btn px-2 py-1 rounded-lg text-[10px] font-bold cursor-pointer" title="Sao chép số tài khoản">
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                            @if($method['account_holder'])
                                <div class="pay-info-row px-4 py-2.5 rounded-xl flex items-center justify-between gap-3">
                                    <span class="text-zinc-400">Chủ tài khoản:</span>
                                    <strong class="text-white text-right">{{ $method['account_holder'] }}</strong>
                                </div>
                            @endif
                            <div class="pay-info-row px-4 py-2.5 rounded-xl flex items-center justify-between gap-3">
                                <span class="text-zinc-400">Nội dung CK:</span>
                                <div class="flex items-center gap-2">
                                    <strong class="text-amber-400 font-mono lux-tabular">{{ $transferContent }}</strong>
                                    <button type="button" onclick="copyPaymentText('{{ $transferContent }}', 'nội dung chuyển khoản')" class="pay-copy-btn px-2 py-1 rounded-lg text-[10px] font-bold cursor-pointer" title="Sao chép nội dung">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="pay-warning-box p-4 rounded-2xl text-[11px] leading-relaxed flex items-start gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-amber-400 mt-0.5 flex-shrink-0"></i>
                <span id="paymentWarning">Chỉ nhấn xác nhận sau khi bạn đã hoàn tất thanh toán theo đúng số tiền và nội dung chuyển khoản.</span>
            </div>

            <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-4 rounded-2xl text-sm font-bold shadow-xl flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check text-base"></i>
                <span id="paymentButtonText">Xác Nhận Đã Thanh Toán Hoàn Tất</span>
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- Xử lý chuyển đổi thông tin hướng dẫn theo kênh thanh toán được chọn -->
<script>
// Sao chép nhanh số tài khoản hoặc nội dung chuyển khoản kèm thông báo crystal toast
function copyPaymentText(value, label) {
    const done = () => {
        if (typeof window.autoluxToast === 'function') {
            window.autoluxToast('Đã sao chép ' + label + ': ' + value, 'success');
        }
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(value).then(done).catch(() => {});
    }
}

// Lắng nghe thay đổi lựa chọn phương thức thanh toán để hiển thị khung hướng dẫn tương ứng
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.payment-detail').forEach(panel => panel.classList.toggle('hidden', panel.dataset.method !== radio.value));
        document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('border-amber-500', 'is-selected');
        });
        const activeOption = radio.closest('.payment-option');
        if (activeOption) {
            activeOption.classList.add('border-amber-500', 'is-selected');
        }
        updatePaymentAction();
    });
});

// Cập nhật nội dung nút xác nhận và cảnh báo khi chọn tiền mặt tại văn phòng hoặc chuyển khoản/QR
function updatePaymentAction() {
    const selected = document.querySelector('input[name="payment_method"]:checked');
    const panel = selected ? document.querySelector(`.payment-detail[data-method="${CSS.escape(selected.value)}"]`) : null;
    const isCash = panel?.dataset.type === 'cash';
    document.getElementById('paymentButtonText').textContent = isCash
        ? 'Đăng Ký Thanh Toán Tiền Mặt Tại Văn Phòng'
        : 'Xác Nhận Đã Thanh Toán Hoàn Tất';
    document.getElementById('paymentWarning').textContent = isCash
        ? 'Đăng ký này chưa được tính là đã thanh toán. Khoản cọc chỉ được xác nhận sau khi văn phòng lập phiếu thu.'
        : 'Chỉ nhấn xác nhận sau khi bạn đã hoàn tất thanh toán theo đúng số tiền và nội dung chuyển khoản.';
}

updatePaymentAction();
</script>
@endpush
