@extends('layouts.home')

@section('title', 'Trang chủ')

@section('content')
@php
    $catBadge = fn (?string $slug) => match ($slug) {
        'hoc-tap' => 'bg-emerald-50 text-emerald-700',
        'doi-song' => 'bg-amber-50 text-amber-700',
        default => 'bg-blue-50 text-blue-600',
    };
    $fmtViews = fn (int $n) => $n >= 1000 ? number_format($n / 1000, 1).'K' : number_format($n);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 md:py-8 flex flex-col gap-8 md:gap-10">
    {{-- 1. HERO CAROUSEL BANNER --}}
    @if ($featuredPosts->isNotEmpty())
        <section class="w-full">
            <div class="relative w-full rounded-2xl overflow-hidden shadow-sm border border-slate-200 min-h-[340px] md:min-h-[400px] flex items-center group" id="hero-carousel">
                @foreach ($featuredPosts as $idx => $hero)
                    <div class="hero-slide w-full min-h-[340px] md:min-h-[400px] flex items-center relative {{ $idx === 0 ? '' : 'hidden' }}" data-slide="{{ $idx }}">
                        <div class="absolute inset-0 bg-slate-900">
                            @if ($hero->cover_url)
                                <img alt="{{ $hero->title }}" class="w-full h-full object-cover opacity-40 transition-transform duration-700 group-hover:scale-105" src="{{ $hero->cover_url }}">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/70 to-slate-900/30"></div>
                        </div>
                        <div class="relative z-10 max-w-2xl px-12 sm:px-16 md:px-20 py-10 flex flex-col items-start gap-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 border border-blue-400/30 text-xs font-semibold tracking-wide uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                {{ $hero->category?->name ?? 'Bài viết nổi bật' }}
                            </span>
                            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-tight line-clamp-2">
                                {{ $hero->title }}
                            </h1>
                            <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl line-clamp-2">
                                {{ $hero->excerpt_text }}
                            </p>
                            <div class="pt-2 flex items-center gap-4">
                                <a class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow-lg shadow-blue-600/30 transition-all hover:gap-3" href="{{ $hero->url }}">
                                    <span>Đọc bài viết</span>
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                </a>
                                <span class="text-xs text-slate-300 hidden sm:inline">{{ $hero->author?->name }} • {{ $fmtViews($hero->views) }} lượt xem</span>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($featuredPosts->count() > 1)
                    <button aria-label="Slide trước" id="hero-prev" type="button" class="absolute left-3 md:left-5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-md text-white flex items-center justify-center border border-white/20 transition-all hover:scale-110 active:scale-95 z-20">
                        <span class="material-symbols-outlined text-[22px]">chevron_left</span>
                    </button>
                    <button aria-label="Slide tiếp theo" id="hero-next" type="button" class="absolute right-3 md:right-5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-md text-white flex items-center justify-center border border-white/20 transition-all hover:scale-110 active:scale-95 z-20">
                        <span class="material-symbols-outlined text-[22px]">chevron_right</span>
                    </button>
                    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex items-center gap-2 z-20" id="hero-dots">
                        @foreach ($featuredPosts as $idx => $hero)
                            <button type="button" data-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}" class="hero-dot h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-7 bg-blue-500' : 'w-2 bg-white/40 hover:bg-white/70' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- 2. MAIN CONTENT AREA --}}
    <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" id="danh-sach-bai-viet">
        {{-- CỘT TRÁI (8 / 12): BÀI VIẾT MỚI NHẤT --}}
        <section class="lg:col-span-8 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
                <div class="flex items-center gap-2.5">
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600">
                        <span class="material-symbols-outlined text-[20px]">auto_stories</span>
                    </span>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">Bài viết mới nhất</h2>
                </div>

                <form method="GET" action="{{ route('home') }}#danh-sach-bai-viet" class="flex items-center gap-2 sm:gap-3 flex-wrap">
                    <div class="relative">
                        <select name="sort" onchange="this.form.submit()" class="appearance-none bg-white border border-slate-200 rounded-lg pl-3 pr-8 py-1.5 text-xs sm:text-sm font-medium text-slate-700 hover:border-slate-300 focus:outline-none focus:border-blue-600 cursor-pointer shadow-sm">
                            <option value="latest" @selected($sort === 'latest')>Mới nhất</option>
                            <option value="popular" @selected($sort === 'popular')>Xem nhiều nhất</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-[18px] text-slate-400 pointer-events-none">expand_more</span>
                    </div>
                    @if ($sort !== 'latest')
                        <a href="{{ route('home') }}#danh-sach-bai-viet" class="inline-flex items-center gap-1 text-xs sm:text-sm font-medium text-slate-500 hover:text-blue-600 transition-colors px-1 py-1">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                            <span>Xóa lọc</span>
                        </a>
                    @endif
                </form>
            </div>

            @if ($posts->isEmpty())
                <div class="bg-white rounded-xl border border-slate-200 p-10 text-center flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-[40px] text-slate-400">article</span>
                    <p class="text-slate-700 font-semibold">Chưa có bài viết nào trong chuyên mục này.</p>
                    <a href="{{ route('home') }}" class="text-sm text-blue-600 font-medium hover:underline">Xem tất cả bài viết</a>
                </div>
            @else
                @php $first = $posts->first(); @endphp
                {{-- FIRST ARTICLE: LARGE HORIZONTAL CARD --}}
                <article class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col md:flex-row items-stretch group">
                    <a href="{{ $first->url }}" class="md:w-5/12 relative aspect-[16/10] md:aspect-auto overflow-hidden bg-slate-100 block">
                        @if ($first->cover_url)
                            <img alt="{{ $first->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $first->cover_url }}">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-100 to-slate-200 flex items-center justify-center text-blue-600">
                                <span class="material-symbols-outlined text-[40px]">article</span>
                            </div>
                        @endif
                    </a>
                    <div class="md:w-7/12 p-5 sm:p-6 flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-2.5">
                            <div>
                                @if ($first->category)
                                    <a href="{{ $first->category->url }}" class="px-2.5 py-1 rounded-md font-semibold text-xs tracking-wide {{ $catBadge($first->category->slug) }}">
                                        {{ $first->category->name }}
                                    </a>
                                @endif
                            </div>
                            <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors leading-snug">
                                <a href="{{ $first->url }}">{{ $first->title }}</a>
                            </h3>
                            <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $first->excerpt_text }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-xs font-medium text-slate-500 pt-3 border-t border-slate-100">
                            <div class="flex items-center gap-4">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-slate-400">calendar_today</span>
                                    {{ $first->display_date->format('d/m/Y') }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-slate-400">visibility</span>
                                    {{ $fmtViews($first->views) }} lượt xem
                                </span>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- SUBSEQUENT ARTICLES (3-column grid on desktop, 2 on tablet, 1 on mobile) --}}
                @if ($posts->count() > 1)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 w-full">
                        @foreach ($posts->skip(1) as $post)
                            <article class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col group h-full">
                                <a href="{{ $post->url }}" class="relative w-full aspect-video overflow-hidden bg-slate-100 block">
                                    @if ($post->cover_url)
                                        <img alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $post->cover_url }}">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-50 to-slate-200 flex items-center justify-center text-blue-600">
                                            <span class="material-symbols-outlined text-[32px]">article</span>
                                        </div>
                                    @endif
                                </a>
                                <div class="p-5 flex flex-col flex-1 justify-between gap-4">
                                    <div class="flex flex-col gap-2">
                                        @if ($post->category)
                                            <div>
                                                <a href="{{ $post->category->url }}" class="px-2.5 py-0.5 rounded-md font-semibold text-xs {{ $catBadge($post->category->slug) }}">
                                                    {{ $post->category->name }}
                                                </a>
                                            </div>
                                        @endif
                                        <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                                            <a href="{{ $post->url }}">{{ $post->title }}</a>
                                        </h3>
                                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $post->excerpt_text }}</p>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs font-medium text-slate-500">
                                        <span class="inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[15px] text-slate-400">calendar_today</span>
                                            {{ $post->display_date->format('d/m/Y') }}
                                        </span>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[15px] text-slate-400">visibility</span>
                                            {{ $fmtViews($post->views) }} lượt xem
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="pt-4">{{ $posts->links() }}</div>
            @endif
        </section>

        {{-- CỘT PHẢI (4 / 12): RIGHT SIDEBAR --}}
        <aside class="lg:col-span-4 flex flex-col gap-6 w-full">
            {{-- WIDGET: XEM NHIỀU NHẤT --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-2 pb-1 border-b border-slate-100">
                    <span class="w-1 h-4 bg-blue-600 rounded-full"></span>
                    <h3 class="text-base font-bold text-slate-900 tracking-tight">Xem nhiều nhất</h3>
                </div>
                <div class="flex flex-col divide-y divide-slate-100">
                    @foreach ($popularPosts as $index => $pop)
                        <article class="flex items-start gap-3 py-3 first:pt-0 last:pb-0 group">
                            <span class="text-2xl font-black text-slate-300 group-hover:text-blue-600 transition-colors w-7 shrink-0 text-center leading-none mt-1">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="flex flex-col gap-1 min-w-0 flex-1">
                                <h4 class="text-xs sm:text-sm font-semibold text-slate-800 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ $pop->url }}">{{ $pop->title }}</a>
                                </h4>
                                <div class="flex items-center gap-1.5 text-slate-400 text-xs">
                                    <span class="material-symbols-outlined text-[14px]">visibility</span>
                                    <span>{{ $fmtViews($pop->views) }} lượt xem</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const slides = document.querySelectorAll('#hero-carousel .hero-slide');
        if (slides.length < 2) return;
        const dots = document.querySelectorAll('#hero-dots .hero-dot');
        let idx = 0;

        function show(n) {
            idx = (n + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('hidden', i !== idx));
            dots.forEach((d, i) => {
                d.className = 'hero-dot h-2 rounded-full transition-all cursor-pointer ' + (i === idx ? 'w-7 bg-blue-500' : 'w-2 bg-white/40 hover:bg-white/70');
            });
        }

        document.getElementById('hero-prev')?.addEventListener('click', () => show(idx - 1));
        document.getElementById('hero-next')?.addEventListener('click', () => show(idx + 1));
        dots.forEach(d => d.addEventListener('click', () => show(parseInt(d.dataset.dot, 10))));
        setInterval(() => show(idx + 1), 6500);
    })();
</script>
@endpush
