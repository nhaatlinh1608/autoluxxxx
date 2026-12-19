@extends('layouts.admin')

@section('title', 'Cấu Hình Thanh Toán Cọc – AutoLux Admin')
@section('page_title', 'Cấu Hình Thanh Toán & Tiền Cọc')

@section('content')
@php
    // Lấy danh sách phương thức từ dữ liệu cũ (nếu validate lỗi) hoặc từ cấu hình hiện tại
    $methods = old('payment_methods', $paymentMethods);
    $iconMap = [
        'gateway' => 'fa-qrcode text-sky-400',
        'wallet' => 'fa-wallet text-pink-400',
        'bank_transfer' => 'fa-building-columns text-emerald-400',
        'cash' => 'fa-money-bill-wave text-amber-400',
    ];
@endphp

<!-- Biểu mẫu cấu hình thanh toán & tiền cọc toàn hệ thống -->
<form action="{{ route('admin.payment-settings.update') }}" method="POST" enctype="multipart/form-data" class="max-w-6xl mx-auto space-y-6" id="paymentSettingsForm">
    @csrf

    <!-- Đầu trang phạm vi áp dụng cấu hình -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex items-start gap-4" data-lux-card>
        <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-shield-halved text-base"></i>
        </div>
        <div>
            <span class="lux-eyebrow text-[10px]">Cấu Hình Cổng Thanh Toán</span>
            <h2 class="mt-0.5 text-lg sm:text-xl font-black font-heading text-white">
                Quản Lý Thanh Toán <span class="lux-text-foil font-editorial italic">&amp; Đặt Cọc Toàn Hệ Thống</span>
            </h2>
            <p class="text-xs text-zinc-400 mt-1">Thay đổi tại đây sẽ được áp dụng ngay cho trang giữ xe, hợp đồng và màn hình thanh toán. Tối đa 10 phương thức.</p>
        </div>
    </div>

    <!-- Hiển thị danh sách lỗi xác thực nếu có -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-400">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <!-- Phần 1: Thiết lập số tiền cọc mặc định và thời hạn giữ xe -->
    <section class="lux-admin-card p-5 sm:p-6 space-y-5" data-lux-card>
        <div class="border-b border-white/10 pb-3">
            <span class="lux-eyebrow text-[10px]">Chính Sách Giữ Xe</span>
            <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">Thiết Lập Tiền Cọc</h3>
            <p class="text-[11px] text-zinc-400 mt-0.5">Áp dụng tự động cho các lượt đặt cọc giữ xe mới.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <label class="block">
                <span class="field-label">Số tiền cọc mặc định (VNĐ)</span>
                <input type="number" name="deposit_amount" min="1000000" step="1000000" value="{{ old('deposit_amount', $depositAmount) }}" required class="lux-input lux-tabular">
            </label>
            <label class="block">
                <span class="field-label">Số ngày giữ xe</span>
                <input type="number" name="reservation_hold_days" min="1" max="30" value="{{ old('reservation_hold_days', $reservationHoldDays) }}" required class="lux-input lux-tabular">
            </label>
        </div>
        <label class="block">
            <span class="field-label">Thông báo / chính sách tiền cọc</span>
            <textarea name="payment_notice" rows="3" required class="lux-textarea">{{ old('payment_notice', $paymentNotice) }}</textarea>
        </label>
    </section>

    <!-- Phần 2: Danh sách cấu hình từng phương thức thanh toán -->
    <section class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="lux-eyebrow text-[10px]">Kênh Giao Dịch</span>
                <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">Phương Thức Thanh Toán</h3>
                <p class="text-[11px] text-zinc-400 mt-0.5">Có thể thêm mới, xóa hoặc tạm ẩn một phương thức bất kỳ.</p>
            </div>
            <button type="button" id="addPaymentMethod" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i>
                <span>Thêm Phương Thức</span>
            </button>
        </div>

        <div id="paymentMethods" class="space-y-5">
            @foreach($methods as $index => $method)
                <div class="payment-method lux-admin-card p-5 sm:p-6 space-y-5" data-index="{{ $index }}" data-lux-card>
                    <div class="flex flex-col min-[420px]:flex-row min-[420px]:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl lux-glass flex items-center justify-center">
                                <i class="fa-solid {{ $iconMap[$method['type'] ?? 'bank_transfer'] ?? $iconMap['bank_transfer'] }}"></i>
                            </div>
                            <div>
                                <p class="method-heading text-sm font-bold text-white">{{ $method['name'] ?? 'Phương thức mới' }}</p>
                                <p class="text-[10px] font-mono text-zinc-400 lux-tabular">Mã: {{ $method['code'] ?? '' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between min-[420px]:justify-end gap-4">
                            <label class="flex items-center gap-2 text-xs text-zinc-300 font-semibold cursor-pointer">
                                <input type="hidden" name="payment_methods[{{ $index }}][enabled]" value="0">
                                <input type="checkbox" name="payment_methods[{{ $index }}][enabled]" value="1" @checked((bool)($method['enabled'] ?? false)) class="accent-amber-500">
                                <span>Đang bật</span>
                            </label>
                            <button type="button" class="remove-method w-9 h-9 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 hover:bg-rose-500/20 transition-colors" title="Xóa phương thức">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="block">
                            <span class="field-label">Mã phương thức</span>
                            <input name="payment_methods[{{ $index }}][code]" value="{{ $method['code'] ?? '' }}" required maxlength="40" class="lux-input uppercase font-mono" placeholder="VD: VIETQR">
                        </label>
                        <label class="block">
                            <span class="field-label">Tên hiển thị</span>
                            <input name="payment_methods[{{ $index }}][name]" value="{{ $method['name'] ?? '' }}" required maxlength="100" class="lux-input method-name" placeholder="VD: VietQR">
                        </label>
                        <label class="block">
                            <span class="field-label">Loại phương thức</span>
                            <select name="payment_methods[{{ $index }}][type]" class="lux-select method-type">
                                <option value="gateway" @selected(($method['type'] ?? '') === 'gateway')>Cổng thanh toán/QR</option>
                                <option value="wallet" @selected(($method['type'] ?? '') === 'wallet')>Ví điện tử</option>
                                <option value="bank_transfer" @selected(($method['type'] ?? '') === 'bank_transfer')>Chuyển khoản ngân hàng</option>
                                <option value="cash" @selected(($method['type'] ?? '') === 'cash')>Tiền mặt tại văn phòng</option>
                            </select>
                        </label>
                        <label class="block md:col-span-3">
                            <span class="field-label">Mô tả ngắn</span>
                            <input name="payment_methods[{{ $index }}][description]" value="{{ $method['description'] ?? '' }}" maxlength="200" class="lux-input" placeholder="Hiển thị bên dưới tên phương thức">
                        </label>
                        <label class="block">
                            <span class="field-label">Ngân hàng / Ví</span>
                            <input name="payment_methods[{{ $index }}][bank_name]" value="{{ $method['bank_name'] ?? '' }}" maxlength="100" class="lux-input" placeholder="Techcombank, MoMo...">
                        </label>
                        <label class="block">
                            <span class="field-label">Số tài khoản / Số ví</span>
                            <input name="payment_methods[{{ $index }}][account_number]" value="{{ $method['account_number'] ?? '' }}" maxlength="100" class="lux-input font-mono" placeholder="1903...">
                        </label>
                        <label class="block">
                            <span class="field-label">Chủ tài khoản</span>
                            <input name="payment_methods[{{ $index }}][account_holder]" value="{{ $method['account_holder'] ?? '' }}" maxlength="150" class="lux-input uppercase" placeholder="CONG TY...">
                        </label>
                    </div>

                    <div class="office-fields space-y-4 p-4 sm:p-5 rounded-2xl lux-glass-gold {{ ($method['type'] ?? '') === 'cash' ? '' : 'hidden' }}">
                        <p class="text-xs font-bold text-amber-400 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-building-columns"></i> Hai khu vực nhận tiền mặt
                        </p>
                        @foreach(($method['cash_offices'] ?? \App\Models\SystemSetting::defaultCashOffices()) as $officeIndex => $office)
                            <div class="lux-spec-tile p-4 space-y-4">
                                <div class="flex flex-col min-[400px]:flex-row min-[400px]:items-center justify-between gap-3">
                                    <strong class="text-sm text-white">{{ $office['city'] }}</strong>
                                    <label class="flex items-center gap-2 text-xs text-zinc-300 font-semibold cursor-pointer">
                                        <input type="hidden" name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][enabled]" value="0">
                                        <input type="checkbox" name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][enabled]" value="1" @checked($office['enabled']) class="accent-amber-500">
                                        <span>Nhận thanh toán</span>
                                    </label>
                                </div>
                                <input type="hidden" name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][code]" value="{{ $office['code'] }}">
                                <input type="hidden" name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][city]" value="{{ $office['city'] }}">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label><span class="field-label">Tên văn phòng</span><input name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][name]" value="{{ $office['name'] }}" maxlength="150" class="lux-input"></label>
                                    <label><span class="field-label">Số điện thoại</span><input name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][phone]" value="{{ $office['phone'] }}" maxlength="30" class="lux-input font-mono"></label>
                                    <label class="md:col-span-2"><span class="field-label">Địa chỉ thanh toán</span><input name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][address]" value="{{ $office['address'] }}" maxlength="500" class="lux-input"></label>
                                    <label><span class="field-label">Giờ làm việc</span><input name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][hours]" value="{{ $office['hours'] }}" maxlength="150" class="lux-input"></label>
                                    <label><span class="field-label">Hướng dẫn khách hàng</span><input name="payment_methods[{{ $index }}][cash_offices][{{ $officeIndex }}][instructions]" value="{{ $office['instructions'] }}" maxlength="1000" class="lux-input"></label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="qr-fields grid grid-cols-1 md:grid-cols-[160px_1fr] gap-4 items-center pt-4 border-t border-white/10 {{ ($method['type'] ?? '') === 'cash' ? 'hidden' : '' }}">
                        <div class="w-32 h-32 rounded-2xl bg-white border border-amber-500/30 shadow-lg flex items-center justify-center overflow-hidden">
                            @if(!empty($method['qr_path']))
                                <img src="{{ asset($method['qr_path']) }}" class="w-full h-full object-contain p-2" alt="QR {{ $method['name'] ?? '' }}">
                            @else
                                <div class="text-center text-zinc-500"><i class="fa-solid fa-qrcode text-3xl"></i><p class="text-[10px] mt-1">Chưa có QR</p></div>
                            @endif
                        </div>
                        <label class="block">
                            <span class="field-label">Thay ảnh QR</span>
                            <input type="hidden" name="payment_methods[{{ $index }}][qr_path]" value="{{ $method['qr_path'] ?? '' }}">
                            <input type="file" name="method_qr[{{ $index }}]" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-zinc-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-amber-500 file:text-black file:font-bold hover:file:bg-amber-400">
                            <p class="text-[10px] text-zinc-500 mt-2">JPG, PNG hoặc WebP; tối đa 5 MB.</p>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Thanh lưu cấu hình cố định phía dưới -->
    <div class="settings-save-bar lux-glass-gold sticky bottom-2 sm:bottom-4 z-20 p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <p class="text-xs text-zinc-300">
            <i class="fa-solid fa-circle-info text-amber-400 mr-1.5"></i>
            Phải bật ít nhất một phương thức thanh toán đang hoạt động.
        </p>
        <button type="submit" class="lux-btn-gold w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Lưu Cấu Hình Thanh Toán</span>
        </button>
    </div>
</form>

<!-- Mẫu HTML dùng để nhân bản khi thêm phương thức thanh toán mới -->
<template id="paymentMethodTemplate">
    <div class="payment-method lux-admin-card p-5 sm:p-6 space-y-5" data-index="__INDEX__" data-lux-card>
        <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-4">
            <div>
                <p class="method-heading text-sm font-bold text-white">Phương thức mới</p>
                <p class="text-[10px] text-zinc-400">Điền thông tin chi tiết bên dưới</p>
            </div>
            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 text-xs text-zinc-300 font-semibold cursor-pointer">
                    <input type="hidden" name="payment_methods[__INDEX__][enabled]" value="0">
                    <input type="checkbox" name="payment_methods[__INDEX__][enabled]" value="1" checked class="accent-amber-500"> Đang bật
                </label>
                <button type="button" class="remove-method w-9 h-9 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 hover:bg-rose-500/20">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <label><span class="field-label">Mã phương thức</span><input name="payment_methods[__INDEX__][code]" required maxlength="40" class="lux-input uppercase font-mono" placeholder="VD: VIETQR"></label>
            <label><span class="field-label">Tên hiển thị</span><input name="payment_methods[__INDEX__][name]" required maxlength="100" class="lux-input method-name" placeholder="VD: VietQR"></label>
            <label><span class="field-label">Loại phương thức</span><select name="payment_methods[__INDEX__][type]" class="lux-select method-type"><option value="gateway">Cổng thanh toán/QR</option><option value="wallet">Ví điện tử</option><option value="bank_transfer">Chuyển khoản ngân hàng</option><option value="cash">Tiền mặt tại văn phòng</option></select></label>
            <label class="md:col-span-3"><span class="field-label">Mô tả ngắn</span><input name="payment_methods[__INDEX__][description]" maxlength="200" class="lux-input"></label>
            <label><span class="field-label">Ngân hàng / Ví</span><input name="payment_methods[__INDEX__][bank_name]" maxlength="100" class="lux-input"></label>
            <label><span class="field-label">Số tài khoản / Số ví</span><input name="payment_methods[__INDEX__][account_number]" maxlength="100" class="lux-input font-mono"></label>
            <label><span class="field-label">Chủ tài khoản</span><input name="payment_methods[__INDEX__][account_holder]" maxlength="150" class="lux-input uppercase"></label>
        </div>
        <div class="office-fields hidden space-y-4 p-5 rounded-2xl lux-glass-gold">
            <p class="text-xs font-bold text-amber-400">TP.HCM và Đà Nẵng</p>
            @foreach(\App\Models\SystemSetting::defaultCashOffices() as $officeIndex => $office)
                <div class="lux-spec-tile p-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <strong class="text-sm text-white">{{ $office['city'] }}</strong>
                        <label class="text-xs text-zinc-300 font-semibold">
                            <input type="hidden" name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][enabled]" value="0">
                            <input type="checkbox" name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][enabled]" value="1" checked class="accent-amber-500"> Nhận thanh toán
                        </label>
                    </div>
                    <input type="hidden" name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][code]" value="{{ $office['code'] }}">
                    <input type="hidden" name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][city]" value="{{ $office['city'] }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label><span class="field-label">Tên văn phòng</span><input name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][name]" value="{{ $office['name'] }}" class="lux-input"></label>
                        <label><span class="field-label">Số điện thoại</span><input name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][phone]" value="{{ $office['phone'] }}" class="lux-input font-mono"></label>
                        <label class="md:col-span-2"><span class="field-label">Địa chỉ</span><input name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][address]" value="{{ $office['address'] }}" class="lux-input"></label>
                        <label><span class="field-label">Giờ làm việc</span><input name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][hours]" value="{{ $office['hours'] }}" class="lux-input"></label>
                        <label><span class="field-label">Hướng dẫn</span><input name="payment_methods[__INDEX__][cash_offices][{{ $officeIndex }}][instructions]" value="{{ $office['instructions'] }}" class="lux-input"></label>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="qr-fields pt-4 border-t border-white/10">
            <input type="hidden" name="payment_methods[__INDEX__][qr_path]" value="">
            <span class="field-label">Ảnh QR</span>
            <input type="file" name="method_qr[__INDEX__]" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-zinc-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-amber-500 file:text-black file:font-bold">
        </div>
    </div>
</template>
@endsection

@push('styles')
<style>
    /* Nhãn trường nhập liệu tương thích cả Dark và Light Mode */
    .field-label {
        display: block;
        margin-bottom: 0.45rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--lux-text-secondary, #CBD5E1);
    }
    html.light .field-label {
        color: #334155;
    }
</style>
@endpush

@push('scripts')
<script>
// Quản lý danh sách phương thức thanh toán động (thêm, xóa, cập nhật tiêu đề và ẩn/hiện trường tiền mặt/QR)
document.addEventListener('DOMContentLoaded', () => {
    const list = document.getElementById('paymentMethods');
    const template = document.getElementById('paymentMethodTemplate');
    let nextIndex = {{ count($methods) ? max(array_keys($methods)) + 1 : 0 }};

    const notify = (message, type = 'warning') => {
        if (typeof window.autoluxToast === 'function') {
            window.autoluxToast(message, type);
        }
    };

    // Thêm phương thức thanh toán mới từ thẻ template (tối đa 10 phương thức)
    document.getElementById('addPaymentMethod').addEventListener('click', () => {
        if (list.querySelectorAll('.payment-method').length >= 10) {
            notify('Chỉ được cấu hình tối đa 10 phương thức thanh toán.', 'warning');
            return;
        }
        list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
        notify('Đã thêm khung phương thức thanh toán mới.', 'info');
    });

    // Xóa phương thức thanh toán (giữ lại ít nhất 1 phương thức)
    list.addEventListener('click', event => {
        const button = event.target.closest('.remove-method');
        if (!button) return;
        if (list.querySelectorAll('.payment-method').length <= 1) {
            notify('Cần giữ lại ít nhất một phương thức thanh toán.', 'warning');
            return;
        }
        button.closest('.payment-method').remove();
    });

    // Đồng bộ tiêu đề thẻ theo tên hiển thị đang nhập
    list.addEventListener('input', event => {
        if (event.target.classList.contains('method-name')) {
            event.target.closest('.payment-method').querySelector('.method-heading').textContent = event.target.value || 'Phương thức mới';
        }
    });

    // Ẩn/hiện khối văn phòng tiền mặt hoặc khối ảnh QR theo loại phương thức
    list.addEventListener('change', event => {
        if (!event.target.classList.contains('method-type')) return;
        const card = event.target.closest('.payment-method');
        const isCash = event.target.value === 'cash';
        card.querySelector('.office-fields')?.classList.toggle('hidden', !isCash);
        card.querySelector('.qr-fields')?.classList.toggle('hidden', isCash);
    });
});
</script>
@endpush
