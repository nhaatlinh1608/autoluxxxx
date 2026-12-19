@extends('layouts.app')

@section('title', 'Đăng Ký Lái Thử Xe Sang & Siêu Xe – AutoLux')

@push('styles')
<style>
    .td-section-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 244, 204, 0.12);
    }
    html.light .td-section-head {
        border-bottom-color: rgba(180, 140, 50, 0.22);
    }
    .td-section-num {
        width: 28px;
        height: 28px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        background: linear-gradient(135deg, #FFF3C4 0%, #D4AF37 60%, #A67C23 100%);
        color: #090D16;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.35);
        flex-shrink: 0;
    }
    .td-notice-box {
        background: rgba(212, 175, 55, 0.08);
        border: 1px solid rgba(212, 175, 55, 0.24);
    }
    html.light .td-notice-box {
        background: rgba(254, 249, 231, 0.9);
        border-color: rgba(180, 140, 50, 0.32);
    }
    .td-error-msg {
        color: #FB7185;
        font-size: 11px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    html.light .td-error-msg {
        color: #BE123C !important;
    }
    .td-preview-img-wrap {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
    }
    .td-preview-img-wrap::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 16px;
        border: 1px solid rgba(243, 217, 139, 0.28);
        pointer-events: none;
    }
</style>
@endpush

@section('content')
@php
    $initialVehicleId = old('vehicle_id', $selectedVehicle->id ?? $vehicles->first()?->id);
    $previewVehicle = $vehicles->firstWhere('id', (int) $initialVehicleId) ?? $selectedVehicle ?? $vehicles->first();
    $vehiclePreviewMap = $vehicles->mapWithKeys(function ($v) {
        return [
            (string) $v->id => [
                'title' => $v->title,
                'brand' => $v->variant->model->brand->name ?? 'AutoLux',
                'price' => number_format($v->selling_price, 0, ',', '.') . ' VNĐ',
                'image' => $v->thumbnail_url,
                'showroom_id' => $v->showroom_id,
                'year' => $v->manufacturing_year ?? '',
                'color' => $v->exterior_color ?? '',
            ],
        ];
    });
@endphp

<!-- Tiêu đề trang đăng ký lái thử xe -->
<div class="lux-page-banner bg-zinc-950 py-10 border-b border-white/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="lux-eyebrow text-xs font-bold text-amber-500 uppercase tracking-widest">
            <i class="fa-solid fa-crown mr-1.5"></i> Trải Nghiệm Đẳng Cấp 6 Sao
        </span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-white mt-1.5 leading-tight">
            Đăng Ký Lái Thử <span class="lux-text-foil">Tận Nơi Hoặc Tại Showroom</span>
        </h1>
        <p class="text-xs text-zinc-400 mt-2 max-w-xl mx-auto leading-relaxed">
            AutoLux mang đến trải nghiệm cầm lái riêng tư chuẩn thượng lưu. Quý khách có thể lựa chọn trải nghiệm tại flagship showroom hoặc chuyên viên mang xe tới tận tư gia &amp; văn phòng.
        </p>

        <!-- Tiến trình đặt lịch lái thử -->
        <div class="lux-stepper mt-6 max-w-3xl mx-auto">
            <div class="lux-step is-active">
                <div class="w-8 h-8 rounded-full gold-gradient-bg flex items-center justify-center mx-auto mb-2 text-xs font-bold">1</div>
                <p class="text-xs font-bold text-white">1. Chọn Tuyệt Tác</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Mẫu xe &amp; Showroom</p>
            </div>
            <div class="lux-step is-active">
                <div class="w-8 h-8 rounded-full gold-gradient-bg flex items-center justify-center mx-auto mb-2 text-xs font-bold">2</div>
                <p class="text-xs font-bold text-white">2. Lịch Hẹn Riêng Tư</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Ngày giờ &amp; Thông tin GPLX</p>
            </div>
            <div class="lux-step">
                <div class="w-8 h-8 rounded-full bg-zinc-800 border border-white/10 text-zinc-400 flex items-center justify-center mx-auto mb-2 text-xs font-bold">3</div>
                <p class="text-xs font-bold text-white">3. Thư Mời VIP</p>
                <p class="text-[10px] text-zinc-400 mt-0.5">Xác nhận mã lịch hẹn</p>
            </div>
        </div>
    </div>
</div>

<!-- Biểu mẫu đăng ký lịch hẹn lái thử -->
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Cột trái: Biểu mẫu chi tiết (8 cột) -->
        <div class="lg:col-span-8">
            <div class="lux-glass glass-card p-6 sm:p-10 rounded-3xl shadow-2xl border border-amber-500/30" data-lux-card>
                <form action="{{ route('test-drive.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Phần 1: Chọn mẫu xe và showroom trải nghiệm -->
                    <div class="space-y-4">
                        <div class="td-section-head">
                            <span class="td-section-num">1</span>
                            <div>
                                <h3 class="text-sm font-bold text-amber-400 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-solid fa-car-side"></i> Mẫu Xe &amp; Địa Điểm Trải Nghiệm
                                </h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="tdVehicleSelect" class="block text-xs font-semibold text-zinc-300 mb-1.5">Chọn Siêu Xe Lái Thử *</label>
                                <select id="tdVehicleSelect" name="vehicle_id" required
                                    class="lux-select w-full bg-zinc-900 border {{ $errors->has('vehicle_id') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                    @foreach($vehicles as $v)
                                        <option value="{{ $v->id }}" @selected((string) $initialVehicleId === (string) $v->id)>
                                            {{ $v->title }} — {{ number_format($v->selling_price, 0, ',', '.') }} VNĐ
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="tdShowroomSelect" class="block text-xs font-semibold text-zinc-300 mb-1.5">Showroom Tiếp Đón *</label>
                                <select id="tdShowroomSelect" name="showroom_id" required
                                    class="lux-select w-full bg-zinc-900 border {{ $errors->has('showroom_id') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                    @foreach($showrooms as $sr)
                                        <option value="{{ $sr->id }}" @selected((string) old('showroom_id', $selectedVehicle->showroom_id ?? '') === (string) $sr->id)>
                                            {{ $sr->name }} ({{ $sr->city }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('showroom_id')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Phần 2: Chọn ngày và khung giờ lái thử -->
                    <div class="space-y-4">
                        <div class="td-section-head">
                            <span class="td-section-num">2</span>
                            <h3 class="text-sm font-bold text-amber-400 uppercase tracking-wider flex items-center gap-2">
                                <i class="fa-solid fa-calendar-days"></i> Thời Gian Lái Thử
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="tdPreferredDate" class="block text-xs font-semibold text-zinc-300 mb-1.5">Ngày Trải Nghiệm Dự Kiến *</label>
                                <input type="date" id="tdPreferredDate" name="preferred_date" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date', date('Y-m-d', strtotime('+1 day'))) }}" required
                                    class="lux-input w-full bg-zinc-900 border {{ $errors->has('preferred_date') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                @error('preferred_date')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="tdTimeSlot" class="block text-xs font-semibold text-zinc-300 mb-1.5">Khung Giờ Thuận Tiện *</label>
                                @php $selectedSlot = old('time_slot', '14:00 - 15:30'); @endphp
                                <select id="tdTimeSlot" name="time_slot" required
                                    class="lux-select w-full bg-zinc-900 border {{ $errors->has('time_slot') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                    <option value="09:00 - 10:30" @selected($selectedSlot === '09:00 - 10:30')>09:00 - 10:30 (Sáng)</option>
                                    <option value="10:30 - 12:00" @selected($selectedSlot === '10:30 - 12:00')>10:30 - 12:00 (Trưa)</option>
                                    <option value="14:00 - 15:30" @selected($selectedSlot === '14:00 - 15:30')>14:00 - 15:30 (Chiều)</option>
                                    <option value="15:30 - 17:00" @selected($selectedSlot === '15:30 - 17:00')>15:30 - 17:00 (Chiều muộn)</option>
                                    <option value="17:00 - 18:30" @selected($selectedSlot === '17:00 - 18:30')>17:00 - 18:30 (Hoàng hôn VIP)</option>
                                </select>
                                @error('time_slot')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Phần 3: Thông tin người lái thử -->
                    <div class="space-y-4">
                        <div class="td-section-head">
                            <span class="td-section-num">3</span>
                            <h3 class="text-sm font-bold text-amber-400 uppercase tracking-wider flex items-center gap-2">
                                <i class="fa-solid fa-id-card"></i> Thông Tin Khách Hàng Lái Thử
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="tdCustomerName" class="block text-xs font-semibold text-zinc-300 mb-1.5">Họ và tên quý khách *</label>
                                <input type="text" id="tdCustomerName" name="customer_name" value="{{ old('customer_name', auth()->user()->full_name ?? '') }}" required
                                    placeholder="Nhập họ và tên đầy đủ"
                                    class="lux-input w-full bg-zinc-900 border {{ $errors->has('customer_name') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                @error('customer_name')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="tdPhone" class="block text-xs font-semibold text-zinc-300 mb-1.5">Số điện thoại liên hệ *</label>
                                <input type="tel" id="tdPhone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required
                                    placeholder="0909 888 999"
                                    class="lux-input w-full bg-zinc-900 border {{ $errors->has('phone') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                @error('phone')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="tdEmail" class="block text-xs font-semibold text-zinc-300 mb-1.5">Email nhận xác nhận</label>
                                <input type="email" id="tdEmail" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                                    placeholder="email@domain.com"
                                    class="lux-input w-full bg-zinc-900 border {{ $errors->has('email') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                @error('email')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>

                            <div>
                                <label for="tdLicense" class="block text-xs font-semibold text-zinc-300 mb-1.5">Số Giấy Phép Lái Xe (Hạng B1/B2) *</label>
                                <input type="text" id="tdLicense" name="driver_license_number" value="{{ old('driver_license_number') }}" placeholder="Ví dụ: B2-790182910" required
                                    class="lux-input w-full bg-zinc-900 border {{ $errors->has('driver_license_number') ? 'border-rose-500' : 'border-zinc-700' }} rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500">
                                @error('driver_license_number')
                                    <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="tdNotes" class="block text-xs font-semibold text-zinc-300 mb-1.5">Ghi chú hoặc yêu cầu cung đường trải nghiệm</label>
                            <textarea id="tdNotes" name="notes" rows="3" placeholder="Ví dụ: Muốn thử chế độ Sport Plus trên cao tốc, mang xe đến khu đô thị Sala..."
                                class="lux-textarea">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="td-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></p>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="lux-btn-gold gold-gradient-bg w-full py-4 rounded-2xl text-sm font-bold shadow-xl active:scale-95 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Xác Nhận Đặt Lịch Lái Thử VIP</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Cột phải: Thẻ xem trước mẫu xe & đặc quyền trải nghiệm (4 cột) -->
        <div class="lg:col-span-4 space-y-6">
            <div class="lux-glass-gold glass-card-gold p-6 rounded-3xl lg:sticky lg:top-28 space-y-5 shadow-2xl" data-lux-card>
                @if($previewVehicle)
                    <div class="td-preview-img-wrap lux-stage-frame">
                        <img id="tdPreviewImage" src="{{ $previewVehicle->thumbnail_url }}" alt="{{ $previewVehicle->title }}" class="w-full h-44 object-cover">
                    </div>

                    <div class="space-y-1.5">
                        <span id="tdPreviewBrand" class="lux-badge-gold inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">
                            {{ $previewVehicle->variant->model->brand->name ?? 'AutoLux' }}
                        </span>
                        <h3 id="tdPreviewTitle" class="font-editorial text-xl font-bold text-white leading-snug">
                            {{ $previewVehicle->title }}
                        </h3>
                        <p id="tdPreviewPrice" class="text-lg font-black lux-text-foil lux-tabular">
                            {{ number_format($previewVehicle->selling_price, 0, ',', '.') }} VNĐ
                        </p>
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-car-side text-lg"></i>
                        </div>
                        <h3 class="font-editorial text-xl font-bold text-white">Trải Nghiệm Thượng Lưu</h3>
                    </div>
                @endif

                <div class="lux-divider"></div>

                <!-- Lưu ý và điều khoản khi lái thử -->
                <div class="td-notice-box p-4 rounded-2xl text-[11px] text-zinc-300 space-y-2.5 leading-relaxed">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-amber-400">Cam Kết Dịch Vụ AutoLux</p>
                    <p class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-amber-400 mt-0.5 flex-shrink-0"></i>
                        <span>Quý khách vui lòng xuất trình GPLX bản gốc (Hạng B1/B2) khi nhận bàn giao vô lăng.</span>
                    </p>
                    <p class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-amber-400 mt-0.5 flex-shrink-0"></i>
                        <span>100% xe lái thử được trang bị bảo hiểm trách nhiệm dân sự &amp; vật chất toàn diện.</span>
                    </p>
                    <p class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-amber-400 mt-0.5 flex-shrink-0"></i>
                        <span>Chuyên viên sản phẩm 1:1 đồng hành tư vấn chế độ lái &amp; tiện nghi cá nhân hóa.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const previewMap = @json($vehiclePreviewMap);
    const selectEl = document.getElementById('tdVehicleSelect');
    const showroomEl = document.getElementById('tdShowroomSelect');
    if (!selectEl) return;

    selectEl.addEventListener('change', function () {
        const item = previewMap[this.value];
        if (!item) return;
        const img = document.getElementById('tdPreviewImage');
        const brand = document.getElementById('tdPreviewBrand');
        const title = document.getElementById('tdPreviewTitle');
        const price = document.getElementById('tdPreviewPrice');
        if (img && item.image) {
            img.src = item.image;
            img.alt = item.title;
        }
        if (brand) brand.textContent = item.brand;
        if (title) title.textContent = item.title;
        if (price) price.textContent = item.price;
        if (showroomEl && item.showroom_id) {
            const matching = showroomEl.querySelector(`option[value="${item.showroom_id}"]`);
            if (matching) showroomEl.value = String(item.showroom_id);
        }
    });
})();
</script>
@endpush
