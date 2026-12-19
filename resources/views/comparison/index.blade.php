@extends('layouts.app')

@section('title', 'So Sánh Chi Tiết Siêu Xe – AutoLux')

@push('styles')
<style>
    .cmp-sticky-col {
        position: sticky;
        left: 0;
        z-index: 5;
        background: rgba(9, 13, 23, 0.96);
        border-right: 1px solid rgba(243, 217, 139, 0.14);
    }
    html.light .cmp-sticky-col {
        background: #FAF5E8 !important;
        border-right-color: rgba(180, 134, 34, 0.22) !important;
    }
    .cmp-highlight-row td {
        background: rgba(212, 175, 55, 0.06);
    }
    html.light .cmp-highlight-row td {
        background: rgba(243, 217, 139, 0.16) !important;
    }
    .cmp-photo-gold {
        background: linear-gradient(135deg, #F8E39E 0%, #DFB94A 52%, #C4921D 100%) !important;
        color: #090C12 !important;
        border: 1px solid rgba(255, 250, 232, 0.68) !important;
    }
    .cmp-remove-btn {
        width: 1.85rem;
        height: 1.85rem;
        border-radius: 9999px;
        background: rgba(8, 12, 20, 0.82) !important;
        color: #E2E8F0 !important;
        border: 1px solid rgba(255, 244, 204, 0.24) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }
    .cmp-remove-btn:hover {
        transform: scale(1.08);
        color: #FB7185 !important;
        border-color: rgba(251, 113, 133, 0.6) !important;
    }
    .cmp-th-label {
        vertical-align: bottom;
    }
    .cmp-th-label p {
        font-weight: 400;
        text-transform: none;
        letter-spacing: normal;
    }
    .cmp-th-vehicle {
        min-width: 260px;
        vertical-align: top;
        text-transform: none;
        letter-spacing: normal;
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

    $compareCount = $vehicles->count();
    $maxHp = $compareCount > 1 ? $vehicles->max(fn($v) => (int) ($v->variant->horsepower ?? 0)) : null;
    $minPrice = $compareCount > 1 ? $vehicles->min(fn($v) => (float) $v->selling_price) : null;
@endphp

<!-- 1. Banner tiêu đề trang so sánh -->
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">So Sánh Siêu Xe</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <span class="lux-eyebrow">Bảng Đối Chiếu Thông Số</span>
                <h1 class="text-3xl sm:text-5xl font-black font-heading text-white mt-2 leading-tight">
                    SO SÁNH <span class="font-editorial italic font-bold lux-text-foil">Tuyệt Tác</span> ĐẲNG CẤP
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 max-w-2xl leading-relaxed">
                    Đặt tối đa 4 siêu phẩm cạnh nhau để đối chiếu chi tiết động cơ, sức mạnh, trang bị và giá niêm yết chính hãng.
                </p>
            </div>

            @if($vehicles->isNotEmpty())
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <span class="lux-badge-gold lux-tabular px-3.5 py-2 text-xs">
                        <i class="fa-solid fa-code-compare"></i>
                        <span>{{ $compareCount }} / 4 Mẫu Xe</span>
                    </span>
                    @if($compareCount < 4)
                        <a href="{{ route('vehicles.index') }}"
                           class="lux-btn-crystal lux-sheen px-4 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-plus text-amber-400"></i>
                            <span>Thêm Xe So Sánh</span>
                        </a>
                    @endif
                    <a href="{{ route('comparison.clear') }}"
                       class="lux-badge-ruby px-4 py-2 text-xs font-bold hover:brightness-110 transition-all inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Xoá Toàn Bộ</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- 2. Khu vực bảng so sánh thông số kỹ thuật -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($vehicles->isEmpty())
        <!-- Trạng thái chưa có xe nào trong danh sách so sánh -->
        <div class="lux-empty-state max-w-xl mx-auto" data-reveal data-lux-card>
            <div class="w-16 h-16 rounded-full bg-amber-500/15 border border-amber-500/40 flex items-center justify-center mx-auto mb-4 text-amber-400">
                <i class="fa-solid fa-code-compare text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold font-heading text-white">Chưa có mẫu xe nào trong bảng so sánh</h3>
            <p class="text-xs sm:text-base text-zinc-400 mt-2 leading-relaxed">
                Quý khách hãy duyệt qua bộ sưu tập siêu xe và bấm vào biểu tượng so sánh để đặt tối đa 4 mẫu xe cạnh nhau.
            </p>
            <a href="{{ route('vehicles.index') }}"
               class="lux-btn-gold lux-sheen inline-flex items-center gap-2 mt-6 px-8 py-3.5 rounded-full text-xs font-bold">
                <i class="fa-solid fa-gem"></i>
                <span>Khám Phá Bộ Sưu Tập Xe</span>
            </a>
        </div>
    @else
        <!-- Bảng so sánh chi tiết các mẫu xe đã chọn -->
        <div class="lux-table-wrap lux-glass-gold rounded-3xl overflow-hidden" data-reveal>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr>
                            <th class="cmp-sticky-col cmp-th-label p-5 w-48">
                                <span class="lux-eyebrow">Tiêu Chí</span>
                                <p class="text-[11px] text-zinc-400 mt-2 leading-relaxed">
                                    Các thông số vượt trội được đánh dấu nổi bật tự động.
                                </p>
                            </th>
                            @foreach($vehicles as $v)
                                <th class="cmp-th-vehicle p-5 min-w-[240px]">
                                    <div class="relative">
                                        <div class="relative h-36 rounded-2xl overflow-hidden bg-zinc-900 mb-3 border border-white/10">
                                            <img src="{{ $v->thumbnail_url }}" alt="{{ $v->title }}"
                                                 class="w-full h-full object-cover object-center">
                                            <span class="cmp-photo-gold absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                                                {{ $v->variant->model->brand->name }}
                                            </span>
                                            <form action="{{ route('comparison.remove') }}" method="POST" class="absolute top-2.5 right-2.5">
                                                @csrf
                                                <input type="hidden" name="vehicle_id" value="{{ $v->id }}">
                                                <button type="submit" class="cmp-remove-btn" title="Xoá khỏi so sánh">
                                                    <i class="fa-solid fa-xmark text-xs"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <h4 class="font-extrabold font-heading text-white text-sm line-clamp-1" title="{{ $v->title }}">
                                            {{ $v->title }}
                                        </h4>

                                        <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                            <p class="font-black font-heading lux-text-foil lux-tabular text-base">
                                                {{ number_format($v->selling_price, 0, ',', '.') }} VNĐ
                                            </p>
                                            @if($minPrice !== null && (float) $v->selling_price === (float) $minPrice)
                                                <span class="lux-badge-emerald text-[9px]">Giá Tối Ưu</span>
                                            @endif
                                        </div>

                                        <div class="mt-4 flex gap-2">
                                            <a href="{{ route('vehicles.show', $v->id) }}"
                                               class="lux-btn-crystal flex-grow py-2 rounded-xl text-center text-[11px] font-bold text-white">
                                                Chi Tiết
                                            </a>
                                            <a href="{{ route('reservations.create', ['vehicle_id' => $v->id]) }}"
                                               class="lux-btn-gold lux-sheen px-3.5 py-2 rounded-xl text-center text-[11px] font-bold inline-flex items-center justify-center gap-1">
                                                <i class="fa-solid fa-lock text-[9px]"></i>
                                                <span>Đặt Cọc</span>
                                            </a>
                                        </div>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Thương Hiệu</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 font-bold text-white">{{ $v->variant->model->brand->name }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Năm Sản Xuất</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 lux-tabular font-semibold">{{ $v->manufacturing_year }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Động Cơ</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 font-semibold">{{ $v->variant->engine ?? 'Đang cập nhật' }}</td>
                            @endforeach
                        </tr>
                        <tr class="cmp-highlight-row">
                            <td class="cmp-sticky-col p-4 font-bold text-amber-400">
                                <i class="fa-solid fa-gauge-high mr-1.5"></i> Công Suất Cực Đại
                            </td>
                            @foreach($vehicles as $v)
                                @php $hp = (int) ($v->variant->horsepower ?? 0); @endphp
                                <td class="p-4 lux-tabular">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-black text-amber-400 text-sm">{{ $hp ?: 'N/A' }} HP</span>
                                        @if($maxHp !== null && $hp === $maxHp && $hp > 0)
                                            <span class="lux-badge-gold text-[9px]">
                                                <i class="fa-solid fa-crown text-[8px]"></i> Mạnh Nhất
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Mô-men Xoắn</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 lux-tabular font-semibold">{{ $v->variant->torque ?? 'Đang cập nhật' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Hộp Số</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200">{{ $v->variant->transmission ?? 'Tự động' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Hệ Dẫn Động</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 font-semibold">{{ $v->variant->drivetrain ?? 'AWD' }}</td>
                            @endforeach
                        </tr>
                        <tr class="cmp-highlight-row">
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-300">
                                <i class="fa-solid fa-gas-pump mr-1.5 text-amber-400"></i> Loại Nhiên Liệu
                            </td>
                            @foreach($vehicles as $v)
                                @php
                                    $rawFuel = strtoupper((string) ($v->variant->fuel_type ?? 'GASOLINE'));
                                    $fuelLabel = $fuelLabels[$rawFuel] ?? 'Động cơ Xăng';
                                @endphp
                                <td class="p-4">
                                    <span class="lux-badge-platinum">{{ $fuelLabel }}</span>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Số Chỗ Ngồi</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 lux-tabular">{{ $v->variant->seat_count ?? 5 }} Chỗ</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Màu Ngoại / Nội Thất</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 leading-relaxed">
                                    <span class="font-semibold text-white block">{{ $v->exterior_color }}</span>
                                    <span class="text-[11px] text-zinc-400">{{ $v->interior_color }}</span>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Bảo Hành Chính Hãng</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 font-semibold">{{ $v->variant->warranty_period ?? '3 Năm' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="cmp-sticky-col p-4 font-bold text-zinc-400">Vị Trí Trưng Bày</td>
                            @foreach($vehicles as $v)
                                <td class="p-4 text-zinc-200 font-semibold">
                                    <i class="fa-solid fa-location-dot text-amber-400 mr-1"></i>
                                    {{ $v->showroom->name ?? 'Flagship' }} ({{ $v->showroom->city ?? 'TP.HCM' }})
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
