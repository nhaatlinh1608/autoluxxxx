@extends('layouts.app')

@section('title', $article->title . ' – AutoLux')

@push('styles')
<style>
    .article-prose {
        font-size: 0.95rem;
        line-height: 1.92;
        color: var(--lux-text-secondary);
        letter-spacing: 0.005em;
    }
    .article-sapo-quote {
        position: relative;
        font-size: 1.12rem;
        line-height: 1.75;
        color: var(--lux-text);
    }
    .article-photo-gold {
        background: linear-gradient(135deg, #F8E39E 0%, #DFB94A 52%, #C4921D 100%) !important;
        color: #090C12 !important;
        border: 1px solid rgba(255, 250, 232, 0.72) !important;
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
    $catLabel = $categoryLabels[strtoupper((string) $article->category)] ?? $article->category;
    $authorName = $article->author->full_name ?? 'Ban Biên Tập AutoLux';
    $authorParts = preg_split('/\s+/', trim($authorName)) ?: ['A'];
    $authorInitials = strtoupper(
        mb_substr($authorParts[0] ?? 'A', 0, 1) .
        (count($authorParts) > 1 ? mb_substr(end($authorParts), 0, 1) : '')
    );
    $wordCount = str_word_count(strip_tags((string) $article->content));
    $readMinutes = max(2, (int) ceil($wordCount / 180));
@endphp

<!-- 1. Banner đường dẫn điều hướng & tiêu đề bài viết tạp chí -->
<section class="lux-page-banner" data-reveal>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-zinc-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <a href="{{ route('articles.index') }}" class="hover:text-amber-400 transition-colors">AutoLux Journal</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <a href="{{ route('articles.index', ['category' => $article->category]) }}" class="text-amber-400 font-semibold hover:text-amber-300">
                {{ $catLabel }}
            </a>
        </nav>

        <span class="lux-badge-gold mb-4">{{ $catLabel }}</span>

        <h1 class="text-2xl sm:text-4xl font-black font-heading text-white leading-tight mt-3">
            {{ $article->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-4 text-xs text-zinc-400 mt-6 pt-5 border-t border-white/10">
            <div class="flex items-center gap-2.5">
                <span class="lux-avatar-crest lux-avatar-crest--sm">{{ $authorInitials }}</span>
                <div>
                    <span class="block text-white font-semibold">{{ $authorName }}</span>
                    <span class="text-[11px] text-zinc-400">AutoLux Editorial Desk</span>
                </div>
            </div>
            <span class="text-zinc-500">•</span>
            <span class="lux-tabular">
                <i class="fa-regular fa-calendar text-amber-400 mr-1"></i>
                {{ $article->published_at ? $article->published_at->format('d/m/Y') : now()->format('d/m/Y') }}
            </span>
            <span class="text-zinc-500">•</span>
            <span class="lux-tabular">
                <i class="fa-regular fa-clock text-amber-400 mr-1"></i>
                {{ $readMinutes }} phút đọc
            </span>
            <span class="text-zinc-500">•</span>
            <span class="lux-tabular">
                <i class="fa-regular fa-eye text-amber-400 mr-1"></i>
                {{ number_format($article->view_count) }} lượt xem
            </span>
        </div>
    </div>
</section>

<!-- 2. Nội dung chi tiết bài viết -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <article class="lux-glass p-6 sm:p-12 rounded-3xl space-y-8" data-reveal>
        <!-- Ảnh đại diện bài viết trong khung triển lãm -->
        <div class="lux-stage-frame max-h-[450px]">
            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                 class="w-full h-full max-h-[450px] object-cover object-center">
        </div>

        <!-- Đoạn tóm tắt mở đầu (Sapô) phong cách biên tập -->
        <div class="lux-glass-gold p-6 sm:p-8 rounded-2xl border-l-4 border-amber-500">
            <span class="lux-eyebrow mb-2">Tóm Lược Biên Tập</span>
            <p class="font-editorial italic font-semibold article-sapo-quote mt-1">
                “{{ $article->summary }}”
            </p>
        </div>

        <div class="lux-divider"></div>

        <!-- Nội dung chi tiết bài viết dễ đọc ở cả Sáng & Tối -->
        <div class="article-prose space-y-5">
            {!! nl2br(e($article->content)) !!}
        </div>

        <div class="lux-divider pt-2"></div>

        <!-- Chân bài viết & điều hướng trải nghiệm -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <a href="{{ route('articles.index') }}"
               class="lux-btn-crystal px-5 py-2.5 rounded-full text-xs font-semibold inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left text-amber-400 text-[10px]"></i>
                <span>Quay Lại AutoLux Journal</span>
            </a>
            <a href="{{ route('vehicles.index') }}"
               class="lux-btn-gold lux-sheen px-6 py-2.5 rounded-full text-xs font-bold inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-gem"></i>
                <span>Khám Phá Kho Siêu Xe</span>
            </a>
        </div>
    </article>

    <!-- 3. Danh sách bài viết liên quan -->
    @if($relatedArticles->isNotEmpty())
        <div class="mt-16 pt-4">
            <div class="lux-divider mb-10"></div>
            <div class="mb-6" data-reveal>
                <span class="lux-eyebrow">Đọc Tiếp Cùng Chuyên Mục</span>
                <h3 class="text-2xl font-black font-heading text-white mt-1.5">
                    BÀI VIẾT <span class="font-editorial italic font-bold lux-text-foil">Liên Quan</span>
                </h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-reveal-group>
                @foreach($relatedArticles as $rel)
                    @php
                        $relCatLabel = $categoryLabels[strtoupper((string) $rel->category)] ?? $rel->category;
                    @endphp
                    <a href="{{ route('articles.show', $rel->slug) }}"
                       data-reveal-item
                       data-lux-card
                       data-lux-tilt
                       class="lux-glass lux-sheen rounded-3xl overflow-hidden group block">
                        <div class="h-36 bg-zinc-900 overflow-hidden relative">
                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="article-photo-gold absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                                {{ $relCatLabel }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h4 class="text-xs font-bold font-heading text-white group-hover:text-amber-400 transition-colors line-clamp-2 leading-snug">
                                {{ $rel->title }}
                            </h4>
                            <p class="text-[11px] text-zinc-400 mt-2 lux-tabular">
                                {{ $rel->published_at ? $rel->published_at->format('d/m/Y') : 'Mới cập nhật' }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
