{{--
    View: orders/create.blade.php
    Mục đích: Trang lập hợp đồng mua xe, tính dự toán chi phí lăn bánh, áp dụng mã ưu đãi và chọn hình thức thanh toán.
    Controller: OrderController::create() truyền vào $vehicle, $reservation, $promotions, $paymentMethods và các khoản phí.
    Submit tới: route('orders.store') (POST) kèm @csrf.
--}}
@extends('layouts.app')

@section('title', 'Lập Hợp Đồng & Thanh Toán Mua Xe – AutoLux')

@push('styles')
<style>
    .ord-pay-card {
        background: rgba(10, 15, 26, 0.72);
        border: 1px solid rgba(255, 245, 214, 0.14);
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, transform 0.2s ease;
    }
    .ord-pay-card:hover {
        border-color: rgba(243, 217, 139, 0.45);
    }
    .ord-pay-card.is-selected,
    .ord-pay-card:has(input:checked) {
        background: linear-gradient(155deg, rgba(243, 217, 139, 0.14) 0%, rgba(15, 22, 36, 0.88) 100%);
        border-color: #D4AF37;
        box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.20), 0 12px 26px -14px rgba(212, 175, 55, 0.42);
    }
    html.light .ord-pay-card {
        background: rgba(255, 255, 255, 0.92);
        border-color: rgba(148, 163, 184, 0.35);
    }
    html.light .ord-pay-card.is-selected,
    html.light .ord-pay-card:has(input:checked) {
        background: linear-gradient(155deg, #FFFDF7 0%, #FBF0D3 100%);
        border-color: #B48216;
        box-shadow: 0 0 0 2px rgba(180, 130, 22, 0.20);
    }
    .ord-summary-row {
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        padding-bottom: 0.65rem;
    }
    html.light .ord-summary-row {
        border-bottom-color: rgba(180, 134, 34, 0.16);
    }
    .ord-feedback-ok {
        color: #34D399;
    }
    .ord-feedback-warn {
        color: #FB7185;
    }
    html.light .ord-feedback-ok {
        color: #047857 !important;
    }
    html.light .ord-feedback-warn {
        color: #BE123C !important;
    }
    .ord-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .ord-error-msg {
        color: #BE123C !important;
    }
    .ord-vehicle-thumb {
        width: 100%;
        height: 160px;
    }
    @media (min-width: 640px) {
        .ord-vehicle-thumb {
            width: 128px;
            height: 96px;
        }
    }
</style>
@endpush

@section('content')
@php
    // Khởi tạo giá trị mặc định cho phương thức thanh toán và đợt thanh toán từ dữ liệu cũ (old) khi validation thất bại
    $selectedPayMethod = old('payment_method', $paymentMethods[0]['code'] ?? '');
    $selectedPayType = old('payment_type', 'FULL');

    // Chuẩn hóa danh sách khuyến mãi đang hoạt động từ CSDL sang mảng JSON để JS tính tạm mức giảm giá tức thì
    $promoCatalog = $promotions->mapWithKeys(function ($p) {
        return [
            strtoupper($p->code) => [
                'type' => $p->discount_type,
                'value' => (float) $p->discount_value,
                'max' => isset($p->max_discount_amount) ? (float) $p->max_discount_amount : null,
            ],
        ];
    });
@endphp

<!-- Tiêu đề trang lập hợp đồng mua bán xe -->
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="lux-eyebrow">Hợp Đồng Mua Bán Xe Chính Hãng</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-2 leading-tight">
            Lập Hợp Đồng &amp; <span class="lux-text-foil">Thanh Toán Mua Xe</span>
        </h1>
        <p class="text-xs text-zinc-400 mt-2 max-w-xl mx-auto leading-relaxed">
            Dự toán minh bạch chi phí lăn bánh trọn gói, áp dụng mã ưu đãi hội viên và ký kết hợp đồng điện tử an toàn.
        </p>

        <!-- Tiến trình ký hợp đồng mua xe -->
        <div class="lux-stepper mt-6 max-w-3xl mx-auto">
            <div class="lux-step is-done">
                <div class="w-8 h-8 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 flex items-center justify-center mx-auto mb-2 text-xs">
                    <i class="fa-solid fa-check"></i>
                </div>
                <p class="text-xs font-bold text-white">1. Xác Định Xe</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">{{ $reservation ? 'Chuyển từ phiếu cọc' : 'Chọn trực tiếp từ kho' }}</p>
            </div>
            <div class="lux-step is-active">
                <div class="w-8 h-8 rounded-full gold-gradient-bg flex items-center justify-center mx-auto mb-2 text-xs font-bold">
                    2
                </div>
                <p class="text-xs font-bold text-white">2. Dự Toán &amp; Ký Kết</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Voucher &amp; phương thức</p>
            </div>
            <div class="lux-step">
                <div class="w-8 h-8 rounded-full bg-zinc-800 border border-white/10 text-zinc-400 flex items-center justify-center mx-auto mb-2 text-xs font-bold">
                    3
                </div>
                <p class="text-xs font-bold text-white">3. Thanh Toán &amp; PDI</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Xuất VAT &amp; bàn giao xe</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Biểu mẫu tạo đơn hàng mới (gửi vehicle_id, reservation_id nếu chuyển đổi từ phiếu cọc, promo_code, payment_method, payment_type) --}}
    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
        @csrf
        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
        @if($reservation)
            <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Cột trái: Thông tin khách hàng, ưu đãi và phương thức thanh toán (7 cột) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Thẻ thông tin tổng quan mẫu xe -->
                <div class="lux-glass glass-card p-5 sm:p-6 rounded-3xl flex flex-col sm:flex-row sm:items-center gap-4" data-lux-card>
                    <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->title }}" class="ord-vehicle-thumb object-cover rounded-2xl flex-shrink-0 border border-amber-500/30">
                    <div class="min-w-0 space-y-1">
                        <span class="lux-badge-gold">
                            <i class="fa-solid fa-crown text-[10px]"></i>
                            {{ $vehicle->variant->model->brand->name }}
                        </span>
                        <h3 class="font-editorial text-xl font-bold text-white leading-snug">{{ $vehicle->title }}</h3>
                        <p class="text-xs text-zinc-400 font-mono lux-tabular">VIN: {{ $vehicle->vin }}</p>
                        <p class="text-xs text-zinc-400">Ngoại thất: {{ $vehicle->exterior_color }} • Nội thất: {{ $vehicle->interior_color }}</p>
                    </div>
                </div>

                <!-- Thông tin khách hàng ký hợp đồng -->
                <div class="lux-glass glass-card p-6 rounded-3xl space-y-4" data-lux-card>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
                        <i class="fa-solid fa-user text-amber-400"></i> Thông Tin Khách Hàng Ký Hợp Đồng
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="text-zinc-400 font-semibold block mb-1.5">Họ và tên đứng tên xe</label>
                            <input type="text" value="{{ auth()->user()->full_name }}" readonly class="lux-input font-bold">
                        </div>
                        <div>
                            <label class="text-zinc-400 font-semibold block mb-1.5">Số điện thoại liên hệ</label>
                            <input type="text" value="{{ auth()->user()->phone ?? '0909000000' }}" readonly class="lux-input font-bold lux-tabular">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-zinc-400 font-semibold block mb-1.5">Địa chỉ thường trú (trên CCCD / Đăng ký xe)</label>
                            <input type="text" value="{{ auth()->user()->address ?? 'Khu biệt thự Chateau, Quận 7, TP.HCM' }}" class="lux-input">
                        </div>
                    </div>
                </div>

                <!-- Mã khuyến mãi / Voucher ưu đãi -->
                <div class="lux-glass glass-card p-6 rounded-3xl space-y-4" data-lux-card>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
                        <i class="fa-solid fa-tag text-amber-400"></i> Mã Khuyến Mãi / Voucher AutoLux
                    </h3>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" name="promo_code" id="promoCodeInput" value="{{ old('promo_code') }}" placeholder="Nhập mã ưu đãi (VD: AUTOLUX2026, VIPLUXURY)..."
                            class="lux-input flex-grow uppercase font-mono">
                        <button type="button" onclick="applyPromoCode()" class="lux-btn-gold gold-gradient-bg px-6 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap">
                            Áp Dụng
                        </button>
                    </div>
                    <p id="promoFeedback" class="text-xs font-semibold hidden"></p>
                    @if($promotions->isNotEmpty())
                        <div class="pt-2 text-[11px] text-zinc-400 space-y-2">
                            <span class="block">Gợi ý ưu đãi khả dụng (nhấn để áp dụng ngay):</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($promotions as $p)
                                    <button type="button" onclick="setPromo('{{ $p->code }}')" class="lux-chip font-mono text-[11px] cursor-pointer">
                                        <i class="fa-solid fa-tag text-amber-400 text-[10px]"></i>
                                        <span>{{ $p->code }}</span>
                                        <span class="text-amber-400 lux-tabular">(-{{ number_format($p->discount_value) }}{{ $p->discount_type === 'PERCENTAGE' ? '%' : 'đ' }})</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Phương thức thanh toán hợp đồng -->
                <div class="lux-glass glass-card p-6 rounded-3xl space-y-5" data-lux-card>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
                        <i class="fa-solid fa-credit-card text-amber-400"></i> Phương Thức Thanh Toán Hợp Đồng
                    </h3>
                    <div class="space-y-3 text-xs">
                        @foreach($paymentMethods as $method)
                            @php
                                $icon = match($method['type']) {
                                    'wallet' => 'fa-wallet text-pink-400',
                                    'bank_transfer' => 'fa-building-columns text-emerald-400',
                                    'cash' => 'fa-money-bill-wave text-amber-400',
                                    default => 'fa-qrcode text-sky-400',
                                };
                                $isSelectedMethod = $selectedPayMethod === $method['code'];
                            @endphp
                            <label class="ord-pay-card ord-method-option flex items-center gap-3 p-4 rounded-2xl cursor-pointer {{ $isSelectedMethod ? 'is-selected' : '' }}">
                                <input type="radio" name="payment_method" value="{{ $method['code'] }}" @checked($isSelectedMethod) class="accent-amber-500">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid {{ $icon }} text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <strong class="text-white block">{{ $method['name'] }}</strong>
                                    <p class="text-zinc-400 text-[11px] mt-0.5">{{ $method['description'] }}</p>
                                </div>
                            </label>
                        @endforeach
                        @error('payment_method')
                            <p class="ord-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <!-- Tùy chọn hình thức thanh toán: Trả 100% hoặc đặt cọc -->
                    <div class="pt-4 border-t border-white/10">
                        <span class="block text-xs font-semibold text-zinc-300 mb-3">Hình thức thanh toán đợt này:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <label class="ord-pay-card ord-type-option p-3.5 rounded-xl flex items-center gap-2.5 cursor-pointer {{ $selectedPayType === 'FULL' ? 'is-selected' : '' }}">
                                <input type="radio" name="payment_type" value="FULL" @checked($selectedPayType === 'FULL') class="accent-amber-500">
                                <span class="text-white font-bold">Thanh Toán 100%</span>
                            </label>
                            <label class="ord-pay-card ord-type-option p-3.5 rounded-xl flex items-center gap-2.5 cursor-pointer {{ $selectedPayType === 'DEPOSIT' ? 'is-selected' : '' }}">
                                <input type="radio" name="payment_type" value="DEPOSIT" @checked($selectedPayType === 'DEPOSIT') class="accent-amber-500">
                                <span class="text-white font-bold">Đặt Cọc / Trả Trước</span>
                            </label>
                        </div>
                        @error('payment_type')
                            <p class="ord-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Cột phải: Bảng dự toán chi phí lăn bánh (5 cột) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="lux-glass-gold glass-card-gold p-6 sm:p-8 rounded-3xl lg:sticky lg:top-28 space-y-6 shadow-2xl" data-lux-card>
                    <div>
                        <span class="lux-eyebrow">Dự Toán Minh Bạch</span>
                        <h3 class="font-editorial text-2xl font-bold text-white mt-1.5">
                            Chi Tiết Chi Phí <span class="lux-text-foil">Lăn Bánh</span>
                        </h3>
                    </div>

                    <div class="lux-divider"></div>

                    <div class="space-y-3 text-xs">
                        <div class="ord-summary-row flex items-center justify-between gap-2">
                            <span class="text-zinc-400">1. Giá xe niêm yết:</span>
                            <span class="font-bold text-white lux-tabular">{{ number_format($vehiclePrice, 0, ',', '.') }} VNĐ</span>
                        </div>
                        <div class="ord-summary-row flex items-center justify-between gap-2">
                            <span class="text-zinc-400">2. Lệ phí trước bạ (10%):</span>
                            <span class="font-bold text-white lux-tabular">{{ number_format($registrationFee, 0, ',', '.') }} VNĐ</span>
                        </div>
                        <div class="ord-summary-row flex items-center justify-between gap-2">
                            <span class="text-zinc-400">3. Bảo hiểm thân vỏ 2 năm:</span>
                            <span class="font-bold text-white lux-tabular">{{ number_format($insuranceFee, 0, ',', '.') }} VNĐ</span>
                        </div>
                        <div class="ord-summary-row flex items-center justify-between gap-2">
                            <span class="text-zinc-400">4. Dịch vụ đăng ký biển số:</span>
                            <span class="font-bold text-white lux-tabular">{{ number_format($serviceFee, 0, ',', '.') }} VNĐ</span>
                        </div>
                        <div class="ord-summary-row flex items-center justify-between gap-2" id="discountRow" style="display: none;">
                            <span class="text-emerald-400 font-bold">5. Chiết khấu ưu đãi:</span>
                            <span id="discountVal" class="font-bold text-emerald-400 lux-tabular">- 0 VNĐ</span>
                        </div>
                        @if($reservation && $reservation->payment_status === 'PAID')
                            <div class="flex items-center justify-between gap-2 text-amber-400 font-bold pt-2">
                                <span>Khấu trừ tiền cọc đã nộp:</span>
                                <span class="lux-tabular">- {{ number_format($reservation->deposit_amount, 0, ',', '.') }} VNĐ</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <span class="text-[10px] uppercase font-bold text-zinc-400 tracking-widest">Tổng Chi Phí Trọn Gói</span>
                        <p id="totalPriceDisplay" class="text-3xl font-black font-heading lux-text-foil lux-tabular mt-1.5 break-words">
                            {{ number_format($subtotal, 0, ',', '.') }} VNĐ
                        </p>
                        <p class="text-[11px] text-zinc-400 mt-1.5 leading-relaxed">Đã bao gồm 10% thuế VAT và toàn bộ phí thủ tục đăng ký trọn gói.</p>
                    </div>

                    <div class="space-y-3 pt-2">
                        <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-4 rounded-2xl text-sm font-bold shadow-xl flex items-center justify-center gap-2">
                            <i class="fa-solid fa-file-signature"></i>
                            <span>Xác Nhận &amp; Ký Hợp Đồng Mua Xe</span>
                        </button>
                        <p class="text-[10px] text-zinc-400 text-center">
                            <i class="fa-solid fa-lock mr-1 text-amber-400"></i> Hợp đồng điện tử bảo mật theo Luật Giao Dịch Điện Tử 2023
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
{{-- Script xử lý chọn kênh thanh toán và tính toán tạm mức giảm giá voucher ngay trên giao diện --}}
<script>
    // Dữ liệu giá xe & tổng tạm tính lăn bánh được binding từ OrderController::create()
    const baseSubtotal = {{ $subtotal }};
    const vehiclePrice = {{ $vehiclePrice }};
    const promoCatalog = @json($promoCatalog);

    // Đồng bộ viền vàng champagne khi người dùng thay đổi phương thức thanh toán
    document.querySelectorAll('.ord-method-option input[name="payment_method"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.ord-method-option').forEach(function (el) { el.classList.remove('is-selected'); });
            const card = radio.closest('.ord-method-option');
            if (card) card.classList.add('is-selected');
        });
    });

    // Đồng bộ viền vàng champagne khi người dùng chuyển giữa Thanh toán 100% và Đặt cọc/Trả trước
    document.querySelectorAll('.ord-type-option input[name="payment_type"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.ord-type-option').forEach(function (el) { el.classList.remove('is-selected'); });
            const card = radio.closest('.ord-type-option');
            if (card) card.classList.add('is-selected');
        });
    });

    // Hiển thị thông báo bằng Toast của hệ thống và dòng phản hồi ngay dưới ô nhập mã ưu đãi
    function notifyOrder(message, type) {
        if (typeof window.autoluxToast === 'function') {
            window.autoluxToast(message, type);
        }
        const fb = document.getElementById('promoFeedback');
        if (fb) {
            fb.classList.remove('hidden', 'ord-feedback-ok', 'ord-feedback-warn');
            fb.classList.add(type === 'success' ? 'ord-feedback-ok' : 'ord-feedback-warn');
            fb.innerHTML = (type === 'success'
                ? '<i class="fa-solid fa-circle-check mr-1.5"></i>'
                : '<i class="fa-solid fa-triangle-exclamation mr-1.5"></i>') + message;
        }
    }

    // Điền nhanh mã khuyến mãi gợi ý vào ô nhập và kích hoạt tính toán
    function setPromo(code) {
        document.getElementById('promoCodeInput').value = code;
        applyPromoCode();
    }

    // Tra cứu mã giảm giá (ưu tiên dữ liệu bảng promotions, dự phòng mã mặc định) rồi cập nhật bảng dự toán
    function applyPromoCode() {
        const code = document.getElementById('promoCodeInput').value.trim().toUpperCase();
        let discount = 0;

        if (promoCatalog[code]) {
            const p = promoCatalog[code];
            discount = p.type === 'PERCENTAGE' ? vehiclePrice * (p.value / 100) : p.value;
            if (p.max && p.max > 0) {
                discount = Math.min(discount, p.max);
            }
        } else if (code === 'AUTOLUX2026') {
            discount = 150000000;
        } else if (code === 'VIPLUXURY') {
            discount = vehiclePrice * 0.02;
        }

        if (discount > 0) {
            document.getElementById('discountRow').style.display = 'flex';
            document.getElementById('discountVal').textContent = '- ' + new Intl.NumberFormat('vi-VN').format(discount) + ' VNĐ';
            const finalTotal = Math.max(0, baseSubtotal - discount);
            document.getElementById('totalPriceDisplay').textContent = new Intl.NumberFormat('vi-VN').format(finalTotal) + ' VNĐ';
            notifyOrder('Áp dụng mã ưu đãi thành công! Giảm ' + new Intl.NumberFormat('vi-VN').format(discount) + ' VNĐ', 'success');
        } else {
            document.getElementById('discountRow').style.display = 'none';
            document.getElementById('totalPriceDisplay').textContent = new Intl.NumberFormat('vi-VN').format(baseSubtotal) + ' VNĐ';
            notifyOrder('Mã ưu đãi không hợp lệ hoặc đã hết lượt sử dụng.', 'warning');
        }
    }
</script>
@endpush
