@extends('layouts.app')

@section('title', $policy['title'] . ' – AutoLux')

@push('styles')
<style>
    .policy-toc-link {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.55rem 0.75rem;
        border-radius: 0.75rem;
        font-size: 0.76rem;
        color: var(--lux-text-muted);
        border: 1px solid transparent;
        transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }
    .policy-toc-link:hover {
        color: var(--gold-champagne);
        background: rgba(212, 175, 55, 0.10);
        border-color: rgba(243, 217, 139, 0.22);
    }
    html.light .policy-toc-link:hover {
        color: #8A5F0B;
        background: rgba(232, 197, 104, 0.20);
        border-color: rgba(180, 134, 34, 0.28);
    }
    .policy-switch-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.55rem 0.75rem;
        border-radius: 0.75rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--lux-text-secondary);
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }
    .policy-switch-link:hover {
        border-color: rgba(243, 217, 139, 0.28);
        color: var(--gold-champagne);
    }
    .policy-switch-link.is-current {
        background: rgba(212, 175, 55, 0.14);
        border-color: rgba(243, 217, 139, 0.36);
        color: var(--gold-light);
    }
    html.light .policy-switch-link.is-current {
        background: rgba(232, 197, 104, 0.26);
        border-color: rgba(180, 134, 34, 0.42);
        color: #8A5F0B;
    }
</style>
@endpush

@section('content')
{{-- 1. Phần đầu trang chính sách / hướng dẫn mua hàng và thanh điều hướng breadcrumb --}}
<section class="lux-page-banner" data-reveal>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Trang Chủ</a>
            <i class="fa-solid fa-chevron-right text-[8px] text-zinc-500"></i>
            <span class="text-white font-medium">{{ $policy['title'] }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center gap-6">
            <div class="lux-glass-gold w-16 h-16 rounded-2xl text-amber-400 flex items-center justify-center shrink-0">
                <i class="fa-solid {{ $policy['icon'] }} text-2xl"></i>
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="lux-eyebrow">{{ $policy['eyebrow'] }}</span>
                    <span class="lux-chip lux-tabular text-[11px]">
                        <i class="fa-regular fa-clock text-amber-400"></i>
                        <span>Cập nhật {{ $policy['updatedAt'] }}</span>
                    </span>
                </div>
                <h1 class="mt-2 text-3xl sm:text-5xl font-black font-heading text-white leading-tight">
                    {{ $policy['title'] }}
                </h1>
                <p class="mt-3 max-w-3xl text-xs sm:text-base leading-relaxed text-zinc-400">
                    {{ $policy['description'] }}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- 2. Nội dung chính sách và mục lục điều hướng nhanh giữa các văn bản quy định --}}
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {{-- Cột trái: Mục lục các điều khoản và danh sách chuyển nhanh văn bản AutoLux --}}
        <aside class="lg:col-span-4" data-reveal>
            <div class="lux-glass-gold rounded-3xl p-6 lg:sticky lg:top-28" data-lux-card>
                <span class="lux-eyebrow mb-4">Mục Lục Điều Khoản</span>
                <nav class="space-y-1 mt-2">
                    @foreach($policy['sections'] as $index => $section)
                        <a href="#section-{{ $index + 1 }}" class="policy-toc-link">
                            <span class="text-[10px] font-black text-amber-400 lux-tabular shrink-0">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="truncate">{{ $section['title'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="lux-divider"></div>

                {{-- Thanh chuyển nhanh giữa 4 tài liệu chính thức của hệ thống AutoLux --}}
                <p class="text-[10px] uppercase tracking-widest font-bold text-zinc-400 mb-3">Văn Bản AutoLux</p>
                <div class="space-y-1.5">
                    <a href="{{ route('policies.buying-guide') }}"
                       class="policy-switch-link {{ request()->routeIs('policies.buying-guide') ? 'is-current' : '' }}">
                        <span>Hướng Dẫn Mua Hàng</span>
                        <i class="fa-solid fa-chevron-right text-[9px]"></i>
                    </a>
                    <a href="{{ route('policies.terms') }}"
                       class="policy-switch-link {{ request()->routeIs('policies.terms') ? 'is-current' : '' }}">
                        <span>Điều Khoản Dịch Vụ</span>
                        <i class="fa-solid fa-chevron-right text-[9px]"></i>
                    </a>
                    <a href="{{ route('policies.privacy') }}"
                       class="policy-switch-link {{ request()->routeIs('policies.privacy') ? 'is-current' : '' }}">
                        <span>Chính Sách Bảo Mật</span>
                        <i class="fa-solid fa-chevron-right text-[9px]"></i>
                    </a>
                    <a href="{{ route('policies.delivery') }}"
                       class="policy-switch-link {{ request()->routeIs('policies.delivery') ? 'is-current' : '' }}">
                        <span>Quy Trình Giao Xe</span>
                        <i class="fa-solid fa-chevron-right text-[9px]"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Cột phải: Chi tiết các điều khoản chính sách và khối hỗ trợ -->
        <article class="lg:col-span-8 space-y-6" data-reveal-group>
            @foreach($policy['sections'] as $index => $section)
                <section id="section-{{ $index + 1 }}"
                         data-reveal-item
                         data-lux-card
                         class="scroll-mt-28 lux-glass rounded-3xl p-6 sm:p-8">
                    <div class="flex items-start gap-4">
                        <span class="w-10 h-10 rounded-2xl bg-amber-500/15 border border-amber-500/40 text-amber-400 flex items-center justify-center text-xs font-black lux-tabular shrink-0">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-lg sm:text-xl font-extrabold font-heading text-white leading-snug">
                                {{ $section['title'] }}
                            </h2>

                            @if(!empty($section['paragraphs']))
                                <div class="mt-4 space-y-3 text-sm leading-relaxed text-zinc-300">
                                    @foreach($section['paragraphs'] as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($section['items']))
                                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-zinc-300">
                                    @foreach($section['items'] as $item)
                                        <li class="flex items-start gap-3">
                                            <i class="fa-solid fa-circle-check text-amber-400 text-xs mt-1.5 shrink-0"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </section>
            @endforeach

            <div class="lux-spotlight-band lux-glass-gold rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5" data-reveal data-lux-card>
                <div>
                    <span class="lux-eyebrow">Hỗ Trợ Pháp Lý &amp; Giao Dịch</span>
                    <h2 class="text-lg font-bold font-heading text-white mt-1.5">
                        Cần Chuyên Viên AutoLux <span class="font-editorial italic font-bold lux-text-foil">Giải Đáp Thêm?</span>
                    </h2>
                    <p class="text-xs text-zinc-400 mt-1.5 leading-relaxed">
                        Đội ngũ cố vấn cao cấp luôn sẵn sàng hỗ trợ chi tiết về chính sách đặt cọc, hợp đồng và quy trình bàn giao xe.
                    </p>
                </div>
                <a href="{{ route('test-drive.create') }}"
                   class="lux-btn-gold lux-sheen shrink-0 px-6 py-3.5 rounded-full text-xs font-bold text-center inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-headset"></i>
                    <span>Liên Hệ Tư Vấn</span>
                </a>
            </div>
        </article>
    </div>
</section>
@endsection
