@extends('layouts.app')

@section('title', 'Tin Tức & Sự Kiện Siêu Xe – AutoLux')

@push('styles')
<style>
    .journal-media-scrim {
        background: linear-gradient(180deg, rgba(6, 9, 15, 0.36) 0%, rgba(6, 9, 15, 0.04) 48%, rgba(6, 9, 15, 0.72) 100%);
    }
    .journal-photo-gold {
        background: linear-gradient(135deg, #F8E39E 0%, #DFB94A 52%, #C4921D 100%) !important;
        color: #090C12 !important;
        border: 1px solid rgba(255, 250, 232, 0.72) !important;
        box-shadow: 0 6px 16px -6px rgba(212, 175, 55, 0.55);
    }
    .journal-pagination nav a,
    .journal-pagination nav span[aria-current="page"] > span,
    .journal-pagination nav span[aria-disabled="true"] > span {
        border-color: var(--lux-glass-border) !important;
        background-color: var(--lux-surface-soft) !important;
        color: var(--lux-text-secondary) !important;
    }
    .journal-pagination nav span[aria-current="page"] > span {
        background: var(--lux-btn-gold-bg) !important;
        color: #090C12 !important;
        border-color: rgba(255, 248, 220, 0.65) !important;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
@php
    $categoryLabels = [
        'NEWS' => 'Sự Kiện & Tin Tức',
        'REVIEW' => 'Đánh Giá Chuyên Sâu',
        'GUIDE' => 'Cẩm Nang Sở Hữu',
        'PROMOTION' => 'Chính Sách Ưu Đãi',
    ];
@endphp

<!-- 1. Banner tiêu đề tạp chí AutoLux Journal -->
<section class="lux-page-banner" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">AutoLux Journal</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <span class="lux-eyebrow">AutoLux Journal • Ấn Phẩm Độc Quyền</span>
                <h1 class="text-3xl sm:text-5xl font-black font-heading text-white mt-2 leading-tight">
                    TIN TỨC, <span class="font-editorial italic font-bold lux-text-foil">Đánh Giá</span> &amp; SỰ KIỆN XE SANG
                </h1>
                <p class="text-xs sm:text-base text-zinc-400 mt-3 max-w-2xl leading-relaxed">
                    Cập nhật xu hướng công nghệ siêu xe mới nhất, phân tích kỹ thuật chuyên sâu và phóng sự các lễ bàn giao xe VIP tại hệ thống Flagship AutoLux.
                </p>
            </div>
            <span class="lux-badge-gold lux-tabular px-4 py-2 text-xs w-fit">
                <i class="fa-solid fa-newspaper"></i>
                <span>{{ $articles->total() }} Ấn Phẩm Biên Tập</span>
            </span>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- 2. Thanh lọc chuyên mục dạng chip tinh thể -->
    <div class="flex flex-wrap items-center gap-2.5 pb-6 mb-8 border-b border-white/10" data-reveal>
        <a href="{{ route('articles.index') }}"
           class="lux-chip {{ empty($category) ? 'is-active' : '' }}">
            <span>Tất Cả</span>
        </a>
        <a href="{{ route('articles.index', ['category' => 'NEWS']) }}"
           class="lux-chip {{ $category === 'NEWS' ? 'is-active' : '' }}">
            <span>Sự Kiện &amp; Tin Tức</span>
        </a>
        <a href="{{ route('articles.index', ['category' => 'REVIEW']) }}"
           class="lux-chip {{ $category === 'REVIEW' ? 'is-active' : '' }}">
            <span>Đánh Giá Chuyên Sâu</span>
        </a>
        <a href="{{ route('articles.index', ['category' => 'GUIDE']) }}"
           class="lux-chip {{ $category === 'GUIDE' ? 'is-active' : '' }}">
            <span>Cẩm Nang Sở Hữu Xe</span>
        </a>
        <a href="{{ route('articles.index', ['category' => 'PROMOTION']) }}"
           class="lux-chip {{ $category === 'PROMOTION' ? 'is-active' : '' }}">
            <span>Chính Sách Ưu Đãi</span>
        </a>
    </div>

    <!-- 3. Lưới hiển thị danh sách bài viết -->
    @if($articles->isEmpty())
        <div class="lux-empty-state max-w-xl mx-auto" data-reveal data-lux-card>
            <div class="w-16 h-16 rounded-full bg-amber-500/15 border border-amber-500/40 flex items-center justify-center mx-auto mb-4 text-amber-400">
                <i class="fa-regular fa-newspaper text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold font-heading text-white">Chưa có bài viết trong chuyên mục này</h3>
            <p class="text-xs sm:text-base text-zinc-400 mt-2 leading-relaxed">
                Ban biên tập AutoLux đang hoàn thiện các ấn phẩm mới nhất. Quý khách có thể khám phá toàn bộ bài viết hiện có.
            </p>
            <a href="{{ route('articles.index') }}"
               class="lux-btn-gold lux-sheen inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-full text-xs font-bold">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Xem Tất Cả Bài Viết</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-reveal-group>
            @foreach($articles as $art)
                @php
                    $catLabel = $categoryLabels[strtoupper((string) $art->category)] ?? $art->category;
                @endphp
                <a href="{{ route('articles.show', $art->slug) }}"
                   data-reveal-item
                   data-lux-card
                   data-lux-tilt
                   class="lux-glass lux-sheen rounded-3xl overflow-hidden group flex flex-col justify-between">
                    <div>
                        <div class="h-52 bg-zinc-900 overflow-hidden relative">
                            <img src="{{ $art->thumbnail_url }}" alt="{{ $art->title }}"
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 journal-media-scrim pointer-events-none"></div>
                            <span class="journal-photo-gold absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold">
                                {{ $catLabel }}
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-base font-extrabold font-heading text-white group-hover:text-amber-400 transition-colors line-clamp-2 leading-snug">
                                {{ $art->title }}
                            </h3>
                            <p class="text-xs text-zinc-400 mt-3 line-clamp-3 leading-relaxed">
                                {{ $art->summary }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 border-t border-white/10 text-[11px] text-zinc-400 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 lux-tabular">
                            <span>
                                <i class="fa-regular fa-calendar mr-1 text-amber-400"></i>
                                {{ $art->published_at ? $art->published_at->format('d/m/Y') : 'Mới cập nhật' }}
                            </span>
                            <span>
                                <i class="fa-regular fa-eye mr-1 text-amber-400"></i>{{ number_format($art->view_count) }}
                            </span>
                        </div>
                        <span class="font-bold text-amber-400 inline-flex items-center gap-1">
                            <span>Đọc</span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- 4. Phân trang danh sách bài viết -->
        <div class="journal-pagination mt-10 pt-6 border-t border-white/10">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
