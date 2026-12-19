@extends('layouts.app')

@section('title', 'Hệ Thống Chi Nhánh Showroom – AutoLux')

@push('styles')
<style>
    /* Lớp phủ tương phản ảnh showroom giúp nhãn luôn rõ nét ở cả Dark & Light */
    .sr-media-scrim {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.34) 0%, rgba(15, 23, 42, 0.04) 48%, rgba(15, 23, 42, 0.76) 100%);
    }
    .sr-photo-gold {
        background: #F59E0B !important;
        color: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
    }
    .sr-photo-pill {
        background: rgba(15, 23, 42, 0.84) !important;
        color: #F8FAFC !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
    }
</style>
@endpush

@section('content')
{{-- Ánh xạ mã showroom sang ảnh thực tế trong public/uploads/showrooms/ --}}
@php
    $showroomPhotoMap = [
        'SR-HCM-01' => 'uploads/showrooms/showroom-hcm.jpg',
        'SR-HN-01' => 'uploads/showrooms/showroom-hn.jpg',
        'SR-DN-01' => 'uploads/showrooms/showroom-dn.jpg',
    ];
    $currentCity = $selectedCity ?? request('city', '');
@endphp

{{-- 1. Banner tiêu đề trang Hệ thống Chi nhánh Showroom --}}
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Điều hướng Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">Chi Nhánh Showroom</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <span class="lux-eyebrow">Địa Điểm Trưng Bày</span>
                <h1 class="text-3xl sm:text-4xl font-black font-heading text-white mt-2 leading-tight">
                    Hệ Thống Chi Nhánh Showroom
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 max-w-2xl leading-relaxed">
                    Tra cứu nhanh địa chỉ các chi nhánh showroom AutoLux theo thành phố, xem số lượng mẫu xe đang có sẵn và đặt lịch xem xe trực tiếp.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <span class="lux-badge-gold lux-tabular px-4 py-2 text-xs">
                    <i class="fa-solid fa-building"></i>
                    <span><strong id="showroomResultCount">{{ $showrooms->count() }}</strong> Chi Nhánh Hoạt Động</span>
                </span>
                <a href="{{ route('contact') }}" class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-headset text-amber-400"></i>
                    <span>Liên Hệ Tư Vấn</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 2. Khu vực thanh lọc thành phố bằng jQuery AJAX (hỗ trợ fallback link GET khi tắt JS) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="lux-filter-dock lux-glass-gold p-5 sm:p-6 rounded-2xl mb-10" data-reveal>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="lux-eyebrow">Lọc Chi Nhánh Theo Thành Phố</span>
                <p class="text-xs text-zinc-400 mt-1">Chọn khu vực để lọc nhanh danh sách showroom không cần tải lại trang.</p>
            </div>

            {{-- Các nút chip lọc thành phố gắn hook data-showroom-city-filter và data-city cho autolux-ajax.js --}}
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('showrooms.index') }}"
                   data-showroom-city-filter=""
                   data-city=""
                   class="lux-chip {{ empty($currentCity) ? 'is-active' : '' }}">
                    <i class="fa-solid fa-globe text-[10px]"></i>
                    <span>Tất Cả Thành Phố</span>
                </a>
                @foreach($cities as $city)
                    <a href="{{ route('showrooms.index', ['city' => $city]) }}"
                       data-showroom-city-filter="{{ $city }}"
                       data-city="{{ $city }}"
                       class="lux-chip {{ $currentCity === $city ? 'is-active' : '' }}">
                        <i class="fa-solid fa-location-dot text-[10px]"></i>
                        <span>{{ $city }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 3. Lưới hiển thị các chi nhánh Showroom (#showroomGrid được cập nhật động qua jQuery AJAX) --}}
    @if($showrooms->isEmpty())
        <div id="showroomGrid" class="lux-empty-state max-w-xl mx-auto">
            <div class="w-16 h-16 rounded-full bg-amber-500/15 border border-amber-500/30 flex items-center justify-center mx-auto mb-4 text-amber-400">
                <i class="fa-solid fa-building text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold font-heading text-white">Chưa có chi nhánh showroom tại khu vực này</h3>
            <p class="text-xs sm:text-base text-zinc-400 mt-2 leading-relaxed">
                Vui lòng xem toàn bộ danh sách chi nhánh AutoLux hoặc liên hệ hotline để được hỗ trợ đặt lịch xem xe.
            </p>
            <a href="{{ route('showrooms.index') }}" class="lux-btn-gold inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-full text-xs font-bold">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Xem Tất Cả Showroom</span>
            </a>
        </div>
    @else
        <div id="showroomGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-group>
            @foreach($showrooms as $sr)
                @php
                    $showroomImg = asset($showroomPhotoMap[$sr->code] ?? 'uploads/showrooms/showroom-hcm.jpg');
                    $availableVehicles = (int) ($sr->vehicles_count ?? 0);
                @endphp
                {{-- Thẻ chi nhánh showroom với đầy đủ địa chỉ, giờ mở cửa và số xe hiện có --}}
                <div data-reveal-item
                     class="lux-glass-gold rounded-2xl overflow-hidden group flex flex-col justify-between">
                    <div>
                        <div class="lux-stage-frame h-52 bg-zinc-900 overflow-hidden relative">
                            <img src="{{ $showroomImg }}"
                                 alt="{{ $sr->name }}"
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 sr-media-scrim pointer-events-none"></div>

                            <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 z-10">
                                <span class="sr-photo-gold px-3 py-1 rounded-full text-[10px] font-bold">
                                    {{ $sr->city }}
                                </span>
                                <span class="sr-photo-pill px-3 py-1 rounded-full text-[10px] font-bold lux-tabular">
                                    <i class="fa-solid fa-car-side text-amber-400 mr-1"></i>
                                    {{ $availableVehicles }} Xe Sẵn Có
                                </span>
                            </div>

                            <div class="absolute bottom-3 left-3 z-10">
                                <span class="sr-photo-pill px-2.5 py-1 rounded-full text-[10px] font-mono font-bold">
                                    {{ $sr->code }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 space-y-3">
                            <h2 class="text-lg font-extrabold font-heading text-white group-hover:text-amber-400 transition-colors">
                                {{ $sr->name }}
                            </h2>

                            <div class="space-y-2.5 text-xs text-zinc-400 pt-1">
                                <p class="flex items-start gap-2.5 leading-relaxed">
                                    <i class="fa-solid fa-location-dot text-amber-400 mt-0.5 shrink-0"></i>
                                    <span>{{ $sr->address }}</span>
                                </p>
                                <p class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-phone text-amber-400 shrink-0"></i>
                                    <span>Hotline: <strong class="text-white lux-tabular">{{ $sr->phone }}</strong></span>
                                </p>
                                @if(!empty($sr->email))
                                    <p class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-envelope text-amber-400 shrink-0"></i>
                                        <span class="truncate">{{ $sr->email }}</span>
                                    </p>
                                @endif
                                <p class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-clock text-amber-400 shrink-0"></i>
                                    <span>Giờ mở cửa: {{ $sr->opening_time ?? '08:00' }} – {{ $sr->closing_time ?? '20:00' }} hàng ngày</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Cụm nút xem xe tại showroom và đặt lịch lái thử --}}
                    <div class="p-6 pt-0 flex gap-2.5">
                        <a href="{{ route('vehicles.index', ['showroom_id' => $sr->id]) }}"
                           class="lux-btn-gold flex-grow py-2.5 px-4 rounded-xl text-xs font-bold text-center inline-flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-car-side text-[11px]"></i>
                            <span>Xem Xe Tại Showroom</span>
                        </a>
                        <a href="{{ route('test-drive.create') }}"
                           class="lux-btn-crystal py-2.5 px-3.5 rounded-xl text-xs font-semibold text-center text-white inline-flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-calendar-check text-amber-400 text-[11px]"></i>
                            <span>Lái Thử</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
