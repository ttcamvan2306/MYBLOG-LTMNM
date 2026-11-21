@extends('layouts.reader')

@section('title', $q ? 'Tìm kiếm: '.$q : ($categorySlug ? 'Chuyên mục' : 'Khám phá bài viết'))

@section('content')
@php
    $activeCategory = $categories->firstWhere('slug', $categorySlug);
    $fmtViews = fn (int $n) => $n >= 1000 ? number_format($n / 1000, 1).'K' : number_format($n);
@endphp

<div class="flex flex-col w-full">
    {{-- Top Search & Quick Tag Bar --}}
    <section class="relative w-full bg-surface-container-low px-gutter py-space-xl overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-surface-variant/40 blur-3xl pointer-events-none"></div>
        <div class="max-w-5xl mx-auto relative z-10">
            <form action="{{ route('search') }}" method="GET" class="w-full bg-surface-container-lowest rounded-xl shadow-md p-space-xs flex flex-col md:flex-row items-center gap-space-xs transition-shadow duration-200 focus-within:shadow-xl" id="search-form">
                @if ($categorySlug)<input type="hidden" name="category" value="{{ $categorySlug }}">@endif
                @if ($time)<input type="hidden" name="time" value="{{ $time }}">@endif
                @if ($sort && $sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
                <div class="flex items-center w-full px-space-md py-space-xs gap-space-sm">
                    <span class="material-symbols-outlined text-primary text-[28px] select-none">search</span>
                    <input name="q" value="{{ $q }}" class="w-full bg-transparent border-0 font-headline-sm text-headline-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-0" id="search-input" placeholder="Nhập từ khóa tìm kiếm (vd: Laravel, Docker, Clean Code)..." type="text">
                    @if ($q)
                        <a href="{{ route('search', array_filter(['category' => $categorySlug])) }}" class="p-space-xs text-outline hover:text-on-surface rounded-full transition-colors flex items-center justify-center" title="Xóa từ khóa">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </a>
                    @endif
                </div>
                <div class="flex items-center justify-end w-full md:w-auto p-space-xs gap-space-xs">
                    <button class="w-full md:w-auto px-space-lg py-space-sm bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-space-xs whitespace-nowrap" type="submit">
                        <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                        <span>Tìm kiếm</span>
                    </button>
                </div>
            </form>

            @if ($popularTags->isNotEmpty())
                <div class="flex flex-wrap items-center gap-space-xs mt-space-md text-on-surface-variant">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline mr-space-xs">Gợi ý nhanh:</span>
                    @foreach ($popularTags as $t)
                        <a href="{{ route('search', ['tag' => $t]) }}"
                           class="px-space-sm py-1 font-label-sm text-label-sm rounded-full shadow-sm transition-all {{ $tag === $t ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest hover:bg-primary-container hover:text-on-primary text-primary' }}">
                            #{{ $t }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Main Content Stream --}}
    <section class="max-w-7xl mx-auto w-full px-gutter py-space-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md pb-space-lg">
            <div class="space-y-space-xs">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
                    @if ($q)
                        Kết quả tìm kiếm cho: <span class="text-primary font-bold">"{{ $q }}"</span>
                    @elseif ($tag)
                        Bài viết gắn thẻ: <span class="text-primary font-bold">#{{ $tag }}</span>
                    @elseif ($activeCategory)
                        Chuyên mục: <span class="text-primary font-bold">{{ $activeCategory->name }}</span>
                    @else
                        Tất cả bài viết
                    @endif
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-[18px] text-tertiary">check_circle</span>
                    <span>Tìm thấy <strong class="text-on-surface font-semibold">{{ $posts->total() }} bài viết</strong> phù hợp</span>
                </p>
            </div>
            @if ($q || $categorySlug || $tag || $time)
                <a href="{{ route('search') }}" class="inline-flex items-center gap-1.5 px-space-md py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors self-start md:self-auto">
                    <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                    <span>Xóa bộ lọc</span>
                </a>
            @endif
        </div>

        {{-- Filter & Sorting Toolbar --}}
        <form method="GET" action="{{ route('search') }}" class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-wrap items-center justify-between gap-space-md mb-space-lg">
            @if ($q)<input type="hidden" name="q" value="{{ $q }}">@endif
            @if ($tag)<input type="hidden" name="tag" value="{{ $tag }}">@endif
            <div class="flex flex-wrap items-center gap-space-md">
                <div class="flex items-center gap-space-xs">
                    <label class="font-label-sm text-label-sm text-outline uppercase tracking-wider" for="category-filter">Chuyên mục:</label>
                    <div class="relative">
                        <select name="category" id="category-filter" onchange="this.form.submit()" class="appearance-none bg-surface-container-low border-0 text-on-surface font-label-md text-label-md pl-space-md pr-8 py-space-xs rounded-lg focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer hover:bg-surface-container transition-colors">
                            <option value="">Tất cả chuyên mục</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }} ({{ $cat->posts_count }})</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
                    </div>
                </div>
                <div class="flex items-center gap-space-xs">
                    <label class="font-label-sm text-label-sm text-outline uppercase tracking-wider" for="time-filter">Thời gian:</label>
                    <div class="relative">
                        <select name="time" id="time-filter" onchange="this.form.submit()" class="appearance-none bg-surface-container-low border-0 text-on-surface font-label-md text-label-md pl-space-md pr-8 py-space-xs rounded-lg focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer hover:bg-surface-container transition-colors">
                            <option value="" @selected(! $time)>Mọi thời điểm</option>
                            <option value="30days" @selected($time === '30days')>30 ngày qua</option>
                            <option value="year" @selected($time === 'year')>Năm nay ({{ date('Y') }})</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">expand_more</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-space-xs">
                <label class="font-label-sm text-label-sm text-outline uppercase tracking-wider" for="sort-filter">Sắp xếp:</label>
                <div class="relative">
                    <select name="sort" id="sort-filter" onchange="this.form.submit()" class="appearance-none bg-surface-container-low border-0 text-on-surface font-label-md text-label-md pl-space-md pr-8 py-space-xs rounded-lg focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer hover:bg-surface-container transition-colors">
                        <option value="latest" @selected($sort === 'latest')>Mới nhất</option>
                        <option value="popular" @selected($sort === 'popular')>Xem nhiều nhất</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[18px]">sort</span>
                </div>
            </div>
        </form>

        @if ($posts->isNotEmpty())
            <div class="space-y-space-lg">
                <div class="flex flex-col gap-space-md">
                    @foreach ($posts as $post)
                        <article class="group bg-surface-container-lowest rounded-none border border-surface-container-high shadow-sm hover:shadow-md transition-all duration-200 flex flex-col sm:flex-row sm:h-52 overflow-hidden">
                            <a href="{{ $post->url }}" class="sm:w-72 md:w-80 h-48 sm:h-full relative overflow-hidden flex-shrink-0 bg-surface-container block">
                                @if ($post->cover_url)
                                    <img alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="{{ $post->cover_url }}">
                                @else
                                    <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-primary-fixed to-surface-container flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined text-[36px]">article</span>
                                    </div>
                                @endif
                                @if ($post->category)
                                    <span class="absolute top-space-sm left-space-sm z-10 px-space-sm py-1 bg-surface-container-lowest/90 backdrop-blur-md text-primary font-label-sm text-label-sm shadow-sm">
                                        {{ $post->category->name }}
                                    </span>
                                @endif
                            </a>
                            <div class="p-space-lg flex flex-col justify-between flex-1 min-w-0">
                                <div class="space-y-space-xs">
                                    <div class="flex items-start justify-between gap-space-md">
                                        <h2 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2">
                                            <a href="{{ $post->url }}">{{ $post->title }}</a>
                                        </h2>
                                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-outline shrink-0 pt-0.5">
                                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                            {{ $post->display_date->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <a href="{{ $post->url }}" class="block font-body-sm text-body-sm text-on-surface-variant line-clamp-2">{{ $post->excerpt_text }}</a>
                                </div>
                                <div class="pt-space-md flex items-center justify-between gap-space-sm">
                                    @if ($post->author)
                                        <a href="{{ $post->author->profile_url }}" class="flex items-center gap-space-xs hover:text-primary transition-colors">
                                            <x-avatar :user="$post->author" size="w-6 h-6" text="text-[11px]" />
                                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $post->author->name }}</span>
                                        </a>
                                    @endif
                                    <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-outline ml-auto">
                                        <span class="material-symbols-outlined text-[14px]">visibility</span>
                                        {{ $fmtViews($post->views) }} lượt xem
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Hiển thị <span class="font-semibold text-on-surface">{{ $posts->firstItem() }} - {{ $posts->lastItem() }}</span> trong tổng số <span class="font-semibold text-on-surface">{{ $posts->total() }}</span> kết quả
                    </p>
                    <div>{{ $posts->links() }}</div>
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="my-space-lg">
                <div class="bg-surface-container-lowest rounded-xl shadow-md p-space-xl max-w-3xl mx-auto text-center relative overflow-hidden">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-surface-container-low -z-0 pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-24 h-24 mb-space-md rounded-full bg-surface-container-low flex items-center justify-center text-primary">
                            <svg class="w-14 h-14" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <circle class="text-primary" cx="21" cy="21" r="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></circle>
                                <path class="text-primary" d="M30.5 30.5L40 40" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5"></path>
                                <path class="text-outline" d="M17 19H25" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
                                <path class="text-outline" d="M21 15V23" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <span class="px-space-sm py-1 bg-error-container text-on-error-container font-label-sm text-label-sm rounded-full mb-space-sm font-semibold">0 kết quả khớp</span>
                        <h2 class="font-headline-md text-headline-md text-on-surface mb-space-xs font-bold">Không tìm thấy bài viết nào phù hợp</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-lg mb-space-lg">
                            Hệ thống không tìm thấy bài viết nào khớp với bộ lọc hiện tại. Hãy thử điều chỉnh từ khóa hoặc chuyên mục.
                        </p>
                        <div class="w-full bg-surface-container-low rounded-xl p-space-md text-left mb-space-lg">
                            <h3 class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-space-xs mb-space-xs">
                                <span class="material-symbols-outlined text-[20px] text-primary">lightbulb</span>
                                <span>Gợi ý để tìm kiếm hiệu quả hơn:</span>
                            </h3>
                            <ul class="space-y-space-xs font-body-sm text-body-sm text-on-surface-variant pl-space-md list-disc marker:text-primary">
                                <li>Kiểm tra lại lỗi chính tả hoặc khoảng trắng dư thừa trong từ khóa.</li>
                                <li>Thử sử dụng các từ khóa tổng quát hơn (ví dụ: <code class="font-code-inline text-code-inline bg-surface-container-lowest px-1.5 py-0.5 rounded text-primary">laravel</code>, <code class="font-code-inline text-code-inline bg-surface-container-lowest px-1.5 py-0.5 rounded text-primary">docker</code>).</li>
                                <li>Xóa bộ lọc thời gian hoặc chọn tất cả chuyên mục.</li>
                            </ul>
                        </div>
                        <div class="flex flex-wrap items-center justify-center gap-space-sm w-full">
                            <a href="{{ route('search') }}" class="px-space-lg py-space-sm bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-sm transition-all flex items-center gap-space-xs">
                                <span class="material-symbols-outlined text-[18px]">replay</span>
                                <span>Xem tất cả bài viết</span>
                            </a>
                            <a class="px-space-lg py-space-sm bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md rounded-lg shadow-sm transition-all flex items-center gap-space-xs" href="{{ route('home') }}">
                                <span class="material-symbols-outlined text-[18px]">home</span>
                                <span>Quay lại trang chủ</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
