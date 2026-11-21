@extends('layouts.member')

@section('title', 'Tác giả: '.$author->name)

@section('content')
@php
    $fmtNum = fn (int $n) => $n >= 1000 ? number_format($n / 1000, 1).'K' : number_format($n);
@endphp

<div class="flex flex-col w-full">
    {{-- Author Profile Header --}}
    <section class="w-full bg-gradient-to-b from-surface-container-low via-surface to-surface pb-space-xl">
        <div class="max-w-[1200px] mx-auto px-margin">
            <nav aria-label="Breadcrumb" class="py-space-md flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
                <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Trang chủ</a>
                <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                <span>Tác giả</span>
                <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                <span class="text-on-surface font-semibold">{{ $author->name }}</span>
            </nav>

            <div class="relative bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden p-space-md sm:p-space-lg lg:p-space-xl">
                <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
                <div class="flex flex-col md:flex-row gap-space-lg items-start md:items-center relative z-10">
                    <div class="relative shrink-0">
                        <x-avatar :user="$author" size="w-28 h-28 sm:w-32 sm:h-32" text="text-4xl" class="shadow-md ring-4 ring-surface-container" />
                        @if ($author->isAdmin())
                            <span class="absolute bottom-1 right-1 bg-tertiary text-on-tertiary p-1 rounded-full shadow-sm flex items-center justify-center" title="Quản trị viên">
                                <span class="material-symbols-outlined text-[18px]">verified</span>
                            </span>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-space-sm mb-space-xs">
                            <h1 class="font-headline-lg text-headline-lg text-on-surface">{{ $author->name }}</h1>
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-fixed font-label-sm text-label-sm">
                                <span class="material-symbols-outlined text-[14px]">stars</span>
                                {{ $author->role_label }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                                Tham gia {{ $author->created_at->format('m/Y') }}
                            </span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mb-space-md">
                            {{ $author->bio ?: 'Thành viên chia sẻ kiến thức và bài viết kỹ thuật tại MyBlog.' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-y-2 gap-x-space-lg py-2">
                            <div class="flex items-center gap-space-xs text-on-surface">
                                <span class="material-symbols-outlined text-primary text-[20px]">article</span>
                                <span class="font-headline-sm text-headline-sm font-bold">{{ $author->posts_count }}</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">bài viết</span>
                            </div>
                            <div class="w-1.5 h-1.5 rounded-full bg-outline-variant hidden sm:block"></div>
                            <div class="flex items-center gap-space-xs text-on-surface">
                                <span class="material-symbols-outlined text-primary text-[20px]">visibility</span>
                                <span class="font-headline-sm text-headline-sm font-bold">{{ $fmtNum($totalViews) }}</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">lượt xem</span>
                            </div>
                            <div class="w-1.5 h-1.5 rounded-full bg-outline-variant hidden sm:block"></div>
                            <div class="flex items-center gap-space-xs text-on-surface">
                                <span class="material-symbols-outlined text-primary text-[20px]">groups</span>
                                <span class="font-headline-sm text-headline-sm font-bold" id="followers-count">{{ $author->followers_count }}</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">người theo dõi</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row md:flex-col gap-space-sm w-full md:w-auto shrink-0 pt-2 md:pt-0">
                        @auth
                            @if (auth()->id() === $author->id)
                                <a href="{{ route('profile.edit') }}" class="w-full sm:w-auto px-space-lg py-space-sm bg-surface-container-highest hover:bg-surface-container text-on-surface font-label-md text-label-md rounded-lg shadow-sm transition-all flex items-center justify-center gap-space-xs">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                    <span>Sửa hồ sơ</span>
                                </a>
                            @else
                                <button id="followBtn" data-url="{{ route('authors.follow', $author) }}" type="button"
                                        class="w-full sm:w-auto px-space-lg py-space-sm font-label-md text-label-md rounded-lg shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-space-xs {{ $isFollowing ? 'bg-surface-container-highest text-on-surface' : 'bg-primary hover:bg-primary-container text-on-primary' }}">
                                    <span class="material-symbols-outlined text-[18px]" id="followIcon">{{ $isFollowing ? 'check' : 'person_add' }}</span>
                                    <span id="followText">{{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi tác giả' }}</span>
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="w-full sm:w-auto px-space-lg py-space-sm bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md rounded-lg shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-space-xs">
                                <span class="material-symbols-outlined text-[18px]">person_add</span>
                                <span>Theo dõi tác giả</span>
                            </a>
                        @endauth

                        <button type="button" onclick="navigator.clipboard?.writeText(window.location.href); this.textContent='Đã chép liên kết'"
                                class="w-full sm:w-auto px-space-md py-2 rounded-lg bg-surface-container-high hover:bg-primary-fixed text-on-surface hover:text-primary transition-colors font-label-sm text-label-sm flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">share</span>
                            <span>Chia sẻ trang</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Author Articles --}}
    <section class="w-full max-w-[1200px] mx-auto px-margin -mt-space-md mb-space-xl">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md mb-space-lg pb-space-sm">
            <div class="flex items-baseline gap-space-xs">
                <h2 class="font-headline-md text-headline-md text-on-surface">Bài viết đã xuất bản</h2>
                <span class="font-label-md text-label-md text-on-surface-variant font-medium">({{ $posts->total() }} bài viết)</span>
            </div>

            @if ($categories->isNotEmpty())
                <div class="flex items-center gap-space-xs overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
                    <a href="{{ route('authors.show', $author) }}"
                       class="px-space-md py-1.5 rounded-full font-label-md text-label-md transition-colors whitespace-nowrap {{ ! $categorySlug ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
                        Tất cả
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('authors.show', [$author, 'category' => $cat->slug]) }}"
                           class="px-space-md py-1.5 rounded-full font-label-md text-label-md transition-colors whitespace-nowrap {{ $categorySlug === $cat->slug ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($posts->isEmpty())
            <div class="bg-surface-container-lowest rounded-xl p-space-xl text-center shadow-sm">
                <p class="font-body-md text-body-md text-on-surface-variant">Tác giả chưa có bài viết đã xuất bản nào.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                @foreach ($posts as $post)
                    <article class="group flex flex-col bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                        <a href="{{ $post->url }}" class="relative w-full h-48 overflow-hidden bg-surface-container block">
                            @if ($post->cover_url)
                                <img alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $post->cover_url }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-fixed to-surface-container flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[36px]">article</span>
                                </div>
                            @endif
                            @if ($post->category)
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-primary/90 backdrop-blur-md text-on-primary font-label-sm text-label-sm">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                            <span class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-inverse-surface/80 backdrop-blur-sm text-inverse-on-surface font-label-sm text-label-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">schedule</span> {{ $post->reading_time }} phút đọc
                            </span>
                        </a>
                        <div class="flex flex-col flex-1 p-space-md justify-between">
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2 mb-space-xs font-semibold">
                                    <a href="{{ $post->url }}">{{ $post->title }}</a>
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-space-md">{{ $post->excerpt_text }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-space-xs text-outline font-label-sm text-label-sm">
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                    {{ $post->display_date->format('d/m/Y') }}
                                </span>
                                <span class="flex items-center gap-1 text-on-surface-variant font-medium">
                                    <span class="material-symbols-outlined text-[16px] text-primary">visibility</span>
                                    {{ $fmtNum($post->views) }} lượt xem
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-space-xl flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-md">
                <div class="font-label-md text-label-md text-on-surface-variant">
                    Hiển thị <span class="font-semibold text-on-surface">{{ $posts->firstItem() }} - {{ $posts->lastItem() }}</span> trong số <span class="font-semibold text-on-surface">{{ $posts->total() }}</span> bài viết
                </div>
                <div>{{ $posts->links() }}</div>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('followBtn')?.addEventListener('click', async function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const res = await fetch(this.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (!res.ok) return;
        const data = await res.json();
        document.getElementById('followers-count').textContent = data.followers_count;
        document.getElementById('followIcon').textContent = data.following ? 'check' : 'person_add';
        document.getElementById('followText').textContent = data.following ? 'Đang theo dõi' : 'Theo dõi tác giả';
        this.className = 'w-full sm:w-auto px-space-lg py-space-sm font-label-md text-label-md rounded-lg shadow-sm transition-all flex items-center justify-center gap-space-xs '
            + (data.following ? 'bg-surface-container-highest text-on-surface' : 'bg-primary hover:bg-primary-container text-on-primary hover:shadow-md');
    });
</script>
@endpush
