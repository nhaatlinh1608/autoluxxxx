@extends('layouts.app')

@section('title', 'Danh Sách Xe Yêu Thích – AutoLux')

@push('styles')
<style>
    .fav-media-scrim {
        background: linear-gradient(180deg, rgba(6, 9, 15, 0.42) 0%, rgba(6, 9, 15, 0.04) 45%, rgba(6, 9, 15, 0.78) 100%);
    }
    .fav-photo-gold {
        background: linear-gradient(135deg, #F8E39E 0%, #DFB94A 52%, #C4921D 100%) !important;
        color: #090C12 !important;
        border: 1px solid rgba(255, 250, 232, 0.68) !important;
    }
    .fav-photo-pill {
        background: rgba(8, 12, 20, 0.80) !important;
        color: #F1F5F9 !important;
        border: 1px solid rgba(255, 244, 204, 0.22) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    .fav-photo-action {
        width: 2.1rem;
        height: 2.1rem;
        border-radius: 9999px;
        background: rgba(8, 12, 20, 0.80) !important;
        border: 1px solid rgba(255, 244, 204, 0.22) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.22s ease, border-color 0.22s ease, color 0.22s ease;
    }
    .fav-photo-action:hover {
        transform: scale(1.08);
        border-color: rgba(243, 217, 139, 0.7) !important;
    }
    .fav-pagination nav a,
    .fav-pagination nav span[aria-current="page"] > span,
    .fav-pagination nav span[aria-disabled="true"] > span {
        border-color: var(--lux-glass-border) !important;
        background-color: var(--lux-surface-soft) !important;
        color: var(--lux-text-secondary) !important;
    }
    .fav-pagination nav span[aria-current="page"] > span {
        background: var(--lux-btn-gold-bg) !important;
        color: #090C12 !important;
        border-color: rgba(255, 248, 220, 0.65) !important;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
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
@endphp

<!-- 1. Banner tiêu đề danh sách xe yêu thích -->
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">Xe Yêu Thích</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <span class="lux-eyebrow">Bộ Sưu Tập Riêng Tư</span>
                <h1 class="text-3xl sm:text-5xl font-black font-heading text-white mt-2 leading-tight">
                    TUYỆT TÁC <span class="font-editorial italic font-bold lux-text-foil">Quý Khách</span> QUAN TÂM
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 max-w-2xl leading-relaxed">
                    Lưu trữ các mẫu siêu xe và xe sang quý khách yêu thích để dễ dàng so sánh, đặt lịch lái thử riêng tư và giữ xe trực tuyến.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <span class="lux-badge-gold lux-tabular px-4 py-2 text-xs">
                    <i class="fa-solid fa-heart text-rose-400"></i>
                    <span>{{ $favorites->total() }} Xe Đã Lưu</span>
                </span>
                <a href="{{ route('vehicles.index') }}"
                   class="lux-btn-crystal lux-sheen px-4 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-2">
                    <i class="fa-solid fa-gem text-amber-400"></i>
                    <span>Khám Phá Thêm</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Khu vực hiển thị các mẫu xe đã lưu yêu thích -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($favorites->isEmpty())
        <!-- Trạng thái chưa có xe yêu thích -->
        <div class="lux-empty-state max-w-xl mx-auto" data-reveal data-lux-card>
            <div class="w-16 h-16 rounded-full bg-rose-500/15 border border-rose-500/30 flex items-center justify-center mx-auto mb-4 text-rose-400">
                <i class="fa-regular fa-heart text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold font-heading text-white">Chưa có mẫu xe nào trong danh sách yêu thích</h3>
            <p class="text-xs sm:text-base text-zinc-400 mt-2 leading-relaxed">
                Bấm vào biểu tượng trái tim trên bất kỳ mẫu xe nào trong kho AutoLux để lưu vào bộ sưu tập cá nhân của quý khách.
            </p>
            <a href="{{ route('vehicles.index') }}"
               class="lux-btn-gold lux-sheen inline-flex items-center gap-2 mt-6 px-8 py-3.5 rounded-full text-xs font-bold">
                <i class="fa-solid fa-gem"></i>
                <span>Khám Phá Bộ Sưu Tập Xe</span>
            </a>
        </div>
    @else
        <!-- Lưới thẻ các mẫu xe yêu thích & phân trang -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-group>
            @foreach($favorites as $fav)
                @php $vehicle = $fav->vehicle; @endphp
                @if($vehicle)
                    @php
                        $rawFuel = strtoupper((string) ($vehicle->variant->fuel_type ?? 'GASOLINE'));
                        $fuelLabel = $fuelLabels[$rawFuel] ?? 'Động cơ Xăng';
                    @endphp
                    <div data-reveal-item
                         data-lux-card
                         data-lux-tilt
                         class="lux-vehicle-card lux-glass rounded-3xl overflow-hidden group flex flex-col justify-between">
                        <div>
                            <div class="relative h-56 bg-zinc-900 overflow-hidden">
                                <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->title }}"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 fav-media-scrim pointer-events-none"></div>

                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                                    <span class="fav-photo-gold px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                                        {{ $vehicle->variant->model->brand->name }}
                                    </span>
                                    <span class="fav-photo-pill px-2.5 py-0.5 rounded-full text-[10px] font-bold lux-tabular">
                                        {{ $vehicle->manufacturing_year }}
                                    </span>
                                </div>

                                <div class="absolute top-3 right-3 flex flex-col gap-1.5 z-10">
                                    <form action="{{ route('favorites.toggle') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                                        <button type="submit" class="fav-photo-action text-rose-500" title="Bỏ yêu thích">
                                            <i class="fa-solid fa-heart text-xs"></i>
                                        </button>
                                    </form>
                                    <button type="button"
                                            onclick="addToCompare({{ $vehicle->id }})"
                                            class="fav-photo-action text-zinc-200 hover:text-amber-400"
                                            title="Thêm vào so sánh">
                                        <i class="fa-solid fa-code-compare text-xs"></i>
                                    </button>
                                </div>

                                <div class="absolute bottom-3 left-3 z-10">
                                    <span class="fav-photo-pill px-2.5 py-1 rounded-full text-[10px] font-semibold inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-location-dot text-amber-400"></i>
                                        <span>{{ $vehicle->showroom->name ?? 'Flagship Showroom' }}</span>
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <h3 class="text-base font-extrabold font-heading text-white group-hover:text-amber-400 transition-colors line-clamp-1" title="{{ $vehicle->title }}">
                                    {{ $vehicle->title }}
                                </h3>
                                <p class="text-xs text-zinc-400 mt-1 truncate">
                                    VIN: <span class="font-mono text-zinc-300">{{ $vehicle->vin }}</span> • {{ $vehicle->exterior_color }}
                                </p>

                                <div class="grid grid-cols-3 gap-1.5 mt-4 pt-4 border-t border-white/10 text-center text-[10px]">
                                    <div class="lux-spec-tile p-2 rounded-xl">
                                        <span class="block text-zinc-400">Mã Lực</span>
                                        <span class="font-bold text-amber-400 lux-tabular block mt-0.5">{{ $vehicle->variant->horsepower ?? 500 }} HP</span>
                                    </div>
                                    <div class="lux-spec-tile p-2 rounded-xl">
                                        <span class="block text-zinc-400">Odo</span>
                                        <span class="font-bold text-zinc-200 lux-tabular block mt-0.5">{{ number_format($vehicle->mileage) }} km</span>
                                    </div>
                                    <div class="lux-spec-tile p-2 rounded-xl">
                                        <span class="block text-zinc-400">Nhiên Liệu</span>
                                        <span class="font-bold text-zinc-200 truncate block mt-0.5" title="{{ $fuelLabel }}">{{ $fuelLabel }}</span>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <span class="text-[9px] uppercase font-bold text-zinc-400 tracking-wider">Giá Bán Niêm Yết</span>
                                    <p class="text-lg font-black font-heading lux-text-foil lux-tabular mt-0.5">
                                        {{ number_format($vehicle->selling_price, 0, ',', '.') }} VNĐ
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pt-0 flex gap-2.5">
                            <a href="{{ route('vehicles.show', $vehicle->id) }}"
                               class="lux-btn-crystal flex-grow py-2.5 rounded-xl text-xs font-bold text-center text-white">
                                Chi Tiết Xe
                            </a>
                            <a href="{{ route('reservations.create', ['vehicle_id' => $vehicle->id]) }}"
                               class="lux-btn-gold lux-sheen px-4 py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-lock text-[10px]"></i>
                                <span>Đặt Cọc</span>
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="fav-pagination mt-10 pt-6 border-t border-white/10">
            {{ $favorites->links() }}
        </div>
    @endif
</div>
@endsection
