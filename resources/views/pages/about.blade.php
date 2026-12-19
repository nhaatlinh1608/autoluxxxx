@extends('layouts.app')

@section('title', 'Giới Thiệu AutoLux – Hệ Thống Showroom Ô Tô Chính Hãng')

@push('styles')
<style>
    /* Lớp phủ tương phản ảnh showroom hỗ trợ cả Dark & Light */
    .about-media-scrim {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, rgba(15, 23, 42, 0.05) 48%, rgba(15, 23, 42, 0.78) 100%);
    }
    .about-photo-pill {
        background: rgba(15, 23, 42, 0.84) !important;
        color: #F8FAFC !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
    }
    .about-photo-gold {
        background: #F59E0B !important;
        color: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
    }
    .about-pillar-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(245, 158, 11, 0.14);
        border: 1px solid rgba(245, 158, 11, 0.30);
        color: #F59E0B;
    }
    html.light .about-pillar-icon {
        background: #FEF3C7;
        border-color: rgba(217, 119, 6, 0.32);
        color: #B45309;
    }
    .about-stage-media {
        height: 21rem;
    }
    @media (min-width: 640px) {
        .about-stage-media {
            height: 24rem;
        }
    }
</style>
@endpush

@section('content')
{{-- Khởi tạo dữ liệu thống kê tổng quan và đường dẫn ảnh thực tế cho từng chi nhánh --}}
@php
    $vehiclesCount = $stats['vehicles_available'] ?? $stats['vehicles_count'] ?? 7;
    $brandsCount = $stats['brands_count'] ?? (isset($brands) ? $brands->count() : 5);
    $showroomsCount = $stats['showrooms_count'] ?? (isset($showrooms) ? $showrooms->count() : 3);

    $showroomPhotoMap = [
        'SR-HCM-01' => 'uploads/showrooms/showroom-hcm.jpg',
        'SR-HN-01' => 'uploads/showrooms/showroom-hn.jpg',
        'SR-DN-01' => 'uploads/showrooms/showroom-dn.jpg',
    ];
@endphp

{{-- 1. Tiêu đề trang Giới thiệu AutoLux --}}
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Đường dẫn Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">Giới Thiệu</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-3xl">
                <span class="lux-eyebrow">Về Hệ Thống AutoLux</span>
                <h1 class="text-3xl sm:text-4xl font-black font-heading text-white mt-2 leading-tight">
                    Giới Thiệu Hệ Thống Showroom AutoLux
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 leading-relaxed">
                    Hệ thống phân phối ô tô chính hãng với quy trình tra cứu thông tin, so sánh thông số, đặt lịch lái thử và đặt mua xe minh bạch trên toàn quốc.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('vehicles.index') }}" class="lux-btn-gold px-6 py-3 rounded-full text-xs font-bold inline-flex items-center gap-2">
                    <i class="fa-solid fa-car-side"></i>
                    <span>Xem Danh Mục Xe</span>
                </a>
                <a href="{{ route('showrooms.index') }}" class="lux-btn-crystal px-6 py-3 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-amber-400"></i>
                    <span>Chi Nhánh Showroom</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 2. Giới thiệu tổng quan kết hợp ảnh thực tế chi nhánh showroom --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        {{-- Ảnh thực tế khu vực trưng bày xe --}}
        <div data-reveal>
            <div class="lux-stage-frame relative group">
                <div class="about-stage-media bg-zinc-900 overflow-hidden relative">
                    <img src="{{ asset('uploads/showrooms/showroom-hcm.jpg') }}"
                         alt="Không gian trưng bày xe tại chi nhánh showroom AutoLux"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 about-media-scrim pointer-events-none"></div>
                    <span class="about-photo-gold absolute top-4 left-4 px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        Showroom Chính Hãng
                    </span>
                    <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-2">
                        <span class="about-photo-pill px-3.5 py-1.5 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-amber-400"></i>
                            <span>100% Xe Nhập Khẩu Minh Bạch Hồ Sơ</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Nội dung giới thiệu hoạt động & mục tiêu phục vụ --}}
        <div class="space-y-6" data-reveal>
            <div>
                <span class="lux-eyebrow">Tầm Nhìn &amp; Sứ Mệnh</span>
                <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2 leading-tight">
                    Cầu Nối Uy Tín Cho Khách Hàng Mua Ô Tô Chính Hãng
                </h2>
            </div>

            <p class="text-sm text-zinc-300 leading-relaxed">
                AutoLux cung cấp các dòng xe ô tô nhập khẩu chính hãng từ nhiều thương hiệu lớn như Porsche, Mercedes-Benz, BMW, Lexus và Land Rover. Khách hàng có thể xem đầy đủ thông số kỹ thuật, giá bán niêm yết và tình trạng xe theo từng chi nhánh.
            </p>
            <p class="text-sm text-zinc-400 leading-relaxed">
                Mỗi mẫu xe trước khi trưng bày tại các chi nhánh TP. Hồ Chí Minh, Hà Nội và Đà Nẵng đều được kiểm tra kỹ thuật 168 hạng mục (PDI), đảm bảo minh bạch số khung VIN, giấy tờ hải quan và chế độ bảo hành đầy đủ.
            </p>

            {{-- Các điểm cam kết cơ bản --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div class="lux-spec-tile p-4 flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-amber-400 text-sm shrink-0"></i>
                    <span class="text-xs font-semibold text-white">Hồ sơ nguồn gốc &amp; hóa đơn VAT đầy đủ</span>
                </div>
                <div class="lux-spec-tile p-4 flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-amber-400 text-sm shrink-0"></i>
                    <span class="text-xs font-semibold text-white">Hỗ trợ đặt lịch lái thử trực tuyến</span>
                </div>
                <div class="lux-spec-tile p-4 flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-amber-400 text-sm shrink-0"></i>
                    <span class="text-xs font-semibold text-white">Liên kết ngân hàng hỗ trợ vay trả góp</span>
                </div>
                <div class="lux-spec-tile p-4 flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-amber-400 text-sm shrink-0"></i>
                    <span class="text-xs font-semibold text-white">Quy trình kiểm tra và bàn giao rõ ràng</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Thống kê năng lực hệ thống từ cơ sở dữ liệu --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
        <div data-reveal-item class="lux-kpi-card p-6 text-center">
            <span class="inline-flex w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 items-center justify-center mb-3">
                <i class="fa-solid fa-car-side text-base"></i>
            </span>
            <p class="text-3xl font-black font-heading lux-text-foil lux-tabular"
               data-count-to="{{ $vehiclesCount }}"
               data-count-suffix="+">{{ $vehiclesCount }}+</p>
            <p class="text-xs font-semibold text-zinc-300 mt-1">Mẫu Xe Đang Bán</p>
        </div>

        <div data-reveal-item class="lux-kpi-card p-6 text-center">
            <span class="inline-flex w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 items-center justify-center mb-3">
                <i class="fa-solid fa-award text-base"></i>
            </span>
            <p class="text-3xl font-black font-heading text-white lux-tabular"
               data-count-to="{{ $brandsCount }}">{{ $brandsCount }}</p>
            <p class="text-xs font-semibold text-zinc-300 mt-1">Hãng Xe Phân Phối</p>
        </div>

        <div data-reveal-item class="lux-kpi-card p-6 text-center">
            <span class="inline-flex w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 items-center justify-center mb-3">
                <i class="fa-solid fa-building text-base"></i>
            </span>
            <p class="text-3xl font-black font-heading lux-text-foil lux-tabular"
               data-count-to="{{ $showroomsCount }}">{{ $showroomsCount }}</p>
            <p class="text-xs font-semibold text-zinc-300 mt-1">Chi Nhánh Showroom</p>
        </div>

        <div data-reveal-item class="lux-kpi-card p-6 text-center">
            <span class="inline-flex w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 items-center justify-center mb-3">
                <i class="fa-solid fa-list-check text-base"></i>
            </span>
            <p class="text-3xl font-black font-heading text-white lux-tabular"
               data-count-to="168">168</p>
            <p class="text-xs font-semibold text-zinc-300 mt-1">Hạng Mục Kiểm Định PDI</p>
        </div>
    </div>
</section>

{{-- 4. Ba tiêu chuẩn dịch vụ tại AutoLux --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center mb-10" data-reveal>
        <span class="lux-eyebrow">Cam Kết Chất Lượng</span>
        <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
            Tiêu Chuẩn Kiểm Định &amp; Dịch Vụ
        </h2>
        <div class="lux-divider max-w-xs mx-auto mt-4"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-reveal-group>
        <div data-reveal-item class="lux-glass p-6 rounded-2xl space-y-4">
            <div class="about-pillar-icon">
                <i class="fa-solid fa-magnifying-glass-chart text-lg"></i>
            </div>
            <span class="lux-badge-gold">Kiểm Định PDI 168 Điểm</span>
            <h3 class="text-lg font-extrabold font-heading text-white">Kiểm Tra Kỹ Thuật Đầy Đủ</h3>
            <p class="text-xs text-zinc-400 leading-relaxed">
                Xe được đội ngũ kỹ thuật viên kiểm tra đầy đủ 168 hạng mục từ khung gầm, động cơ, hệ thống điện đến ngoại thất và nội thất trước khi giao cho khách hàng.
            </p>
        </div>

        <div data-reveal-item class="lux-glass p-6 rounded-2xl space-y-4">
            <div class="about-pillar-icon">
                <i class="fa-solid fa-shield-halved text-lg"></i>
            </div>
            <span class="lux-badge-emerald">Bảo Hành Chính Hãng</span>
            <h3 class="text-lg font-extrabold font-heading text-white">Chính Sách Bảo Hành Minh Bạch</h3>
            <p class="text-xs text-zinc-400 leading-relaxed">
                Áp dụng thời hạn bảo hành từ 3 đến 5 năm tùy dòng xe theo tiêu chuẩn hãng, kèm theo lịch sử bảo dưỡng rõ ràng và phụ tùng chính hãng.
            </p>
        </div>

        <div data-reveal-item class="lux-glass p-6 rounded-2xl space-y-4">
            <div class="about-pillar-icon">
                <i class="fa-solid fa-headset text-lg"></i>
            </div>
            <span class="lux-badge-sapphire">Hỗ Trợ Sau Bán Hàng</span>
            <h3 class="text-lg font-extrabold font-heading text-white">Dịch Vụ Chăm Sóc Khách Hàng</h3>
            <p class="text-xs text-zinc-400 leading-relaxed">
                Hỗ trợ thủ tục đăng ký biển số, bảo hiểm thân vỏ, nhắc lịch bảo dưỡng định kỳ và giải đáp thắc mắc trong suốt quá trình sử dụng xe.
            </p>
        </div>
    </div>
</section>

{{-- 5. Danh sách các hãng xe phân phối từ CSDL --}}
@if(!empty($brands) && $brands->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" data-reveal>
    <div class="lux-glass-gold rounded-2xl p-6 sm:p-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <span class="lux-eyebrow">Thương Hiệu Hợp Tác</span>
                <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                    Các Hãng Xe Phân Phối Chính Hãng
                </h2>
            </div>
            <a href="{{ route('vehicles.index') }}" class="lux-btn-ghost text-xs">
                <span>Xem toàn bộ danh mục xe</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($brands as $brand)
                <a href="{{ route('vehicles.index', ['brand' => $brand->slug]) }}"
                   class="lux-marque-pill p-5 rounded-2xl text-center flex flex-col items-center justify-center group">
                    <span class="w-12 h-12 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center mb-3 text-base font-extrabold font-heading">
                        {{ strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $brand->name), 0, 2) ?: 'AL') }}
                    </span>
                    <h3 class="text-sm font-bold font-heading text-white group-hover:text-amber-400 transition-colors">{{ $brand->name }}</h3>
                    <p class="text-[11px] text-zinc-400 mt-1">{{ $brand->country }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 6. Mạng lưới chi nhánh showroom toàn quốc --}}
@if(!empty($showrooms) && $showrooms->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8" data-reveal>
        <div>
            <span class="lux-eyebrow">Hệ Thống Phân Phối</span>
            <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
                Các Chi Nhánh Showroom
            </h2>
        </div>
        <a href="{{ route('showrooms.index') }}" class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-bold inline-flex items-center gap-2 w-fit">
            <span>Tra Cứu Showroom Theo Thành Phố</span>
            <i class="fa-solid fa-arrow-right text-[10px] text-amber-400"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-reveal-group>
        @foreach($showrooms as $sr)
            @php
                $srImg = asset($showroomPhotoMap[$sr->code] ?? 'uploads/showrooms/showroom-hcm.jpg');
            @endphp
            <div data-reveal-item class="lux-glass rounded-2xl overflow-hidden group">
                <div class="h-44 overflow-hidden bg-zinc-900 relative">
                    <img src="{{ $srImg }}" alt="{{ $sr->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 about-media-scrim pointer-events-none"></div>
                    <span class="about-photo-gold absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold">{{ $sr->city }}</span>
                </div>
                <div class="p-6">
                    <h3 class="text-base font-bold font-heading text-white group-hover:text-amber-400 transition-colors">{{ $sr->name }}</h3>
                    <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                        <i class="fa-solid fa-location-dot text-amber-400 mr-1.5"></i>{{ $sr->address }}
                    </p>
                    <p class="text-xs text-zinc-400 mt-2 lux-tabular">
                        <i class="fa-solid fa-phone text-amber-400 mr-1.5"></i>Hotline: <strong class="text-white">{{ $sr->phone }}</strong>
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- 7. Khối điều hướng hành động cuối trang --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-12" data-reveal>
    <div class="lux-spotlight-band lux-glass-gold rounded-2xl p-6 sm:p-10 text-center">
        <span class="lux-eyebrow">Hỗ Trợ Khách Hàng</span>
        <h2 class="text-2xl sm:text-3xl font-black font-heading text-white mt-2">
            Sẵn Sàng Chọn Mẫu Xe Phù Hợp Cùng AutoLux?
        </h2>
        <p class="text-xs sm:text-base text-zinc-400 max-w-2xl mx-auto mt-3 leading-relaxed">
            Xem danh sách xe đang có sẵn tại showroom, đặt lịch lái thử hoặc gửi thông tin để nhân viên hỗ trợ báo giá chi tiết.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3 mt-6">
            <a href="{{ route('vehicles.index') }}" class="lux-btn-gold px-6 py-3 rounded-full text-xs font-bold inline-flex items-center gap-2">
                <i class="fa-solid fa-car-side"></i>
                <span>Xem Danh Mục Xe</span>
            </a>
            <a href="{{ route('showrooms.index') }}" class="lux-btn-crystal px-6 py-3 rounded-full text-xs font-bold inline-flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-amber-400"></i>
                <span>Tìm Chi Nhánh Showroom</span>
            </a>
            <a href="{{ route('test-drive.create') }}" class="lux-btn-crystal px-6 py-3 rounded-full text-xs font-bold inline-flex items-center gap-2">
                <i class="fa-solid fa-calendar-check text-amber-400"></i>
                <span>Đặt Lịch Lái Thử</span>
            </a>
        </div>
    </div>
</section>
@endsection
