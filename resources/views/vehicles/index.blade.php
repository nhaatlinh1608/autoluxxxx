@extends('layouts.app')

@section('title', 'Danh Mục Xe Ô Tô – AutoLux')

@push('styles')
<style>
    .catalog-media-scrim {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.36) 0%, rgba(15, 23, 42, 0.04) 48%, rgba(15, 23, 42, 0.72) 100%);
    }
    .catalog-photo-pill {
        background: rgba(15, 23, 42, 0.84) !important;
        color: #F8FAFC !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
    }
    .catalog-photo-gold {
        background: #F59E0B !important;
        color: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
    }
    .catalog-photo-action {
        width: 2rem;
        height: 2rem;
        border-radius: 9999px;
        background: rgba(15, 23, 42, 0.82) !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: border-color 0.2s ease, color 0.2s ease;
    }
    .catalog-photo-action:hover {
        border-color: #F59E0B !important;
    }
    .catalog-search-input {
        padding-left: 2.35rem !important;
    }
    .catalog-pagination nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .catalog-pagination nav p {
        font-size: 0.75rem;
        color: var(--lux-text-muted);
    }
    .catalog-pagination nav a,
    .catalog-pagination nav span[aria-current="page"] > span,
    .catalog-pagination nav span[aria-disabled="true"] > span {
        border-color: var(--lux-glass-border) !important;
        background-color: var(--lux-surface-soft) !important;
        color: var(--lux-text-secondary) !important;
    }
    .catalog-pagination nav span[aria-current="page"] > span {
        background: #F59E0B !important;
        color: #111827 !important;
        border-color: #D97706 !important;
        font-weight: 700;
    }
    .catalog-pagination nav a:hover {
        border-color: #F59E0B !important;
        color: #F59E0B !important;
    }
</style>
@endpush

@section('content')
{{-- Ánh xạ mã enum nhiên liệu sang nhãn tiếng Việt chuẩn xác và tổng hợp các bộ lọc đang kích hoạt --}}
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

    $activeFilters = [];
    if (request()->filled('keyword')) {
        $activeFilters[] = 'Từ khóa: "' . request('keyword') . '"';
    }
    if (request()->filled('brand')) {
        $matchedBrand = $brands->firstWhere('slug', request('brand'));
        $activeFilters[] = 'Hãng: ' . ($matchedBrand->name ?? request('brand'));
    }
    if (request()->filled('fuel_type')) {
        $rf = strtoupper((string) request('fuel_type'));
        $activeFilters[] = 'Động cơ: ' . ($fuelLabels[$rf] ?? request('fuel_type'));
    }
    if (request()->filled('showroom_id')) {
        $matchedSr = $showrooms->firstWhere('id', (int) request('showroom_id'));
        $activeFilters[] = 'Showroom: ' . ($matchedSr->name ?? ('#' . request('showroom_id')));
    }
    if (request()->filled('min_price')) {
        $activeFilters[] = 'Từ ' . number_format((float) request('min_price'), 0, ',', '.') . ' VNĐ';
    }
    if (request()->filled('max_price')) {
        $activeFilters[] = 'Đến ' . number_format((float) request('max_price'), 0, ',', '.') . ' VNĐ';
    }
@endphp

{{-- 1. Tiêu đề trang danh mục xe ô tô --}}
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">Danh Mục Xe Ô Tô</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <span class="lux-eyebrow">Danh Mục Sản Phẩm</span>
                <h1 class="text-3xl sm:text-4xl font-black font-heading text-white mt-2 leading-tight">
                    Danh Mục Xe Ô Tô
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 max-w-2xl leading-relaxed">
                    Tổng hợp các mẫu xe ô tô chính hãng đang trưng bày tại hệ thống showroom AutoLux, hỗ trợ tìm kiếm, lọc theo tiêu chí và so sánh thông số kỹ thuật.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <span class="lux-badge-gold lux-tabular px-4 py-2 text-xs">
                    <i class="fa-solid fa-car-side"></i>
                    <span>{{ $vehicles->total() }} Xe Hiện Có</span>
                </span>
                <a href="{{ route('comparison.index') }}"
                   class="lux-btn-crystal px-4 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-code-compare text-amber-400"></i>
                    <span>Bảng So Sánh</span>
                </a>
            </div>
        </div>

        @if(!empty($activeFilters))
            <div class="flex flex-wrap items-center gap-2 mt-6 pt-5 border-t border-white/10">
                <span class="text-[11px] font-semibold text-zinc-400 mr-1">Đang lọc:</span>
                @foreach($activeFilters as $chip)
                    <span class="lux-chip">{{ $chip }}</span>
                @endforeach
                <a href="{{ route('vehicles.index') }}" class="text-xs font-bold text-amber-400 hover:text-amber-300 ml-2 inline-flex items-center gap-1">
                    <i class="fa-solid fa-rotate-left text-[10px]"></i>
                    <span>Xoá bộ lọc</span>
                </a>
            </div>
        @endif
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {{-- 2. Bảng điều khiển bộ lọc đa tiêu chí gửi tham số GET lên VehicleController::index --}}
        <aside class="lg:col-span-1" data-reveal>
            <div class="lux-filter-dock lux-glass-gold p-6 rounded-2xl sticky top-28 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <h3 class="text-sm font-bold font-heading text-white flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-sliders"></i>
                        </span>
                        <span>Bộ Lọc Tìm Kiếm</span>
                    </h3>
                    <a href="{{ route('vehicles.index') }}" class="text-[11px] font-semibold text-zinc-400 hover:text-amber-400 transition-colors">
                        Đặt lại
                    </a>
                </div>

                <form action="{{ route('vehicles.index') }}" method="GET" class="space-y-5">
                    {{-- Tìm theo từ khóa --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-2">Từ Khóa</label>
                        <div class="relative">
                            <input type="text"
                                   name="keyword"
                                   value="{{ request('keyword') }}"
                                   placeholder="Tên dòng xe, VIN, màu sơn..."
                                   class="lux-input catalog-search-input">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-amber-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Lọc theo hãng xe --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-2">Hãng Xe</label>
                        <select name="brand" class="lux-select">
                            <option value="">Tất cả hãng xe</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->slug }}" {{ request('brand') === $b->slug ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lọc theo nhiên liệu / động cơ --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-2">Nhiên Liệu / Động Cơ</label>
                        <select name="fuel_type" class="lux-select">
                            <option value="">Tất cả động cơ</option>
                            <option value="GASOLINE" {{ request('fuel_type') === 'GASOLINE' ? 'selected' : '' }}>Động cơ Xăng</option>
                            <option value="MILD_HYBRID" {{ request('fuel_type') === 'MILD_HYBRID' ? 'selected' : '' }}>Mild-Hybrid 48V</option>
                            <option value="HYBRID" {{ request('fuel_type') === 'HYBRID' ? 'selected' : '' }}>Hybrid</option>
                            <option value="PLUG_IN_HYBRID" {{ request('fuel_type') === 'PLUG_IN_HYBRID' ? 'selected' : '' }}>Plug-in Hybrid (PHEV)</option>
                            <option value="ELECTRIC" {{ request('fuel_type') === 'ELECTRIC' ? 'selected' : '' }}>Thuần Điện (EV)</option>
                            <option value="DIESEL" {{ request('fuel_type') === 'DIESEL' ? 'selected' : '' }}>Diesel</option>
                        </select>
                    </div>

                    {{-- Lọc theo chi nhánh showroom --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-2">Chi Nhánh Showroom</label>
                        <select name="showroom_id" class="lux-select">
                            <option value="">Tất cả showroom</option>
                            @foreach($showrooms as $sr)
                                <option value="{{ $sr->id }}" {{ request('showroom_id') == $sr->id ? 'selected' : '' }}>{{ $sr->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lọc theo khoảng giá --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-2">Khoảng Giá (VNĐ)</label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Từ..." class="lux-input">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Đến..." class="lux-input">
                        </div>
                    </div>

                    {{-- Tùy chọn sắp xếp --}}
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-2">Sắp Xếp Theo</label>
                        <select name="sort" class="lux-select">
                            <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Mới cập nhật</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá: Cao đến Thấp</option>
                            <option value="year_desc" {{ request('sort') === 'year_desc' ? 'selected' : '' }}>Năm sản xuất mới nhất</option>
                        </select>
                    </div>

                    <button type="submit" class="lux-btn-gold w-full py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-filter"></i>
                        <span>Áp Dụng Bộ Lọc</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- 3. Lưới hiển thị danh sách xe kết hợp phân trang Laravel (paginate 9 xe/trang) --}}
        <div class="lg:col-span-3">
            @if($vehicles->isEmpty())
                {{-- Giao diện trạng thái trống khi bộ lọc không khớp mẫu xe nào --}}
                <div class="lux-empty-state">
                    <div class="w-16 h-16 rounded-full bg-amber-500/15 border border-amber-500/30 flex items-center justify-center mx-auto mb-4 text-amber-400">
                        <i class="fa-solid fa-car text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold font-heading text-white">Không tìm thấy mẫu xe phù hợp</h3>
                    <p class="text-xs sm:text-base text-zinc-400 mt-2 max-w-md mx-auto leading-relaxed">
                        Vui lòng thử thay đổi tiêu chí lọc hoặc liên hệ nhân viên showroom để được tư vấn thêm.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3 mt-6">
                        <a href="{{ route('vehicles.index') }}" class="lux-btn-gold px-6 py-3 rounded-full text-xs font-bold inline-flex items-center gap-2">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Xem Tất Cả Xe</span>
                        </a>
                        <a href="{{ route('contact') }}" class="lux-btn-crystal px-6 py-3 rounded-full text-xs font-bold inline-flex items-center gap-2">
                            <i class="fa-solid fa-headset text-amber-400"></i>
                            <span>Liên Hệ Tư Vấn</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" data-reveal-group>
                    @foreach($vehicles as $vehicle)
                        @php
                            $rawFuel = strtoupper((string) ($vehicle->variant->fuel_type ?? 'GASOLINE'));
                            $fuelLabel = $fuelLabels[$rawFuel] ?? 'Động cơ Xăng';
                        @endphp
                        <div data-reveal-item
                             class="lux-vehicle-card lux-glass h-full rounded-2xl overflow-hidden group flex flex-col">
                            <div class="flex-1">
                                {{-- Ảnh xe & nhãn thông tin --}}
                                <div class="relative h-56 bg-zinc-900 overflow-hidden">
                                    <img src="{{ $vehicle->thumbnail_url }}"
                                         alt="{{ $vehicle->title }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 catalog-media-scrim pointer-events-none"></div>

                                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                                        <span class="catalog-photo-gold px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                                            {{ $vehicle->variant->model->brand->name }}
                                        </span>
                                        <span class="catalog-photo-pill px-2.5 py-0.5 rounded-full text-[10px] font-bold lux-tabular">
                                            {{ $vehicle->manufacturing_year }}
                                        </span>
                                    </div>

                                    {{-- Nút yêu thích (gửi AJAX qua data-ajax-favorite) & nút so sánh AJAX --}}
                                    <div class="absolute top-3 right-3 flex flex-col gap-1.5 z-10">
                                        @auth
                                            <form action="{{ route('favorites.toggle') }}" method="POST" data-ajax-favorite>
                                                @csrf
                                                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                                                @php $isFav = \App\Models\Favorite::where('user_id', auth()->id())->where('vehicle_id', $vehicle->id)->exists(); @endphp
                                                <button type="submit"
                                                        title="{{ $isFav ? 'Bỏ yêu thích' : 'Lưu yêu thích' }}"
                                                        aria-pressed="{{ $isFav ? 'true' : 'false' }}"
                                                        class="catalog-photo-action {{ $isFav ? 'text-rose-500' : 'text-zinc-200 hover:text-rose-400' }}">
                                                    <i class="fa-{{ $isFav ? 'solid' : 'regular' }} fa-heart text-[11px]"></i>
                                                </button>
                                            </form>
                                        @endauth
                                        <button type="button"
                                                onclick="addToCompare({{ $vehicle->id }})"
                                                class="catalog-photo-action text-zinc-200 hover:text-amber-400"
                                                title="So sánh">
                                            <i class="fa-solid fa-code-compare text-[11px]"></i>
                                        </button>
                                    </div>

                                    <div class="absolute bottom-3 left-3 z-10">
                                        <span class="catalog-photo-pill px-2.5 py-1 rounded-full text-[10px] font-semibold inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-location-dot text-amber-400"></i>
                                            <span>{{ $vehicle->showroom->name ?? 'Chi Nhánh Showroom' }}</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- Thông tin tóm tắt của mẫu xe --}}
                                <div class="p-5">
                                    <h3 class="h-6 text-sm font-extrabold font-heading text-white truncate group-hover:text-amber-400 transition-colors" title="{{ $vehicle->title }}">
                                        {{ $vehicle->title }}
                                    </h3>
                                    <p class="h-5 text-[11px] leading-5 text-zinc-400 mt-1 truncate">
                                        VIN: <span class="font-mono text-zinc-300">{{ $vehicle->vin }}</span> • {{ $vehicle->exterior_color }}
                                    </p>

                                    {{-- Ba thông số kỹ thuật cơ bản --}}
                                    <div class="grid grid-cols-3 gap-1.5 min-h-[64px] mt-3 pt-3 border-t border-white/10 text-center text-[10px]">
                                        <div class="lux-spec-tile min-w-0 min-h-[50px] p-1.5 rounded-xl flex flex-col items-center justify-center">
                                            <span class="block text-zinc-400">Mã Lực</span>
                                            <span class="font-bold text-amber-400 lux-tabular mt-0.5">{{ $vehicle->variant->horsepower ?? 500 }} HP</span>
                                        </div>
                                        <div class="lux-spec-tile min-w-0 min-h-[50px] p-1.5 rounded-xl flex flex-col items-center justify-center">
                                            <span class="block text-zinc-400">Odo</span>
                                            <span class="font-bold text-zinc-200 lux-tabular mt-0.5">{{ number_format($vehicle->mileage) }} km</span>
                                        </div>
                                        <div class="lux-spec-tile min-w-0 min-h-[50px] p-1.5 rounded-xl flex flex-col items-center justify-center">
                                            <span class="block text-zinc-400">Nhiên Liệu</span>
                                            <span class="w-full font-bold text-zinc-200 truncate block mt-0.5" title="{{ $fuelLabel }}">{{ $fuelLabel }}</span>
                                        </div>
                                    </div>

                                    {{-- Giá bán niêm yết --}}
                                    <div class="mt-4 min-h-[58px]">
                                        <span class="text-[9px] uppercase font-bold text-zinc-400 tracking-wider">Giá Bán Niêm Yết</span>
                                        <p class="text-base sm:text-lg font-black font-heading lux-text-foil lux-tabular mt-0.5">
                                            {{ number_format($vehicle->selling_price, 0, ',', '.') }} VNĐ
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Các nút thao tác xem chi tiết & đặt cọc --}}
                            <div class="mt-auto p-5 pt-0 flex gap-2">
                                <a href="{{ route('vehicles.show', $vehicle->id) }}"
                                   class="lux-btn-crystal flex-grow py-2.5 rounded-xl text-[11px] font-bold text-center text-white">
                                    Xem Chi Tiết
                                </a>
                                <a href="{{ route('reservations.create', ['vehicle_id' => $vehicle->id]) }}"
                                   class="lux-btn-gold px-3.5 py-2.5 rounded-xl text-[11px] font-bold flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-lock text-[10px]"></i>
                                    <span>Cọc Xe</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- 4. Phân trang danh sách xe --}}
                <div class="catalog-pagination mt-10 pt-6 border-t border-white/10">
                    {{ $vehicles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
