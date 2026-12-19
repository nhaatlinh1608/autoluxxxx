@extends('layouts.app')

@section('title', 'Liên Hệ Tư Vấn – AutoLux')

@section('content')
{{-- 1. Banner tiêu đề trang Liên hệ tư vấn --}}
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Đường dẫn điều hướng Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">Liên Hệ Tư Vấn</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <span class="lux-eyebrow">Hỗ Trợ Khách Hàng</span>
                <h1 class="text-3xl sm:text-4xl font-black font-heading text-white mt-2 leading-tight">
                    Liên Hệ Tư Vấn
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 max-w-2xl leading-relaxed">
                    Gửi yêu cầu báo giá lăn bánh, tư vấn mua xe trả góp hoặc đặt lịch xem xe tại chi nhánh showroom — nhân viên AutoLux sẽ phản hồi trong thời gian sớm nhất.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('test-drive.create') }}" class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-amber-400"></i>
                    <span>Đặt Lịch Lái Thử</span>
                </a>
                <a href="{{ route('showrooms.index') }}" class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-building text-amber-400"></i>
                    <span>Chi Nhánh Showroom</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 2. Bố cục 2 cột: Form gửi yêu cầu tư vấn AJAX (trái) & Danh bạ Showroom/Hotline (phải) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {{-- Cột trái: Biểu mẫu liên hệ tích hợp jQuery AJAX (data-ajax-consultation) --}}
        <div class="lg:col-span-7" data-reveal>
            <div class="lux-glass-gold p-6 sm:p-8 rounded-2xl space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-white/10">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/40 text-amber-400 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-paper-plane text-base"></i>
                    </div>
                    <div>
                        <span class="lux-eyebrow">Gửi Yêu Cầu Trực Tuyến</span>
                        <h2 class="text-xl font-extrabold font-heading text-white mt-0.5">Đăng Ký Nhận Tư Vấn Mua Xe</h2>
                    </div>
                </div>

                {{-- Form gửi dữ liệu qua POST /consultation bằng jQuery AJAX (vẫn hoạt động chuẩn nếu submit thường) --}}
                <form method="POST" action="{{ route('consultation.store') }}" data-ajax-consultation class="space-y-5 text-xs">
                    @csrf

                    {{-- Vùng hiển thị thông báo kết quả AJAX tức thì (autolux-ajax.js bật khi có phản hồi) --}}
                    <div class="lux-inline-feedback hidden" data-ajax-feedback role="status" aria-live="polite"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contactFullName" class="block text-zinc-300 font-semibold mb-1.5">Họ và tên *</label>
                            <input type="text"
                                   id="contactFullName"
                                   name="full_name"
                                   value="{{ old('full_name', auth()->user()->full_name ?? '') }}"
                                   required
                                   maxlength="150"
                                   placeholder="Nguyễn Văn A"
                                   class="lux-input">
                            @error('full_name')
                                <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contactPhone" class="block text-zinc-300 font-semibold mb-1.5">Số điện thoại liên hệ *</label>
                            <input type="tel"
                                   id="contactPhone"
                                   name="phone"
                                   value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                   required
                                   maxlength="20"
                                   placeholder="0909 888 999"
                                   class="lux-input">
                            @error('phone')
                                <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contactEmail" class="block text-zinc-300 font-semibold mb-1.5">Địa chỉ Email</label>
                            <input type="email"
                                   id="contactEmail"
                                   name="email"
                                   value="{{ old('email', auth()->user()->email ?? '') }}"
                                   maxlength="150"
                                   placeholder="khachhang@email.com"
                                   class="lux-input">
                            @error('email')
                                <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contactPreferred" class="block text-zinc-300 font-semibold mb-1.5">Hình thức liên hệ *</label>
                            <select id="contactPreferred" name="preferred_contact" required class="lux-select">
                                <option value="PHONE" {{ old('preferred_contact', 'PHONE') === 'PHONE' ? 'selected' : '' }}>Gọi điện thoại</option>
                                <option value="ZALO" {{ old('preferred_contact') === 'ZALO' ? 'selected' : '' }}>Nhắn Zalo</option>
                                <option value="EMAIL" {{ old('preferred_contact') === 'EMAIL' ? 'selected' : '' }}>Gửi báo giá qua Email</option>
                            </select>
                            @error('preferred_contact')
                                <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Tùy chọn chi nhánh showroom gần khách hàng --}}
                        <div>
                            <label for="contactShowroom" class="block text-zinc-300 font-semibold mb-1.5">Chi nhánh showroom</label>
                            <select id="contactShowroom" name="showroom_id" class="lux-select">
                                <option value="">Chọn chi nhánh gần nhất</option>
                                @foreach($showrooms as $sr)
                                    <option value="{{ $sr->id }}" {{ (string) old('showroom_id') === (string) $sr->id ? 'selected' : '' }}>
                                        {{ $sr->name }} ({{ $sr->city }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tùy chọn mẫu xe khách hàng đang quan tâm --}}
                        <div>
                            <label for="contactVehicle" class="block text-zinc-300 font-semibold mb-1.5">Mẫu xe quan tâm (tuỳ chọn)</label>
                            <select id="contactVehicle" name="vehicle_id" class="lux-select">
                                <option value="">Chưa chọn mẫu xe cụ thể</option>
                                @foreach($vehicles as $veh)
                                    <option value="{{ $veh->id }}" {{ (string) old('vehicle_id') === (string) $veh->id ? 'selected' : '' }}>
                                        {{ $veh->title }} – {{ number_format($veh->selling_price, 0, ',', '.') }} VNĐ
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="contactNotes" class="block text-zinc-300 font-semibold mb-1.5">Nội dung yêu cầu chi tiết</label>
                        <textarea id="contactNotes"
                                  name="customer_notes"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Ví dụ: Tôi muốn nhận bảng tính chi phí lăn bánh tại Đà Nẵng, tư vấn thủ tục mua xe trả góp..."
                                  class="lux-textarea">{{ old('customer_notes') }}</textarea>
                        @error('customer_notes')
                            <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <p class="text-[11px] text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-lock text-amber-400"></i>
                            <span>Thông tin liên hệ được bảo mật theo chính sách của AutoLux.</span>
                        </p>
                        <button type="submit" class="lux-btn-gold px-8 py-3.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 shrink-0">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Gửi Yêu Cầu Tư Vấn</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cột phải: Thông tin tổng đài và danh bạ nhanh các chi nhánh Showroom --}}
        <div class="lg:col-span-5 space-y-6" data-reveal>
            {{-- Thẻ thông tin liên hệ trực tiếp --}}
            <div class="lux-glass p-6 rounded-2xl space-y-4">
                <span class="lux-eyebrow">Thông Tin Liên Hệ</span>
                <h3 class="text-lg font-extrabold font-heading text-white">Kênh Hỗ Trợ Trực Tiếp</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3 pt-1">
                    <div class="lux-spec-tile p-4 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone-volume"></i>
                        </span>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-zinc-400">Hotline Tư Vấn</span>
                            <strong class="text-sm font-black lux-text-foil lux-tabular">1900 6868 88</strong>
                        </div>
                    </div>

                    <div class="lux-spec-tile p-4 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-envelope-open-text"></i>
                        </span>
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase tracking-wider text-zinc-400">Email Hỗ Trợ</span>
                            <strong class="text-xs font-bold text-white truncate block">contact@autolux.vn</strong>
                        </div>
                    </div>

                    <div class="lux-spec-tile p-4 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-clock"></i>
                        </span>
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-zinc-400">Giờ Làm Việc</span>
                            <strong class="text-xs font-bold text-white">08:00 – 20:00 (Thứ 2 – Chủ Nhật)</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Danh bạ nhanh các chi nhánh Showroom toàn quốc --}}
            <div class="lux-glass p-6 rounded-2xl space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold font-heading text-white">Chi Nhánh Showroom</h3>
                    <a href="{{ route('showrooms.index') }}" class="text-xs font-bold text-amber-400 hover:text-amber-300">
                        Xem chi tiết →
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($showrooms as $sr)
                        <div class="lux-spec-tile p-4 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <strong class="text-white font-bold">{{ $sr->name }}</strong>
                                <span class="lux-badge-gold text-[10px]">{{ $sr->city }}</span>
                            </div>
                            <p class="text-zinc-400 leading-relaxed">
                                <i class="fa-solid fa-location-dot text-amber-400 mr-1.5"></i>{{ $sr->address }}
                            </p>
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-zinc-400">
                                <span class="lux-tabular">
                                    <i class="fa-solid fa-phone text-amber-400 mr-1"></i>{{ $sr->phone }}
                                </span>
                                <span>
                                    <i class="fa-regular fa-clock text-amber-400 mr-1"></i>{{ $sr->opening_time ?? '08:00' }} – {{ $sr->closing_time ?? '20:00' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
