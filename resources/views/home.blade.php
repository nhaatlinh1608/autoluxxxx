@extends('layouts.app')

@section('title', 'AutoLux – Hệ Thống Showroom Ô Tô Chính Hãng')

@push('styles')
<style>
    /* Kiểu dáng riêng cho banner đầu trang và thẻ xe trang chủ (hỗ trợ Dark & Light) */
    .home-hero-backdrop {
        position: relative;
        min-height: 540px;
    }
    .home-hero-vignette {
        background:
            linear-gradient(95deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.72) 52%, rgba(15, 23, 42, 0.30) 100%),
            linear-gradient(180deg, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.85) 100%);
    }
    .home-kpi-pillar {
        padding: 1rem 1.15rem;
        border-radius: 0.9rem;
        background: rgba(17, 24, 39, 0.82);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }
    html.light .hero-section .home-kpi-pillar {
        background: rgba(17, 24, 39, 0.84) !important;
        border-color: rgba(255, 255, 255, 0.16) !important;
    }
    html.light .hero-section .home-kpi-label {
        color: #CBD5E1 !important;
    }
    .home-emblem-ring {
        width: 4rem;
        height: 4rem;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #182032;
        border: 1px solid rgba(245, 158, 11, 0.32);
        color: #F59E0B;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }
    .group:hover .home-emblem-ring {
        transform: translateY(-2px);
        border-color: #F59E0B;
    }
    html.light .home-emblem-ring {
        background: #FEF3C7;
        border-color: rgba(217, 119, 6, 0.35);
        color: #B45309;
    }
    .home-media-scrim {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.36) 0%, rgba(15, 23, 42, 0.04) 48%, rgba(15, 23, 42, 0.72) 100%);
    }
    .home-photo-pill {
        background: rgba(15, 23, 42, 0.84) !important;
        color: #F8FAFC !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
    }
    .home-photo-gold {
        background: #F59E0B !important;
        color: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
    }
    .home-photo-action {
        width: 2.1rem;
        height: 2.1rem;
        border-radius: 9999px;
        background: rgba(15, 23, 42, 0.82) !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: border-color 0.2s ease, color 0.2s ease;
    }
    .home-photo-action:hover {
        border-color: #F59E0B !important;
    }
    .home-vault-panel {
        background: #0F172A;
        border: 1px solid rgba(245, 158, 11, 0.32);
    }
    html.light .home-vault-panel {
        background: #FFFBEB;
        border-color: rgba(217, 119, 6, 0.32);
    }
    .home-promo-thumb {
        height: 11rem;
    }
    @media (min-width: 640px) {
        .home-promo-thumb {
            width: 11rem;
            height: auto;
        }
    }
</style>
@endpush

@section('content')
{{-- Chuẩn bị đường dẫn ảnh banner, ánh xạ nhãn tiếng Việt cho nhiên liệu, tin tức và showroom --}}
@php
    $defaultHeroImage = 'uploads/banners/hero-autolux.jpg';
    $heroImage = $homeSettings['hero_image'] ?? $defaultHeroImage;
    $heroImageUrl = str_starts_with($heroImage, 'http://') || str_starts_with($heroImage, 'https://')
        ? $heroImage
        : asset(ltrim($heroImage, '/'));

    // Chuyển các giá trị cấu hình mặc định cũ sang tiêu đề gần gũi, dễ đọc hơn
    $rawHeroBadge = trim((string) ($homeSettings['hero_badge'] ?? ''));
    $heroBadge = ($rawHeroBadge === '' || stripos($rawHeroBadge, 'PRESTIGE MOTORS') !== false)
        ? 'HỆ THỐNG SHOWROOM Ô TÔ AUTOLUX'
        : $rawHeroBadge;

    $rawTitle1 = trim((string) ($homeSettings['hero_title_line_1'] ?? ''));
    $rawTitle2 = trim((string) ($homeSettings['hero_title_line_2'] ?? ''));
    $isLegacyHeroTitle = ($rawTitle1 === '' && $rawTitle2 === '')
        || (mb_strtoupper($rawTitle1, 'UTF-8') === 'KHOẢNH KHẮC' && mb_strtoupper($rawTitle2, 'UTF-8') === 'ĐỈNH CAO DANH VỌNG');
    $heroTitleLine1 = $isLegacyHeroTitle ? 'Tìm Kiếm & Đặt Mua' : $rawTitle1;
    $heroTitleLine2 = $isLegacyHeroTitle ? 'Ô Tô Chính Hãng' : $rawTitle2;

    $rawHeroDesc = trim((string) ($homeSettings['hero_description'] ?? ''));
    $heroDescription = ($rawHeroDesc === '' || str_contains($rawHeroDesc, 'độc bản') || str_contains($rawHeroDesc, 'riêng tư'))
        ? 'Tra cứu thông tin, so sánh thông số kỹ thuật, đặt lịch lái thử và đặt cọc mua xe trực tuyến tại hệ thống showroom AutoLux.'
        : $rawHeroDesc;

    $fuelLabels = [
        'GASOLINE' => 'Động cơ Xăng',
        'MILD_HYBRID' => 'Mild-Hybrid',
        'PLUG_IN_HYBRID' => 'Plug-in Hybrid',
        'PLUGIN_HYBRID' => 'Plug-in Hybrid',
        'HYBRID' => 'Hybrid',
        'ELECTRIC' => 'Thuần Điện',
        'DIESEL' => 'Diesel',
    ];

    $articleCategoryLabels = [
        'NEWS' => 'Sự Kiện & Tin Tức',
        'REVIEW' => 'Đánh Giá Xe',
        'GUIDE' => 'Kinh Nghiệm Mua Xe',
        'PROMOTION' => 'Khuyến Mãi',
    ];

    $showroomPhotoMap = [
        'SR-HCM-01' => 'uploads/showrooms/showroom-hcm.jpg',
        'SR-HN-01' => 'uploads/showrooms/showroom-hn.jpg',
        'SR-DN-01' => 'uploads/showrooms/showroom-dn.jpg',
    ];
@endphp

{{-- 1. Banner giới thiệu chính trên trang chủ --}}
<section class="hero-section lux-hero-stage home-hero-backdrop relative flex items-center justify-center overflow-hidden bg-zinc-950">
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="{{ $heroImageUrl }}"
             alt="{{ $heroTitleLine1 }} {{ $heroTitleLine2 }}"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 home-hero-vignette"></div>
    </div>

    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 w-full">
        <div class="max-w-3xl">
            {{-- Nhãn tên hệ thống showroom --}}
            <div class="hero-reveal inline-flex items-center gap-2 px-4 py-1.5 rounded-full lux-badge-gold text-[11px] font-bold tracking-wider uppercase mb-6 max-w-full">
                <i class="fa-solid fa-car-side text-amber-400"></i>
                <span>{{ $heroBadge }}</span>
            </div>

            {{-- Tiêu đề chính ngắn gọn, rõ ràng --}}
            <h1 class="hero-reveal font-heading text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight mb-6 break-words">
                <span class="block">{{ $heroTitleLine1 }}</span>
                <span class="block lux-text-foil mt-1">{{ $heroTitleLine2 }}</span>
            </h1>

            <p class="hero-reveal text-sm sm:text-base text-zinc-300 leading-relaxed max-w-2xl mb-8">
                {{ $heroDescription }}
            </p>

            {{-- Cụm nút chuyển nhanh tới danh mục xe và đặt lịch lái thử --}}
            <div class="hero-reveal flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 sm:gap-4">
                <a href="{{ route('vehicles.index') }}"
                   class="lux-btn-gold px-8 py-3.5 rounded-full text-sm font-bold flex items-center justify-center gap-2">
                    <span>Xem Danh Mục Xe</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <a href="{{ route('test-drive.create') }}"
                   class="lux-btn-crystal px-8 py-3.5 rounded-full text-sm font-semibold text-white flex items-center justify-center gap-2">
                    <i class="fa-solid fa-calendar-check text-amber-400"></i>
                    <span>Đặt Lịch Lái Thử</span>
                </a>
            </div>

            {{-- Thống kê tổng quan lấy từ CSDL (HomeController::index) --}}
            <div class="hero-reveal grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6 mt-12 sm:mt-14 max-w-2xl">
                <div class="home-kpi-pillar">
                    <p class="text-2xl sm:text-3xl font-extrabold font-heading text-white lux-tabular"
                       data-count-to="{{ $stats['vehicles_available'] }}"
                       data-count-suffix="+">{{ $stats['vehicles_available'] }}+</p>
                    <p class="home-kpi-label text-xs text-zinc-400 mt-1">Mẫu Xe Đang Bán</p>
                </div>
                <div class="home-kpi-pillar">
                    <p class="text-2xl sm:text-3xl font-extrabold font-heading lux-text-foil lux-tabular"
                       data-count-to="{{ $stats['brands_count'] }}">{{ $stats['brands_count'] }}</p>
                    <p class="home-kpi-label text-xs text-zinc-400 mt-1">Hãng Xe Phân Phối</p>
                </div>
                <div class="home-kpi-pillar">
                    <p class="text-2xl sm:text-3xl font-extrabold font-heading text-white lux-tabular"
                       data-count-to="{{ $stats['showrooms_count'] }}">{{ $stats['showrooms_count'] }}</p>
                    <p class="home-kpi-label text-xs text-zinc-400 mt-1">Chi Nhánh Showroom</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Thanh lọc tìm kiếm nhanh xe theo hãng, nhiên liệu, tầm giá và showroom --}}
<section class="relative z-20 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
    <div class="lux-filter-dock lux-glass-gold p-5 sm:p-6 rounded-2xl shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-white/10">
            <span class="lux-eyebrow">Tìm Kiếm Xe Nhanh</span>
            <span class="text-xs text-zinc-400 flex items-center gap-1.5">
                <i class="fa-solid fa-shield-halved text-amber-400"></i>
                <span>Xe chính hãng, kiểm tra kỹ thuật đầy đủ trước khi bàn giao</span>
            </span>
        </div>

        <form action="{{ route('vehicles.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            {{-- Lọc theo hãng xe --}}
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                    <i class="fa-solid fa-car mr-1 text-amber-400"></i> Hãng Xe
                </label>
                <select name="brand" class="lux-select w-full rounded-xl px-3.5 py-2.5 text-xs">
                    <option value="">Tất cả hãng xe</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->slug }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Lọc theo loại nhiên liệu --}}
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                    <i class="fa-solid fa-gas-pump mr-1 text-amber-400"></i> Nhiên Liệu
                </label>
                <select name="fuel_type" class="lux-select w-full rounded-xl px-3.5 py-2.5 text-xs">
                    <option value="">Tất cả loại động cơ</option>
                    <option value="GASOLINE">Động cơ Xăng</option>
                    <option value="MILD_HYBRID">Mild-Hybrid 48V</option>
                    <option value="HYBRID">Hybrid</option>
                    <option value="PLUG_IN_HYBRID">Plug-in Hybrid (PHEV)</option>
                    <option value="ELECTRIC">Thuần Điện (EV)</option>
                    <option value="DIESEL">Diesel</option>
                </select>
            </div>

            {{-- Lọc theo mức giá tối đa --}}
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                    <i class="fa-solid fa-tag mr-1 text-amber-400"></i> Mức Giá Dự Kiến
                </label>
                <select name="max_price" class="lux-select w-full rounded-xl px-3.5 py-2.5 text-xs">
                    <option value="">Tất cả mức giá</option>
                    <option value="6000000000">Dưới 6 Tỷ VNĐ</option>
                    <option value="12000000000">Dưới 12 Tỷ VNĐ</option>
                    <option value="20000000000">Dưới 20 Tỷ VNĐ</option>
                    <option value="50000000000">Trên 20 Tỷ VNĐ</option>
                </select>
            </div>

            {{-- Lọc theo chi nhánh showroom --}}
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                    <i class="fa-solid fa-location-dot mr-1 text-amber-400"></i> Chi Nhánh Showroom
                </label>
                <select name="showroom_id" class="lux-select w-full rounded-xl px-3.5 py-2.5 text-xs">
                    <option value="">Tất cả chi nhánh</option>
                    @foreach($showrooms as $sr)
                        <option value="{{ $sr->id }}">{{ $sr->name }} ({{ $sr->city }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Nút gửi yêu cầu tìm kiếm --}}
            <div>
                <button type="submit" class="lux-btn-gold w-full py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Tìm Kiếm Xe</span>
                </button>
            </div>
        </form>
    </div>
</section>

{{-- 3. Dải các hãng xe phân phối chính hãng --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" data-reveal>
    <div class="text-center mb-10">
        <span class="lux-eyebrow">Danh Mục Hãng Xe</span>
        <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
            Các Hãng Xe Phân Phối
        </h2>
        <div class="lux-divider max-w-xs mx-auto mt-4"></div>
    </div>

    <div class="autolux-marquee">
        <div class="autolux-marquee-track">
            @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                @foreach($brands as $brand)
                    @php
                        $slugKey = strtolower($brand->slug ?? '');
                        $nameKey = strtolower($brand->name ?? '');
                        $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $brand->name), 0, 2) ?: 'AL');
                    @endphp
                    <a href="{{ route('vehicles.index', ['brand' => $brand->slug]) }}"
                       @if($loopCopy === 1) aria-hidden="true" tabindex="-1" @endif
                       class="lux-marque-pill w-48 sm:w-52 shrink-0 p-5 rounded-2xl flex flex-col items-center justify-center text-center group">
                        <div class="home-emblem-ring mb-3">
                            @if(str_contains($slugKey, 'porsche') || str_contains($nameKey, 'porsche'))
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <path d="M11 8.5H37V22.5C37 31.8 30.8 37.8 24 41C17.2 37.8 11 31.8 11 22.5V8.5Z" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="M11 15H37M24 15V40.5M11 24.5H37" stroke="currentColor" stroke-width="1.15" stroke-opacity="0.72"/>
                                    <path d="M19.5 21.5L24 18L28.5 21.5L26.5 29.5H21.5L19.5 21.5Z" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.2"/>
                                    <path d="M15.5 11.75H32.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                                </svg>
                            @elseif(str_contains($slugKey, 'maybach') || str_contains($nameKey, 'maybach'))
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <path d="M24 7C33.2 12.2 38.5 21.5 36.5 34.5C29.5 39 18.5 39 11.5 34.5C9.5 21.5 14.8 12.2 24 7Z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M16.5 30V18.5L21.5 25.5L24 22L26.5 25.5L31.5 18.5V30" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M20 31.5L24 26L28 31.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @elseif(str_contains($slugKey, 'mercedes') || str_contains($nameKey, 'mercedes') || str_contains($slugKey, 'amg'))
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <circle cx="24" cy="24" r="16.5" stroke="currentColor" stroke-width="1.5"/>
                                    <circle cx="24" cy="24" r="13.5" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.48"/>
                                    <path d="M24 9L26.1 22.3L37.4 31.5L24 26.2L10.6 31.5L21.9 22.3L24 9Z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                                </svg>
                            @elseif(str_contains($slugKey, 'bmw') || str_contains($nameKey, 'bmw'))
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <circle cx="24" cy="24" r="16.5" stroke="currentColor" stroke-width="1.6"/>
                                    <circle cx="24" cy="24" r="11.5" stroke="currentColor" stroke-width="1.2"/>
                                    <path d="M24 12.5A11.5 11.5 0 0 1 35.5 24H24V12.5Z" fill="currentColor" fill-opacity="0.28"/>
                                    <path d="M24 35.5A11.5 11.5 0 0 1 12.5 24H24V35.5Z" fill="currentColor" fill-opacity="0.28"/>
                                    <path d="M24 12.5V35.5M12.5 24H35.5" stroke="currentColor" stroke-width="1.2"/>
                                </svg>
                            @elseif(str_contains($slugKey, 'lexus') || str_contains($nameKey, 'lexus'))
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <ellipse cx="24" cy="24" rx="17.5" ry="12.5" stroke="currentColor" stroke-width="1.5"/>
                                    <ellipse cx="24" cy="24" rx="14.5" ry="9.8" stroke="currentColor" stroke-width="0.85" stroke-opacity="0.45"/>
                                    <path d="M25.5 14.5L16.5 28.5H33.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @elseif(str_contains($slugKey, 'land-rover') || str_contains($slugKey, 'range-rover') || str_contains($nameKey, 'land rover') || str_contains($nameKey, 'range rover'))
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <rect x="6.5" y="13" width="35" height="22" rx="11" stroke="currentColor" stroke-width="1.5"/>
                                    <rect x="9.5" y="16" width="29" height="16" rx="8" stroke="currentColor" stroke-width="0.9" stroke-opacity="0.5"/>
                                    <path d="M14.5 22H25.5M22.5 26H33.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                    <path d="M24 18.5L26 24L24 29.5L22 24L24 18.5Z" fill="currentColor" fill-opacity="0.32" stroke="currentColor" stroke-width="1"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                    <path d="M24 7L39 17.5V30.5L24 41L9 30.5V17.5L24 7Z" stroke="currentColor" stroke-width="1.5"/>
                                    <text x="24" y="28.5" text-anchor="middle" fill="currentColor" font-size="13" font-weight="700" font-family="sans-serif">{{ $initials }}</text>
                                </svg>
                            @endif
                        </div>
                        <h3 class="text-base font-bold font-heading text-white group-hover:text-amber-400 transition-colors">
                            {{ $brand->name }}
                        </h3>
                        <span class="text-[11px] text-zinc-400 mt-1">
                            {{ $brand->country }} • <strong class="text-amber-400 lux-tabular">{{ $brand->models_count }}</strong> Dòng Xe
                        </span>
                    </a>
                @endforeach
            @endfor
        </div>
    </div>
</section>

{{-- 4. Danh sách xe nổi bật tích hợp tab lọc bằng jQuery (Tất cả / Mới về / Xe cao cấp) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4" data-reveal>
        <div>
            <span class="lux-eyebrow">Sản Phẩm Tại Showroom</span>
            <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                Danh Sách Xe Nổi Bật
            </h2>
        </div>
        <a href="{{ route('vehicles.index') }}"
           class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-bold text-amber-400 inline-flex items-center gap-2 w-fit">
            <span>Xem Tất Cả {{ $stats['vehicles_available'] }} Mẫu Xe</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    {{-- Thanh tab chuyển đổi nhóm sản phẩm bằng jQuery (autolux-ajax.js lắng nghe [data-home-tab]) --}}
    <div class="flex flex-wrap items-center gap-2.5 mb-8" role="tablist" aria-label="Phân loại danh sách xe nổi bật" data-reveal>
        <button type="button"
                role="tab"
                aria-selected="true"
                data-home-tab="all"
                class="lux-tab-pill is-active">
            <i class="fa-solid fa-layer-group text-[10px]"></i>
            <span>Tất Cả Sẵn Có</span>
        </button>
        <button type="button"
                role="tab"
                aria-selected="false"
                data-home-tab="newest"
                class="lux-tab-pill">
            <i class="fa-solid fa-clock text-[10px]"></i>
            <span>Mới Về Showroom</span>
        </button>
        <button type="button"
                role="tab"
                aria-selected="false"
                data-home-tab="exclusive"
                class="lux-tab-pill">
            <i class="fa-solid fa-star text-[10px]"></i>
            <span>Xe Cao Cấp (Từ 10 Tỷ)</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-reveal-group>
        {{-- Vòng lặp hiển thị thẻ xe kèm thuộc tính lọc jQuery data-newest & data-exclusive --}}
        @foreach($featuredVehicles as $vehicle)
            @php
                $rawFuel = strtoupper((string) ($vehicle->variant->fuel_type ?? 'GASOLINE'));
                $fuelLabel = $fuelLabels[$rawFuel] ?? 'Động cơ Xăng';
                $isNewestFlag = (($vehicle->manufacturing_year ?? 2026) >= 2025 && ($featuredVehicles->count() <= 3 || $loop->index < 4)) ? '1' : '0';
                $isExclusiveFlag = ((float) $vehicle->selling_price >= 10000000000) ? '1' : '0';
            @endphp
            <div data-reveal-item
                 data-home-vehicle-card
                 data-newest="{{ $isNewestFlag }}"
                 data-exclusive="{{ $isExclusiveFlag }}"
                 class="lux-vehicle-card lux-glass h-full rounded-2xl overflow-hidden group flex flex-col">
                <div class="flex-1">
                    {{-- Ảnh xe và nhãn thông tin cơ bản --}}
                    <div class="relative h-64 overflow-hidden bg-zinc-900">
                        <img src="{{ $vehicle->thumbnail_url }}"
                             alt="{{ $vehicle->title }}"
                             class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 home-media-scrim pointer-events-none"></div>

                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                            <span class="home-photo-gold px-3 py-1 rounded-full text-[10px] font-bold">
                                {{ $vehicle->variant->model->brand->name }}
                            </span>
                            <span class="home-photo-pill px-2.5 py-1 rounded-full text-[10px] font-bold lux-tabular">
                                {{ $vehicle->manufacturing_year }}
                            </span>
                        </div>

                        {{-- Nút yêu thích AJAX (data-ajax-favorite) & nút thêm so sánh AJAX --}}
                        <div class="absolute top-3 right-3 flex flex-col gap-2 z-10">
                            @auth
                                <form action="{{ route('favorites.toggle') }}" method="POST" data-ajax-favorite>
                                    @csrf
                                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                                    @php $isFav = \App\Models\Favorite::where('user_id', auth()->id())->where('vehicle_id', $vehicle->id)->exists(); @endphp
                                    <button type="submit"
                                            title="{{ $isFav ? 'Bỏ yêu thích' : 'Lưu yêu thích' }}"
                                            aria-pressed="{{ $isFav ? 'true' : 'false' }}"
                                            class="home-photo-action {{ $isFav ? 'text-rose-500' : 'text-zinc-200 hover:text-rose-400' }}">
                                        <i class="fa-{{ $isFav ? 'solid' : 'regular' }} fa-heart text-xs"></i>
                                    </button>
                                </form>
                            @endauth

                            <button type="button"
                                    onclick="addToCompare({{ $vehicle->id }})"
                                    class="home-photo-action text-zinc-200 hover:text-amber-400"
                                    title="So sánh xe">
                                <i class="fa-solid fa-code-compare text-xs"></i>
                            </button>
                        </div>

                        <div class="absolute bottom-3 left-3 z-10">
                            <span class="home-photo-pill px-3 py-1 rounded-full text-[10px] font-semibold inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-amber-400"></i>
                                <span>{{ $vehicle->showroom->name ?? 'Chi Nhánh Showroom' }}</span>
                            </span>
                        </div>
                    </div>

                    {{-- Nội dung thông tin mẫu xe --}}
                    <div class="p-6">
                        <h3 class="h-7 text-lg font-extrabold font-heading text-white truncate group-hover:text-amber-400 transition-colors" title="{{ $vehicle->title }}">
                            {{ $vehicle->title }}
                        </h3>
                        <p class="min-h-10 text-xs leading-5 text-zinc-400 mt-1 line-clamp-2">
                            VIN: <span class="font-mono text-zinc-300">{{ $vehicle->vin }}</span> • Màu: {{ $vehicle->exterior_color }}
                        </p>

                        {{-- Ba ô thông số kỹ thuật tóm tắt --}}
                        <div class="grid grid-cols-3 gap-2 min-h-[76px] mt-4 pt-4 border-t border-white/10 text-center">
                            <div class="lux-spec-tile min-w-0 min-h-[60px] p-2 rounded-xl flex flex-col items-center justify-center">
                                <span class="block text-[10px] text-zinc-400">Công Suất</span>
                                <span class="text-xs font-bold text-amber-400 lux-tabular mt-0.5">{{ $vehicle->variant->horsepower ?? 500 }} HP</span>
                            </div>
                            <div class="lux-spec-tile min-w-0 min-h-[60px] p-2 rounded-xl flex flex-col items-center justify-center">
                                <span class="block text-[10px] text-zinc-400">Hộp Số</span>
                                <span class="w-full text-xs font-bold text-zinc-200 truncate block mt-0.5" title="{{ $vehicle->variant->transmission ?? 'Tự động' }}">
                                    {{ $vehicle->variant->transmission ?? 'Tự động' }}
                                </span>
                            </div>
                            <div class="lux-spec-tile min-w-0 min-h-[60px] p-2 rounded-xl flex flex-col items-center justify-center">
                                <span class="block text-[10px] text-zinc-400">Nhiên Liệu</span>
                                <span class="w-full text-xs font-bold text-zinc-200 truncate block mt-0.5" title="{{ $fuelLabel }}">
                                    {{ $fuelLabel }}
                                </span>
                            </div>
                        </div>

                        {{-- Giá bán niêm yết --}}
                        <div class="mt-5 min-h-[66px]">
                            <span class="text-[10px] uppercase font-bold text-zinc-400 tracking-wider">Giá Niêm Yết</span>
                            <p class="text-xl xl:text-2xl leading-tight whitespace-nowrap font-black font-heading lux-text-foil lux-tabular mt-0.5">
                                {{ number_format($vehicle->selling_price, 0, ',', '.') }} VNĐ
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Cụm nút xem chi tiết & đặt cọc giữ xe --}}
                <div class="mt-auto p-6 pt-0 flex gap-2.5">
                    <a href="{{ route('vehicles.show', $vehicle->id) }}"
                       class="lux-btn-crystal flex-grow py-2.5 rounded-xl text-xs font-bold text-center text-white">
                        Chi Tiết Xe
                    </a>
                    <a href="{{ route('reservations.create', ['vehicle_id' => $vehicle->id]) }}"
                       class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-lock text-[11px]"></i>
                        <span>Đặt Cọc</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Khung thông báo trống dự phòng khi tab lọc không có xe tương ứng --}}
    <div id="homeTabEmpty" class="hidden lux-empty-state mt-6 max-w-lg mx-auto">
        <i class="fa-solid fa-car text-2xl text-amber-400 mb-3"></i>
        <p class="text-sm font-bold text-white">Hiện chưa có mẫu xe phù hợp trong mục lọc này</p>
        <p class="text-xs text-zinc-400 mt-1">Vui lòng chọn lại "Tất Cả Sẵn Có" hoặc xem toàn bộ danh mục xe.</p>
    </div>
</section>

{{-- 4.5. Chương trình khuyến mãi & mã giảm giá đang áp dụng từ bảng promotions --}}
@if(!empty($promotions) && $promotions->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" data-reveal>
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="lux-eyebrow">Ưu Đãi Mua Xe</span>
            <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                Chương Trình Khuyến Mãi
            </h2>
        </div>
        <a href="{{ route('vehicles.index') }}" class="lux-btn-ghost text-xs">
            <span>Chọn xe áp dụng mã ưu đãi</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" data-reveal-group>
        @foreach($promotions as $promo)
            @php
                $isPercent = strtoupper((string) $promo->discount_type) === 'PERCENTAGE';
                $discountBadge = $isPercent
                    ? ('Giảm ' . rtrim(rtrim(number_format((float) $promo->discount_value, 1, ',', '.'), '0'), ',') . '%')
                    : ('Giảm ' . number_format(((float) $promo->discount_value) / 1000000, 0, ',', '.') . ' Triệu VNĐ');
                $bannerPath = !empty($promo->banner_image)
                    ? (str_starts_with($promo->banner_image, 'http') ? $promo->banner_image : asset(ltrim($promo->banner_image, '/')))
                    : asset('uploads/vehicles/porsche-911-gts-2.jpg');
            @endphp
            <div data-reveal-item
                 class="lux-promo-card lux-glass-gold rounded-2xl overflow-hidden flex flex-col sm:flex-row">
                <div class="home-promo-thumb bg-zinc-900 overflow-hidden relative shrink-0">
                    <img src="{{ $bannerPath }}" alt="{{ $promo->title }}" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 home-media-scrim pointer-events-none"></div>
                    <span class="home-photo-gold absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold lux-tabular">
                        {{ $discountBadge }}
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="lux-badge-gold text-[10px]">
                                <i class="fa-solid fa-gift text-[9px]"></i>
                                <span>Ưu Đãi Chính Hãng</span>
                            </span>
                            @if($promo->end_date)
                                <span class="text-[11px] text-zinc-400 lux-tabular">
                                    HSD: {{ $promo->end_date->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold font-heading text-white leading-snug">
                            {{ $promo->title }}
                        </h3>
                        <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                            {{ $promo->description }}
                        </p>
                        @if((float) ($promo->min_order_amount ?? 0) > 0)
                            <p class="text-[11px] text-amber-400 mt-2 lux-tabular font-semibold">
                                <i class="fa-solid fa-circle-info mr-1"></i>
                                Áp dụng hợp đồng từ {{ number_format(((float) $promo->min_order_amount) / 1000000000, 1, ',', '.') }} Tỷ VNĐ
                                @if($isPercent && (float) ($promo->max_discount_amount ?? 0) > 0)
                                    • Tối đa {{ number_format(((float) $promo->max_discount_amount) / 1000000, 0, ',', '.') }} Triệu
                                @endif
                            </p>
                        @endif
                    </div>

                    {{-- Mã khuyến mãi & nút sao chép nhanh kèm thông báo Toast --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-white/10">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] uppercase tracking-wider text-zinc-400">Mã ưu đãi:</span>
                            <code class="px-3 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 font-mono text-xs font-black text-amber-400 tracking-wider">
                                {{ $promo->code }}
                            </code>
                        </div>
                        <button type="button"
                                onclick="copyPromoCode('{{ $promo->code }}')"
                                class="lux-btn-crystal px-4 py-2 rounded-xl text-[11px] font-bold inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-copy text-amber-400"></i>
                            <span>Sao Chép Mã</span>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- 5. Công cụ ước tính trả góp mua xe (hỗ trợ neo cuộn #finance-calculator) --}}
<section id="finance-calculator" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14" data-reveal>
    <div class="lux-spotlight-band lux-glass-gold p-6 sm:p-10 rounded-2xl relative overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <span class="lux-eyebrow">Hỗ Trợ Tài Chính</span>
                <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                    Dự Toán Trả Góp &amp; Vay Ngân Hàng
                </h2>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 leading-relaxed">
                    Hỗ trợ kết nối vay mua xe qua các ngân hàng đối tác (Techcombank, Vietcombank, MB Bank) lên đến 85% giá trị xe với lãi suất tham khảo 7.9%/năm.
                </p>

                {{-- Các thanh trượt điều chỉnh giá xe, tỷ lệ trả trước và thời hạn vay --}}
                <div class="space-y-6 mt-6">
                    <div>
                        <div class="flex justify-between items-center text-xs font-bold mb-2">
                            <span class="text-zinc-300">Giá trị xe dự kiến</span>
                            <span id="calcPriceDisplay" class="lux-text-foil font-heading text-sm lux-tabular">10.000.000.000 VNĐ</span>
                        </div>
                        <input type="range" id="calcPriceInput" min="2000000000" max="30000000000" step="500000000" value="10000000000" class="lux-range w-full">
                    </div>

                    <div>
                        <div class="flex justify-between items-center text-xs font-bold mb-2">
                            <span class="text-zinc-300">Tỷ lệ trả trước</span>
                            <span id="calcPrepayDisplay" class="lux-text-foil font-heading text-sm lux-tabular">20% (2.000.000.000 VNĐ)</span>
                        </div>
                        <input type="range" id="calcPrepayInput" min="15" max="80" step="5" value="20" class="lux-range w-full">
                    </div>

                    <div>
                        <div class="flex justify-between items-center text-xs font-bold mb-2">
                            <span class="text-zinc-300">Thời hạn vay</span>
                            <span id="calcTermDisplay" class="lux-text-foil font-heading text-sm lux-tabular">5 Năm (60 tháng)</span>
                        </div>
                        <input type="range" id="calcTermInput" min="1" max="8" step="1" value="5" class="lux-range w-full">
                    </div>
                </div>
            </div>

            {{-- Khung hiển thị kết quả tính toán trả góp hàng tháng --}}
            <div class="home-vault-panel p-6 sm:p-8 rounded-2xl text-center flex flex-col justify-between">
                <div>
                    <span class="lux-badge-gold px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        Ước Tính Góp Hàng Tháng
                    </span>
                    <p id="calcMonthlyEstimate" class="text-3xl sm:text-4xl font-black font-heading lux-text-foil lux-tabular my-3">
                        156.400.000 VNĐ
                    </p>
                    <p class="text-[11px] text-zinc-400">Lãi suất tạm tính 7.9%/năm theo dư nợ giảm dần</p>

                    <div class="lux-divider"></div>

                    <div class="grid grid-cols-2 gap-3 text-left text-xs">
                        <div class="lux-spec-tile p-4 rounded-xl">
                            <span class="block text-zinc-400 text-[10px] uppercase tracking-wider">Cần Trả Trước</span>
                            <span id="calcDownPaymentVal" class="font-bold text-white lux-tabular text-sm mt-1 block">2.000.000.000 VNĐ</span>
                        </div>
                        <div class="lux-spec-tile p-4 rounded-xl">
                            <span class="block text-zinc-400 text-[10px] uppercase tracking-wider">Số Tiền Vay</span>
                            <span id="calcLoanVal" class="font-bold text-amber-400 lux-tabular text-sm mt-1 block">8.000.000.000 VNĐ</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('contact') }}"
                       class="lux-btn-gold w-full py-3.5 px-6 rounded-xl text-xs font-bold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Liên Hệ Tư Vấn Trả Góp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. Hệ thống chi nhánh Showroom toàn quốc --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center mb-10" data-reveal>
        <span class="lux-eyebrow">Địa Điểm Trưng Bày</span>
        <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
            Hệ Thống Chi Nhánh Showroom
        </h2>
        <div class="lux-divider max-w-xs mx-auto mt-4"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-reveal-group>
        @foreach($showrooms as $sr)
            @php
                $showroomImg = asset($showroomPhotoMap[$sr->code] ?? 'uploads/showrooms/showroom-hcm.jpg');
            @endphp
            <div data-reveal-item
                 class="lux-glass rounded-2xl overflow-hidden group flex flex-col">
                <div class="lux-stage-frame h-48 overflow-hidden bg-zinc-900 relative">
                    <img src="{{ $showroomImg }}"
                         alt="{{ $sr->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 home-media-scrim pointer-events-none"></div>
                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 z-10">
                        <span class="home-photo-gold px-3 py-1 rounded-full text-[10px] font-bold">
                            {{ $sr->code }}
                        </span>
                        <span class="home-photo-pill px-2.5 py-1 rounded-full text-[10px] font-semibold">
                            {{ $sr->city }}
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold font-heading text-white group-hover:text-amber-400 transition-colors">
                            {{ $sr->name }}
                        </h3>
                        <p class="text-xs text-zinc-400 mt-3 flex items-start gap-2.5 leading-relaxed">
                            <i class="fa-solid fa-location-dot text-amber-400 mt-0.5 shrink-0"></i>
                            <span>{{ $sr->address }}</span>
                        </p>
                        <p class="text-xs text-zinc-400 mt-2 flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-amber-400 shrink-0"></i>
                            <span>Hotline: <strong class="text-white lux-tabular">{{ $sr->phone }}</strong></span>
                        </p>
                        <p class="text-xs text-zinc-400 mt-2 flex items-center gap-2.5">
                            <i class="fa-solid fa-clock text-amber-400 shrink-0"></i>
                            <span>Mở cửa: {{ $sr->opening_time }} – {{ $sr->closing_time }} hàng ngày</span>
                        </p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/10">
                        <a href="{{ route('showrooms.index', ['city' => $sr->city]) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300 inline-flex items-center gap-1.5">
                            <span>Xem chi nhánh showroom</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 7. Tin tức và đánh giá xe mới nhất --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8" data-reveal>
        <div>
            <span class="lux-eyebrow">Bài Viết Mới Nhất</span>
            <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                Tin Tức &amp; Đánh Giá Xe
            </h2>
        </div>
        <a href="{{ route('articles.index') }}"
           class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-bold text-amber-400 inline-flex items-center gap-2 w-fit">
            <span>Xem Tất Cả Bài Viết</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-reveal-group>
        @foreach($articles as $art)
            @php
                $catLabel = $articleCategoryLabels[strtoupper((string) $art->category)] ?? $art->category;
            @endphp
            <a href="{{ route('articles.show', $art->slug) }}"
               data-reveal-item
               class="lux-glass rounded-2xl overflow-hidden group flex flex-col justify-between">
                <div>
                    <div class="h-48 overflow-hidden bg-zinc-900 relative">
                        <img src="{{ $art->thumbnail_url }}"
                             alt="{{ $art->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 home-media-scrim pointer-events-none"></div>
                        <span class="home-photo-gold absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold">
                            {{ $catLabel }}
                        </span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-base font-bold font-heading text-white group-hover:text-amber-400 transition-colors line-clamp-2 leading-snug">
                            {{ $art->title }}
                        </h3>
                        <p class="text-xs text-zinc-400 mt-2 line-clamp-2 leading-relaxed">{{ $art->summary }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-4 text-[11px] text-zinc-400 flex items-center justify-between border-t border-white/10">
                    <span class="lux-tabular">
                        <i class="fa-regular fa-calendar mr-1 text-amber-400"></i>
                        {{ $art->published_at ? $art->published_at->format('d/m/Y') : 'Mới cập nhật' }}
                    </span>
                    <span class="lux-tabular">
                        <i class="fa-regular fa-eye mr-1 text-amber-400"></i>{{ number_format($art->view_count) }}
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- 8. Khối đăng ký tư vấn & đặt lịch xem xe cuối trang --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mb-12" data-reveal>
    <div class="lux-spotlight-band lux-glass-gold rounded-2xl p-6 sm:p-10 text-center">
        <span class="lux-eyebrow">Hỗ Trợ Khách Hàng</span>
        <h2 class="text-2xl sm:text-4xl font-black font-heading text-white mt-2 leading-tight">
            Đăng Ký Tư Vấn &amp; Đặt Lịch Xem Xe
        </h2>
        <p class="text-xs sm:text-base text-zinc-400 max-w-2xl mx-auto mt-3 leading-relaxed">
            Đội ngũ nhân viên AutoLux sẵn sàng hỗ trợ báo giá lăn bánh, tư vấn thủ tục trả góp và sắp xếp lịch xem xe, lái thử trực tiếp tại chi nhánh gần bạn nhất.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto mb-8 mt-6 text-left">
            <div class="lux-spec-tile p-4 rounded-xl flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-award"></i>
                </span>
                <div>
                    <p class="text-xs font-bold text-white">Kiểm Định 168 Điểm</p>
                    <p class="text-[11px] text-zinc-400">Hồ sơ nguồn gốc minh bạch</p>
                </div>
            </div>
            <div class="lux-spec-tile p-4 rounded-xl flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-key"></i>
                </span>
                <div>
                    <p class="text-xs font-bold text-white">Đặt Lịch Lái Thử</p>
                    <p class="text-[11px] text-zinc-400">Chủ động chọn ngày và giờ</p>
                </div>
            </div>
            <div class="lux-spec-tile p-4 rounded-xl flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </span>
                <div>
                    <p class="text-xs font-bold text-white">Bảo Hành Chính Hãng</p>
                    <p class="text-[11px] text-zinc-400">Hỗ trợ bảo dưỡng định kỳ</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
            <a href="{{ route('test-drive.create') }}"
               class="lux-btn-gold px-8 py-3.5 rounded-full text-sm font-bold inline-flex items-center justify-center gap-2 w-full sm:w-auto">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Đặt Lịch Lái Thử</span>
            </a>
            <a href="{{ route('contact') }}"
               class="lux-btn-crystal px-8 py-3.5 rounded-full text-sm font-bold text-white inline-flex items-center justify-center gap-2 w-full sm:w-auto">
                <i class="fa-solid fa-headset text-amber-400"></i>
                <span>Liên Hệ Tư Vấn</span>
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Hàm sao chép nhanh mã khuyến mãi và hiển thị thông báo Toast
    function copyPromoCode(code) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).then(() => {
                if (window.autoluxToast) {
                    window.autoluxToast('Đã sao chép mã ưu đãi ' + code + ' để dùng khi lập đơn hàng!', 'success');
                }
            }).catch(() => {
                if (window.autoluxToast) {
                    window.autoluxToast('Mã ưu đãi của bạn là: ' + code, 'info');
                }
            });
        } else if (window.autoluxToast) {
            window.autoluxToast('Mã ưu đãi của bạn là: ' + code, 'info');
        }
    }

    // Khởi tạo các phần tử thanh trượt và nhãn hiển thị của bộ tính trả góp
    // (Hàm addToCompare đã được dùng chung từ public/assets/js/autolux-ajax.js)
    const priceInput = document.getElementById('calcPriceInput');
    const prepayInput = document.getElementById('calcPrepayInput');
    const termInput = document.getElementById('calcTermInput');

    const priceDisplay = document.getElementById('calcPriceDisplay');
    const prepayDisplay = document.getElementById('calcPrepayDisplay');
    const termDisplay = document.getElementById('calcTermDisplay');
    const monthlyEstimate = document.getElementById('calcMonthlyEstimate');
    const downPaymentVal = document.getElementById('calcDownPaymentVal');
    const loanVal = document.getElementById('calcLoanVal');
    const currencyFormatter = new Intl.NumberFormat('vi-VN');

    function syncRangeFill(el) {
        if (!el) return;
        const min = parseFloat(el.min || '0');
        const max = parseFloat(el.max || '100');
        const val = parseFloat(el.value || '0');
        const pct = max > min ? ((val - min) / (max - min)) * 100 : 0;
        el.style.setProperty('--lux-range-pct', pct.toFixed(1) + '%');
    }

    // Tính toán trực tiếp tiền trả trước, số tiền vay và ước tính góp hàng tháng
    function updateCalculator() {
        const price = parseFloat(priceInput.value);
        const prepayPercent = parseFloat(prepayInput.value);
        const termYears = parseFloat(termInput.value);

        syncRangeFill(priceInput);
        syncRangeFill(prepayInput);
        syncRangeFill(termInput);

        const downPayment = (price * prepayPercent) / 100;
        const loanAmount = price - downPayment;
        const termMonths = termYears * 12;
        const annualRate = 0.079; // Lãi suất tham khảo 7.9%/năm
        const monthlyRate = annualRate / 12;

        const monthlyPrincipal = loanAmount / termMonths;
        const monthlyInterest = loanAmount * monthlyRate;
        const monthlyTotal = Math.round(monthlyPrincipal + monthlyInterest);

        priceDisplay.textContent = currencyFormatter.format(price) + ' VNĐ';
        prepayDisplay.textContent = prepayPercent + '% (' + currencyFormatter.format(downPayment) + ' VNĐ)';
        termDisplay.textContent = termYears + ' Năm (' + termMonths + ' tháng)';
        monthlyEstimate.textContent = currencyFormatter.format(monthlyTotal) + ' VNĐ';
        downPaymentVal.textContent = currencyFormatter.format(Math.round(downPayment)) + ' VNĐ';
        loanVal.textContent = currencyFormatter.format(Math.round(loanAmount)) + ' VNĐ';
    }

    if (priceInput && prepayInput && termInput) {
        priceInput.addEventListener('input', updateCalculator);
        prepayInput.addEventListener('input', updateCalculator);
        termInput.addEventListener('input', updateCalculator);
        updateCalculator();
    }
</script>
@endpush
