@extends('layouts.app')

@section('title', $vehicle->title . ' – AutoLux')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        /* Kiểu hiển thị dải ảnh thu nhỏ đang được chọn */
        .vehicle-thumbs-swiper .swiper-slide {
            opacity: 0.55;
            transition: opacity 0.2s ease, border-color 0.2s ease;
        }
        .vehicle-thumbs-swiper .swiper-slide:hover {
            opacity: 0.9;
        }
        .vehicle-thumbs-swiper .swiper-slide-thumb-active {
            opacity: 1;
            border-color: #F59E0B !important;
        }
        .show-stage-scrim {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.36) 0%, rgba(15, 23, 42, 0.02) 34%, rgba(15, 23, 42, 0.02) 72%, rgba(15, 23, 42, 0.60) 100%);
        }
        .show-photo-pill {
            background: rgba(15, 23, 42, 0.84) !important;
            color: #F8FAFC !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
        }
        .show-photo-gold {
            background: #F59E0B !important;
            color: #111827 !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
        }
        .show-stage-control {
            background: rgba(15, 23, 42, 0.80) !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(255, 255, 255, 0.20) !important;
        }
        .show-stage-control:hover {
            border-color: #F59E0B !important;
            color: #F59E0B !important;
        }
        .show-stage-control.is-rotating-active {
            background: #F59E0B !important;
            color: #111827 !important;
            border-color: #D97706 !important;
        }
        #vehicleStageContainer {
            user-select: none;
            -webkit-user-select: none;
        }
        .show-stage-arrow {
            top: 50%;
            transform: translateY(-50%);
        }
        .show-thumb-slide {
            width: 6rem !important;
        }
    </style>
@endpush

@section('content')
{{-- Ánh xạ mã enum nhiên liệu, trạng thái xe sang tiếng Việt dễ đọc và kiểm tra trạng thái yêu thích --}}
@php
    $fuelLabels = [
        'GASOLINE' => 'Động cơ Xăng',
        'MILD_HYBRID' => 'Mild-Hybrid',
        'PLUG_IN_HYBRID' => 'Plug-in Hybrid',
        'PLUGIN_HYBRID' => 'Plug-in Hybrid',
        'HYBRID' => 'Hybrid',
        'ELECTRIC' => 'Thuần Điện',
        'DIESEL' => 'Diesel',
    ];
    $rawFuel = strtoupper((string) ($vehicle->variant->fuel_type ?? 'GASOLINE'));
    $fuelLabel = $fuelLabels[$rawFuel] ?? 'Động cơ Xăng';

    $statusMetaMap = [
        'AVAILABLE' => ['label' => 'Sẵn Sàng Giao Ngay', 'badge' => 'lux-badge-emerald'],
        'RESERVED' => ['label' => 'Đã Đặt Cọc', 'badge' => 'lux-badge-sapphire'],
        'IN_TRANSIT' => ['label' => 'Đang Về Showroom', 'badge' => 'lux-badge-platinum'],
        'MAINTENANCE' => ['label' => 'Đang Bảo Dưỡng', 'badge' => 'lux-badge-platinum'],
        'SOLD' => ['label' => 'Đã Bán', 'badge' => 'lux-badge-ruby'],
    ];
    $statusMeta = $statusMetaMap[$vehicle->status] ?? ['label' => $vehicle->status, 'badge' => 'lux-badge-gold'];
    $galleryCount = max(1, $vehicle->images->count());
    $isFavorited = auth()->check()
        ? \App\Models\Favorite::where('user_id', auth()->id())->where('vehicle_id', $vehicle->id)->exists()
        : false;
@endphp

{{-- 1. Thanh tiêu đề xe & đường dẫn điều hướng Breadcrumb --}}
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <a href="{{ route('vehicles.index') }}" class="hover:text-amber-400 transition-colors">Danh Mục Xe</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <a href="{{ route('vehicles.index', ['brand' => $vehicle->variant->model->brand->slug]) }}"
               class="hover:text-amber-400 transition-colors">{{ $vehicle->variant->model->brand->name }}</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium truncate">{{ $vehicle->variant->model->name }} {{ $vehicle->variant->variant_name }}</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <div class="flex flex-wrap items-center gap-2.5 mb-2">
                    <span class="lux-eyebrow">{{ $vehicle->variant->model->brand->name }} • {{ $vehicle->stock_code }}</span>
                    <span class="{{ $statusMeta['badge'] }}">{{ $statusMeta['label'] }}</span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-black font-heading text-white leading-tight">
                    {{ $vehicle->title }}
                </h1>
                <p class="text-xs text-zinc-400 mt-2 flex flex-wrap items-center gap-3">
                    <span><i class="fa-solid fa-palette text-amber-400 mr-1"></i> {{ $vehicle->exterior_color }}</span>
                    <span>•</span>
                    <span class="lux-tabular"><i class="fa-solid fa-gauge text-amber-400 mr-1"></i> {{ number_format($vehicle->mileage) }} km</span>
                    <span>•</span>
                    <span><i class="fa-solid fa-location-dot text-amber-400 mr-1"></i> {{ $vehicle->showroom->name ?? 'Chi Nhánh Showroom' }}</span>
                </p>
            </div>

            {{-- Cụm thao tác nhanh: Lưu yêu thích AJAX (data-ajax-favorite) & Thêm vào bảng so sánh --}}
            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    <form action="{{ route('favorites.toggle') }}" method="POST" data-ajax-favorite>
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                        <button type="submit"
                                aria-pressed="{{ $isFavorited ? 'true' : 'false' }}"
                                class="lux-btn-crystal px-4 py-2.5 rounded-full text-xs font-semibold inline-flex items-center gap-2 {{ $isFavorited ? 'text-rose-500' : '' }}">
                            <i class="fa-{{ $isFavorited ? 'solid' : 'regular' }} fa-heart {{ $isFavorited ? 'text-rose-500' : 'text-amber-400' }}"></i>
                            <span data-favorite-label>{{ $isFavorited ? 'Đã Yêu Thích' : 'Lưu Yêu Thích' }}</span>
                        </button>
                    </form>
                @endauth
                <button type="button"
                        onclick="addToCompare({{ $vehicle->id }})"
                        class="lux-btn-crystal px-4 py-2.5 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-code-compare text-amber-400"></i>
                    <span>So Sánh Xe</span>
                </button>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {{-- 2. Cột trái: Thư viện ảnh, video, mô tả, thông số, khuyến mãi & dự toán trả góp --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Khung trình chiếu ảnh xe sử dụng thư viện Swiper --}}
            <div class="lux-stage-frame relative group">
                <div id="vehicleStageContainer" class="h-96 sm:h-[480px] bg-zinc-950 relative">
                    <div id="vehicleMainSwiper" class="swiper w-full h-full">
                        <div class="swiper-wrapper">
                            @if($vehicle->images->isNotEmpty())
                                @foreach($vehicle->images as $img)
                                    <div class="swiper-slide w-full h-full">
                                        <img src="{{ $img->url }}" alt="{{ $vehicle->title }}"
                                             class="vehicle-stage-img w-full h-full object-cover object-center transition-transform duration-300">
                                    </div>
                                @endforeach
                            @else
                                <div class="swiper-slide w-full h-full">
                                    <img id="mainVehicleImage" src="{{ $vehicle->thumbnail_url }}"
                                         alt="{{ $vehicle->title }}"
                                         class="vehicle-stage-img w-full h-full object-cover object-center transition-transform duration-300">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="absolute inset-0 show-stage-scrim pointer-events-none z-10"></div>

                    {{-- Nhãn trạng thái & năm sản xuất --}}
                    <div class="absolute top-4 left-4 z-20 flex flex-wrap gap-2 pointer-events-none">
                        <span class="show-photo-gold px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">
                            {{ $statusMeta['label'] }}
                        </span>
                        <span class="show-photo-pill px-3 py-1 rounded-full text-[11px] font-bold lux-tabular">
                            SX {{ $vehicle->manufacturing_year }}
                        </span>
                    </div>

                    {{-- Nút phóng to ảnh toàn màn hình (Lightbox) --}}
                    <button id="openLightboxBtn" type="button" title="Phóng to toàn màn hình"
                            class="show-stage-control absolute top-4 right-4 z-20 w-10 h-10 rounded-full flex items-center justify-center transition-all">
                        <i class="fa-solid fa-expand text-sm"></i>
                    </button>

                    @if($vehicle->images->count() > 1)
                        <button id="vehiclePrevBtn" type="button" aria-label="Ảnh trước"
                                class="show-stage-control show-stage-arrow absolute left-3 z-20 w-10 h-10 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button id="vehicleNextBtn" type="button" aria-label="Ảnh tiếp theo"
                                class="show-stage-control show-stage-arrow absolute right-3 z-20 w-10 h-10 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    @endif

                    {{-- Bộ đếm góc ảnh thực tế --}}
                    <div class="absolute bottom-4 left-4 z-20 pointer-events-none">
                        <span class="show-photo-pill px-3 py-1.5 rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5 lux-tabular">
                            <i class="fa-regular fa-images text-amber-400"></i>
                            <span>{{ $galleryCount }} góc ảnh thực tế</span>
                        </span>
                    </div>

                    {{-- Nút bật/tắt trình chiếu xoay ảnh 360° --}}
                    <button id="toggle360Btn" type="button"
                            class="show-stage-control absolute bottom-4 right-4 z-20 px-4 py-2 rounded-full text-xs font-bold flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-arrows-rotate text-amber-400"></i>
                        <span>Chế Độ Xoay 360°</span>
                    </button>
                </div>
            </div>

            {{-- Dải ảnh thu nhỏ (Thumbnail Carousel) --}}
            @if($vehicle->images->isNotEmpty())
                <div id="vehicleThumbsSwiper" class="swiper vehicle-thumbs-swiper pb-2">
                    <div class="swiper-wrapper">
                        @foreach($vehicle->images as $img)
                            <button type="button" data-gallery-image="{{ $img->url }}"
                                    class="swiper-slide show-thumb-slide h-16 rounded-xl overflow-hidden border-2 border-transparent hover:border-amber-500 flex-shrink-0 transition-all cursor-pointer">
                                <img src="{{ $img->url }}" alt="{{ $vehicle->title }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Video thực tế của xe (nếu có) --}}
            @if($vehicle->videos->isNotEmpty())
                <div class="space-y-3" data-reveal>
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold font-heading text-white flex items-center gap-2">
                            <i class="fa-solid fa-video text-amber-400"></i>
                            <span>Video Thực Tế Của Xe</span>
                        </h3>
                        <span class="lux-badge-platinum lux-tabular">{{ $vehicle->videos->count() }} video</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($vehicle->videos as $video)
                            <div class="lux-stage-frame">
                                <video controls playsinline preload="metadata" class="aspect-video w-full object-contain"
                                       aria-label="Video {{ $vehicle->title }}">
                                    <source src="{{ $video->url }}" type="{{ $video->mime_type ?: 'video/mp4' }}">
                                    Trình duyệt của bạn không hỗ trợ phát video.
                                </video>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Mô tả tổng quan & chính sách bảo hành chính hãng --}}
            <div class="lux-glass p-6 sm:p-8 rounded-2xl space-y-5" data-reveal>
                <div>
                    <span class="lux-eyebrow">Thông Tin Tổng Quan</span>
                    <h3 class="text-xl sm:text-2xl font-bold font-heading text-white mt-1.5">
                        Mô Tả &amp; Chính Sách Bảo Hành
                    </h3>
                </div>
                <p class="text-xs sm:text-base text-zinc-300 leading-relaxed">
                    {{ $vehicle->variant->description ?: 'Mẫu xe chính hãng được kiểm định đầy đủ về ngoại thất, nội thất và khả năng vận hành trước khi bàn giao tới khách hàng.' }}
                </p>
                <div class="lux-glass-gold p-5 rounded-xl space-y-2 text-xs">
                    <div class="flex items-center gap-2 text-amber-400 font-bold">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Chính Sách Bảo Hành &amp; Hậu Mãi Chính Hãng</span>
                    </div>
                    <p class="text-zinc-300 text-xs leading-relaxed">
                        Thời hạn: <strong class="text-white">{{ $vehicle->variant->warranty_period ?? '3 Năm' }}</strong> •
                        Giới hạn km: <strong class="text-white">{{ $vehicle->variant->warranty_mileage ?? 'Không giới hạn km' }}</strong>.
                        {{ $vehicle->variant->warranty_description ?? 'Hỗ trợ kiểm tra kỹ thuật định kỳ và cứu hộ khẩn cấp 24/7.' }}
                    </p>
                </div>
            </div>

            {{-- Bảng thông số kỹ thuật chi tiết của phiên bản xe --}}
            <div class="lux-glass p-6 sm:p-8 rounded-2xl space-y-6" data-reveal>
                <div>
                    <span class="lux-eyebrow">Cấu Hình Kỹ Thuật</span>
                    <h3 class="text-xl sm:text-2xl font-bold font-heading text-white mt-1.5">
                        Thông Số Kỹ Thuật Chi Tiết
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-gears text-amber-400"></i> Khối Động Cơ
                        </span>
                        <p class="font-bold text-white mt-1.5 leading-snug">{{ $vehicle->variant->engine ?? '3.0L Twin-Turbo' }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-cube text-amber-400"></i> Dung Tích Xi Lanh
                        </span>
                        <p class="font-bold text-white lux-tabular mt-1.5">{{ $vehicle->variant->engine_capacity ?? '2998 cc' }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-gauge-high text-amber-400"></i> Công Suất Cực Đại
                        </span>
                        <p class="font-black lux-text-foil lux-tabular text-sm mt-1.5">{{ $vehicle->variant->horsepower ?? 541 }} HP</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-bolt text-amber-400"></i> Mô-men Xoắn
                        </span>
                        <p class="font-bold text-white lux-tabular mt-1.5">{{ $vehicle->variant->torque ?? '650 Nm' }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-sliders text-amber-400"></i> Hộp Số
                        </span>
                        <p class="font-bold text-white mt-1.5">{{ $vehicle->variant->transmission ?? '8-Speed PDK' }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-dharmachakra text-amber-400"></i> Hệ Dẫn Động
                        </span>
                        <p class="font-bold text-white mt-1.5">{{ $vehicle->variant->drivetrain ?? 'AWD' }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-gas-pump text-amber-400"></i> Loại Nhiên Liệu
                        </span>
                        <p class="font-bold text-white mt-1.5">{{ $fuelLabel }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-couch text-amber-400"></i> Số Chỗ Ngồi
                        </span>
                        <p class="font-bold text-white lux-tabular mt-1.5">{{ $vehicle->variant->seat_count ?? 5 }} Chỗ</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-road text-amber-400"></i> Odo Thực Tế
                        </span>
                        <p class="font-bold text-white lux-tabular mt-1.5">{{ number_format($vehicle->mileage) }} km</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-brush text-amber-400"></i> Màu Ngoại Thất
                        </span>
                        <p class="font-bold text-white mt-1.5 leading-snug">{{ $vehicle->exterior_color }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-swatchbook text-amber-400"></i> Màu Nội Thất
                        </span>
                        <p class="font-bold text-white mt-1.5 leading-snug">{{ $vehicle->interior_color }}</p>
                    </div>
                    <div class="lux-spec-tile p-4">
                        <span class="text-[10px] uppercase tracking-wider text-zinc-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-fingerprint text-amber-400"></i> Số Khung (VIN)
                        </span>
                        <p class="font-mono font-bold text-amber-400 mt-1.5 truncate" title="{{ $vehicle->vin }}">{{ $vehicle->vin }}</p>
                    </div>
                </div>
            </div>

            {{-- Khối Ưu đãi & Khuyến mãi đi kèm lấy từ bảng promotions (VehicleController::show) --}}
            @if(!empty($promotions) && $promotions->count())
                <div class="lux-glass p-6 sm:p-8 rounded-2xl space-y-5" data-reveal>
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                        <div>
                            <span class="lux-eyebrow">Khuyến Mãi Áp Dụng</span>
                            <h3 class="text-xl sm:text-2xl font-bold font-heading text-white mt-1.5">
                                Ưu Đãi &amp; Quà Tặng Đi Kèm
                            </h3>
                        </div>
                        <span class="lux-badge-gold lux-tabular">{{ $promotions->count() }} Chương Trình Đang Áp Dụng</span>
                    </div>

                    <div class="space-y-4">
                        @foreach($promotions as $promo)
                            @php
                                $isPercent = strtoupper((string) $promo->discount_type) === 'PERCENTAGE';
                                $promoBadge = $isPercent
                                    ? ('Giảm ' . rtrim(rtrim(number_format((float) $promo->discount_value, 1, ',', '.'), '0'), ',') . '%')
                                    : ('Giảm ' . number_format(((float) $promo->discount_value) / 1000000, 0, ',', '.') . ' Triệu');
                            @endphp
                            <div class="lux-promo-card lux-glass-gold p-5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1.5 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="lux-badge-gold lux-tabular">{{ $promoBadge }}</span>
                                        <code class="px-2.5 py-0.5 rounded-lg bg-amber-500/15 border border-amber-500/40 font-mono text-[11px] font-black text-amber-400">
                                            {{ $promo->code }}
                                        </code>
                                        @if($promo->end_date)
                                            <span class="text-[11px] text-zinc-400 lux-tabular">HSD: {{ $promo->end_date->format('d/m/Y') }}</span>
                                        @endif
                                    </div>
                                    <h4 class="text-sm font-bold font-heading text-white">{{ $promo->title }}</h4>
                                    <p class="text-xs text-zinc-400 leading-relaxed">{{ $promo->description }}</p>
                                </div>
                                <button type="button"
                                        onclick="copyVehiclePromoCode('{{ $promo->code }}')"
                                        class="lux-btn-crystal px-4 py-2 rounded-xl text-[11px] font-bold inline-flex items-center justify-center gap-1.5 shrink-0">
                                    <i class="fa-regular fa-copy text-amber-400"></i>
                                    <span>Sao Chép Mã</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Dự toán trả góp trực tiếp theo giá niêm yết của mẫu xe --}}
            <div class="lux-glass-gold p-6 sm:p-8 rounded-2xl space-y-6" data-reveal>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <span class="lux-eyebrow">Tính Toán Trả Góp</span>
                        <h3 class="text-xl sm:text-2xl font-bold font-heading text-white mt-1.5">
                            Ước Tính Trả Góp Tham Khảo
                        </h3>
                    </div>
                    <span class="lux-badge-gold lux-tabular">Lãi suất tham khảo 7.9%/năm</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <div class="flex justify-between text-xs font-bold mb-2">
                            <span class="text-zinc-300">Tỷ lệ trả trước</span>
                            <span id="vehCalcPrepayDisplay" class="lux-text-foil lux-tabular">20%</span>
                        </div>
                        <input type="range" id="vehCalcPrepayInput" min="15" max="80" step="5" value="20" class="lux-range w-full">
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-bold mb-2">
                            <span class="text-zinc-300">Thời hạn vay</span>
                            <span id="vehCalcTermDisplay" class="lux-text-foil lux-tabular">5 Năm (60 tháng)</span>
                        </div>
                        <input type="range" id="vehCalcTermInput" min="1" max="8" step="1" value="5" class="lux-range w-full">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div class="lux-spec-tile p-4 text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-zinc-400">Góp Hàng Tháng</span>
                        <span id="vehCalcMonthly" class="block text-base font-black font-heading lux-text-foil lux-tabular mt-1">—</span>
                    </div>
                    <div class="lux-spec-tile p-4 text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-zinc-400">Cần Trả Trước</span>
                        <span id="vehCalcDown" class="block text-sm font-bold text-white lux-tabular mt-1">—</span>
                    </div>
                    <div class="lux-spec-tile p-4 text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-zinc-400">Số Tiền Vay</span>
                        <span id="vehCalcLoan" class="block text-sm font-bold text-amber-400 lux-tabular mt-1">—</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Cột phải: Giá bán, nút đặt cọc/mua xe & biểu mẫu yêu cầu tư vấn AJAX --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="lg:sticky lg:top-28 space-y-6">
                {{-- Thẻ giá niêm yết và cụm nút giao dịch chính --}}
                <div class="lux-glass-gold p-6 sm:p-8 rounded-2xl space-y-6">
                    <div>
                        <span class="lux-eyebrow">Giá Bán Niêm Yết</span>
                        <h2 class="text-3xl sm:text-4xl font-black font-heading lux-text-foil mt-2 lux-tabular">
                            {{ number_format($vehicle->selling_price, 0, ',', '.') }} VNĐ
                        </h2>
                        <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                            * Giá đã bao gồm thuế tiêu thụ đặc biệt và thuế nhập khẩu nguyên chiếc. Chưa bao gồm lệ phí trước bạ và chi phí đăng ký biển số.
                        </p>
                    </div>

                    {{-- Thông tin chi nhánh showroom đang trưng bày xe --}}
                    <div class="lux-spec-tile p-4 text-xs flex items-center justify-between gap-3">
                        <div>
                            <span class="block text-[10px] text-zinc-400 uppercase tracking-wider">Trưng bày tại</span>
                            <strong class="text-white text-sm block mt-0.5">{{ $vehicle->showroom->name ?? 'Chi Nhánh Showroom' }}</strong>
                            <p class="text-zinc-400 text-[11px] mt-0.5">
                                {{ $vehicle->showroom->city ?? 'TP. Hồ Chí Minh' }} • Mã kho: <span class="font-mono text-amber-400">{{ $vehicle->stock_code }}</span>
                            </p>
                        </div>
                        <div class="w-11 h-11 rounded-full bg-amber-500/15 border border-amber-500/40 flex items-center justify-center text-amber-400 shrink-0">
                            <i class="fa-solid fa-location-dot text-base"></i>
                        </div>
                    </div>

                    {{-- Các nút thao tác mua xe chính --}}
                    <div class="space-y-3 pt-1">
                        <a href="{{ route('reservations.create', ['vehicle_id' => $vehicle->id]) }}"
                           class="lux-btn-gold w-full py-3.5 px-5 rounded-xl text-sm font-bold flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-sm"></i>
                            <span>Đặt Cọc Giữ Xe (50 Triệu)</span>
                        </a>

                        <a href="{{ route('orders.create', ['vehicle_id' => $vehicle->id]) }}"
                           class="lux-btn-crystal w-full py-3.5 px-5 rounded-xl text-sm font-bold text-white flex items-center justify-center gap-2">
                            <i class="fa-solid fa-file-contract text-amber-400"></i>
                            <span>Lập Đơn Đặt Mua Xe</span>
                        </a>

                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <a href="{{ route('test-drive.create', ['vehicle_id' => $vehicle->id]) }}"
                               class="lux-btn-crystal py-3 px-3 rounded-xl text-xs font-semibold text-center text-white flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-calendar-check text-amber-400"></i>
                                <span>Đặt Lịch Lái Thử</span>
                            </a>

                            <button type="button"
                                    onclick="addToCompare({{ $vehicle->id }})"
                                    class="lux-btn-crystal py-3 px-3 rounded-xl text-xs font-semibold text-center text-white flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-code-compare text-amber-400"></i>
                                <span>Thêm So Sánh</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Biểu mẫu gửi yêu cầu tư vấn tích hợp jQuery AJAX (data-ajax-consultation) --}}
                <div class="lux-glass p-6 sm:p-8 rounded-2xl space-y-5" data-reveal>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/40 flex items-center justify-center text-amber-400 shrink-0">
                            <i class="fa-solid fa-headset text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold font-heading text-white">Yêu Cầu Tư Vấn &amp; Báo Giá Lăn Bánh</h4>
                            <p class="text-[11px] text-zinc-400 mt-0.5">Nhân viên showroom sẽ liên hệ hỗ trợ trong thời gian sớm nhất</p>
                        </div>
                    </div>

                    <form action="{{ route('consultation.store') }}" method="POST" data-ajax-consultation class="space-y-4">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                        <input type="hidden" name="showroom_id" value="{{ $vehicle->showroom_id }}">

                        {{-- Khung phản hồi AJAX trực tiếp ngay trong biểu mẫu --}}
                        <div class="lux-inline-feedback hidden" data-ajax-feedback role="status" aria-live="polite"></div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Họ và tên *</label>
                            <input type="text" name="full_name" value="{{ auth()->user()->full_name ?? '' }}" required
                                   placeholder="Nhập họ tên của bạn"
                                   class="lux-input">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Số điện thoại *</label>
                                <input type="tel" name="phone" value="{{ auth()->user()->phone ?? '' }}" required
                                       placeholder="09xx xxx xxx"
                                       class="lux-input">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Hình thức liên hệ</label>
                                <select name="preferred_contact" class="lux-select">
                                    <option value="PHONE">Gọi điện thoại</option>
                                    <option value="ZALO">Nhắn Zalo</option>
                                    <option value="EMAIL">Gửi Email</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nội dung cần tư vấn</label>
                            <textarea name="customer_notes" rows="2"
                                      placeholder="Ví dụ: Cần báo giá lăn bánh tại Đà Nẵng, tư vấn gói vay trả góp..."
                                      class="lux-textarea"></textarea>
                        </div>

                        <button type="submit" class="lux-btn-gold w-full py-3.5 rounded-xl text-xs font-bold flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Gửi Yêu Cầu Tư Vấn</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Danh sách các mẫu xe tương tự --}}
    @if($similarVehicles->isNotEmpty())
        <div class="mt-16 pt-4">
            <div class="lux-divider mb-10"></div>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8" data-reveal>
                <div>
                    <span class="lux-eyebrow">Gợi Ý Khác</span>
                    <h3 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                        Các Mẫu Xe Tương Tự
                    </h3>
                </div>
                <a href="{{ route('vehicles.index') }}" class="lux-btn-ghost text-xs">
                    <span>Xem toàn bộ danh mục xe</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-reveal-group>
                @foreach($similarVehicles as $sim)
                    @php
                        $simRawFuel = strtoupper((string) ($sim->variant->fuel_type ?? 'GASOLINE'));
                        $simFuelLabel = $fuelLabels[$simRawFuel] ?? 'Động cơ Xăng';
                    @endphp
                    <a href="{{ route('vehicles.show', $sim->id) }}"
                       data-reveal-item
                       class="lux-vehicle-card lux-glass rounded-2xl overflow-hidden group block">
                        <div class="h-48 bg-zinc-900 overflow-hidden relative">
                            <img src="{{ $sim->thumbnail_url }}" alt="{{ $sim->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 show-stage-scrim pointer-events-none"></div>
                            <span class="show-photo-gold absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                                {{ $sim->variant->model->brand->name ?? 'AutoLux' }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h4 class="text-sm font-extrabold font-heading text-white group-hover:text-amber-400 transition-colors line-clamp-1">
                                {{ $sim->title }}
                            </h4>
                            <p class="text-xs text-zinc-400 mt-1.5 lux-tabular">
                                Năm {{ $sim->manufacturing_year }} • {{ $sim->variant->horsepower ?? 500 }} HP • {{ $simFuelLabel }}
                            </p>
                            <p class="text-base font-black font-heading lux-text-foil mt-3 lux-tabular">
                                {{ number_format($sim->selling_price, 0, ',', '.') }} VNĐ
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- 5. Hộp phóng to ảnh xe toàn màn hình (Lightbox) --}}
<div id="vehicleLightbox" class="autolux-lightbox" role="dialog" aria-modal="true" aria-label="Xem ảnh xe phóng to">
    <button id="closeLightboxBtn" type="button" aria-label="Đóng ảnh phóng to"
            class="show-stage-control fixed top-4 right-4 w-11 h-11 rounded-full flex items-center justify-center transition-colors">
        <i class="fa-solid fa-xmark text-lg"></i>
    </button>
    <img id="lightboxImage" src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->title }}">
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        let mainSwiper = null;
        let thumbsSwiper = null;

        // 1. Khởi tạo thư viện trượt ảnh chính và dải ảnh thu nhỏ
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Swiper !== 'undefined') {
                const thumbsEl = document.getElementById('vehicleThumbsSwiper');
                if (thumbsEl) {
                    thumbsSwiper = new Swiper('#vehicleThumbsSwiper', {
                        spaceBetween: 10,
                        slidesPerView: 'auto',
                        freeMode: true,
                        watchSlidesProgress: true,
                    });
                }

                mainSwiper = new Swiper('#vehicleMainSwiper', {
                    spaceBetween: 0,
                    effect: 'fade',
                    fadeEffect: { crossFade: true },
                    speed: 350,
                    navigation: {
                        nextEl: '#vehicleNextBtn',
                        prevEl: '#vehiclePrevBtn',
                    },
                    thumbs: thumbsSwiper ? { swiper: thumbsSwiper } : undefined,
                });
            }
        });

        // Lấy thẻ ảnh đang hiển thị trên khung chính
        function getActiveVehicleImage() {
            return document.querySelector('#vehicleMainSwiper .swiper-slide-active img')
                || document.querySelector('#vehicleMainSwiper img')
                || document.getElementById('mainVehicleImage');
        }

        function changeMainImage(url) {
            const img = getActiveVehicleImage();
            if (img && !mainSwiper) img.src = url;
        }

        // Cho phép bấm trực tiếp vào ảnh thu nhỏ để chuyển ảnh
        document.querySelectorAll('[data-gallery-image]').forEach((button, idx) => {
            button.addEventListener('click', () => {
                if (mainSwiper) {
                    mainSwiper.slideTo(idx);
                } else {
                    changeMainImage(button.dataset.galleryImage);
                }
            });
        });

        // 2. Điều khiển hộp phóng to ảnh toàn màn hình (Lightbox)
        const lightbox = document.getElementById('vehicleLightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const openLightboxBtn = document.getElementById('openLightboxBtn');
        const closeLightboxBtn = document.getElementById('closeLightboxBtn');

        function openLightbox() {
            const activeImg = getActiveVehicleImage();
            if (activeImg && lightboxImage && lightbox) {
                lightboxImage.src = activeImg.src;
                lightbox.classList.add('is-open');
            }
        }

        function closeLightbox() {
            if (lightbox) lightbox.classList.remove('is-open');
        }

        openLightboxBtn?.addEventListener('click', openLightbox);
        closeLightboxBtn?.addEventListener('click', closeLightbox);
        lightbox?.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLightbox();
        });

        // 3. Chế độ trình chiếu ảnh xoay vòng 360°
        let isRotating = false;
        let rotateInterval = null;
        const toggle360Btn = document.getElementById('toggle360Btn');

        function stop360Mode() {
            isRotating = false;
            clearInterval(rotateInterval);
            if (toggle360Btn) {
                toggle360Btn.classList.remove('is-rotating-active');
                const label = toggle360Btn.querySelector('span');
                if (label) label.textContent = 'Chế Độ Xoay 360°';
            }
        }

        if (toggle360Btn) {
            toggle360Btn.addEventListener('click', () => {
                if (isRotating) {
                    stop360Mode();
                    return;
                }
                if (!mainSwiper || !mainSwiper.slides || mainSwiper.slides.length <= 1) {
                    if (window.autoluxToast) {
                        window.autoluxToast('Xe hiện chỉ có 1 góc ảnh nên không thể trình chiếu xoay vòng.', 'info');
                    }
                    return;
                }
                isRotating = true;
                toggle360Btn.classList.add('is-rotating-active');
                const label = toggle360Btn.querySelector('span');
                if (label) label.textContent = 'Đang Xoay 360° (Dừng)';

                rotateInterval = setInterval(() => {
                    const nextIndex = (mainSwiper.activeIndex + 1) % mainSwiper.slides.length;
                    mainSwiper.slideTo(nextIndex);
                }, 1200);
            });
        }

        // 4. Dự toán tài chính trực tiếp theo giá niêm yết của xe
        (function () {
            const vehiclePrice = {{ (float) $vehicle->selling_price }};
            const prepayEl = document.getElementById('vehCalcPrepayInput');
            const termEl = document.getElementById('vehCalcTermInput');
            const prepayText = document.getElementById('vehCalcPrepayDisplay');
            const termText = document.getElementById('vehCalcTermDisplay');
            const monthlyText = document.getElementById('vehCalcMonthly');
            const downText = document.getElementById('vehCalcDown');
            const loanText = document.getElementById('vehCalcLoan');
            if (!prepayEl || !termEl) return;

            const fmt = new Intl.NumberFormat('vi-VN');
            function recalc() {
                const prepayPct = parseFloat(prepayEl.value);
                const years = parseFloat(termEl.value);
                const down = (vehiclePrice * prepayPct) / 100;
                const loan = vehiclePrice - down;
                const months = years * 12;
                const monthly = Math.round((loan / months) + (loan * (0.079 / 12)));

                prepayText.textContent = prepayPct + '% (' + fmt.format(Math.round(down)) + ' VNĐ)';
                termText.textContent = years + ' Năm (' + months + ' tháng)';
                monthlyText.textContent = fmt.format(monthly) + ' VNĐ';
                downText.textContent = fmt.format(Math.round(down)) + ' VNĐ';
                loanText.textContent = fmt.format(Math.round(loan)) + ' VNĐ';
            }

            prepayEl.addEventListener('input', recalc);
            termEl.addEventListener('input', recalc);
            recalc();
        })();

        // 5. Sao chép nhanh mã ưu đãi đi kèm và thông báo qua autoluxToast
        function copyVehiclePromoCode(code) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(() => {
                    if (window.autoluxToast) {
                        window.autoluxToast('Đã sao chép mã ưu đãi ' + code + ' để áp dụng khi đặt mua xe!', 'success');
                    }
                }).catch(() => {
                    if (window.autoluxToast) {
                        window.autoluxToast('Mã ưu đãi của bạn: ' + code, 'info');
                    }
                });
            } else if (window.autoluxToast) {
                window.autoluxToast('Mã ưu đãi của bạn: ' + code, 'info');
            }
        }
    </script>
@endpush
