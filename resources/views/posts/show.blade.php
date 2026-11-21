@extends('layouts.reader')

@section('title', $post->title)

@section('content')
@php
    $fmtViews = fn (int $n) => $n >= 1000 ? number_format($n / 1000, 1).'K' : number_format($n);
@endphp

<div class="flex flex-col w-full">
    {{-- Reading Progress Bar --}}
    <div class="fixed top-16 left-0 right-0 h-1 bg-surface-container z-40 pointer-events-none" id="reading-progress-container">
        <div class="h-full bg-primary-container transition-all duration-150 ease-out" id="reading-progress" style="width: 0%;"></div>
    </div>

    @if (! $isPublished)
        <div class="w-full bg-secondary-container text-on-secondary-fixed py-2.5 px-gutter text-center font-label-md text-label-md">
            Chế độ xem trước — Trạng thái bài viết hiện tại: <strong>{{ $post->status_label }}</strong> (chỉ tác giả và quản trị viên thấy được).
        </div>
    @endif

    <div class="max-w-7xl mx-auto px-gutter py-space-md w-full">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant mb-space-md flex-wrap">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[18px]">home</span>
                <span>Trang chủ</span>
            </a>
            @if ($post->category)
                <span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ $post->category->url }}">{{ $post->category->name }}</a>
            @endif
            <span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
            <span class="text-on-surface font-label-md text-label-md truncate max-w-[280px] sm:max-w-md">{{ $post->title }}</span>
        </nav>

        {{-- Header Section --}}
        <header class="space-y-space-md mb-space-lg">
            <div class="flex items-center flex-wrap gap-space-sm">
                @if ($post->category)
                    <a href="{{ $post->category->url }}" class="px-3 py-1 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm uppercase tracking-wider font-semibold hover:bg-primary/15 transition-colors">
                        {{ $post->category->name }}
                    </a>
                @endif
                @foreach (array_slice($post->tag_list, 0, 2) as $t)
                    <a href="{{ route('search', ['tag' => $t]) }}" class="px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-secondary hover:text-primary transition-colors">#{{ $t }}</a>
                @endforeach
            </div>

            <h1 class="font-display-mobile sm:font-display text-display-mobile sm:text-display text-on-surface max-w-4xl tracking-tight leading-tight">
                {{ $post->title }}
            </h1>

            @if ($post->excerpt)
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">{{ $post->excerpt }}</p>
            @endif

            {{-- Metadata & Action Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-space-md py-space-sm">
                <div class="flex items-center gap-space-md">
                    @if ($post->author)
                        <a href="{{ $post->author->profile_url }}">
                            <x-avatar :user="$post->author" size="w-11 h-11" class="shadow-sm ring-2 ring-primary/20" />
                        </a>
                        <div>
                            <div class="flex items-center gap-2">
                                <a class="font-label-md text-label-md text-on-surface font-bold hover:text-primary transition-colors" href="{{ $post->author->profile_url }}">{{ $post->author->name }}</a>
                                @if ($post->author->isAdmin())
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-surface-container-high text-primary">Admin</span>
                                @endif
                            </div>
                            <div class="flex items-center flex-wrap gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
                                <time datetime="{{ $post->display_date->toDateString() }}">{{ $post->display_date->format('d/m/Y') }}</time>
                                <span>•</span>
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                                    {{ $post->reading_time }} phút đọc
                                </span>
                                <span>•</span>
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    {{ $fmtViews($post->views) }} lượt xem
                                </span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Like, Bookmark, Copy Link --}}
                <div class="flex items-center gap-space-xs">
                    @if ($isPublished)
                        @auth
                            <button id="btn-like" data-url="{{ route('posts.like', $post) }}" type="button"
                                    class="h-9 px-3 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-all flex items-center gap-1.5 shadow-sm font-label-md text-label-md {{ $isLiked ? 'text-error' : 'text-on-surface-variant hover:text-error' }}"
                                    title="Thích bài viết">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ $isLiked ? 1 : 0 }};">favorite</span>
                                <span id="like-count">{{ $post->likes_count }}</span>
                            </button>
                            <button id="btn-bookmark" data-url="{{ route('posts.bookmark', $post) }}" type="button"
                                    class="w-9 h-9 rounded-lg bg-surface-container-lowest hover:bg-surface-container transition-all flex items-center justify-center shadow-sm {{ $isBookmarked ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }}"
                                    title="{{ $isBookmarked ? 'Bỏ lưu bài viết' : 'Lưu bài viết' }}">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' {{ $isBookmarked ? 1 : 0 }};">bookmark</span>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="h-9 px-3 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant hover:text-error transition-all flex items-center gap-1.5 shadow-sm font-label-md text-label-md" title="Đăng nhập để thích bài viết">
                                <span class="material-symbols-outlined text-[20px]">favorite</span>
                                <span>{{ $post->likes_count }}</span>
                            </a>
                            <a href="{{ route('login') }}" class="w-9 h-9 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant hover:text-primary transition-all flex items-center justify-center shadow-sm" title="Đăng nhập để lưu bài viết">
                                <span class="material-symbols-outlined text-[20px]">bookmark</span>
                            </a>
                        @endauth
                    @endif
                    <button aria-label="Sao chép liên kết" class="w-9 h-9 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant hover:text-primary transition-all flex items-center justify-center shadow-sm" id="btn-copy-link" title="Sao chép liên kết" type="button">
                        <span class="material-symbols-outlined text-[20px]">link</span>
                    </button>
                    @auth
                        @if (auth()->id() === $post->user_id)
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.posts.edit', $post) : route('posts.edit', $post) }}"
                               class="h-9 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-primary font-label-sm text-label-sm font-semibold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                <span>Chỉnh sửa</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        {{-- Cover Image --}}
        @if ($post->cover_url)
            <figure class="mb-space-xl overflow-hidden rounded-xl bg-surface-container-low shadow-sm">
                <div class="w-full aspect-[21/9] relative overflow-hidden bg-surface-container">
                    <img alt="{{ $post->title }}" class="w-full h-full object-cover hover:scale-[1.02] transition-transform duration-500 ease-out" src="{{ $post->cover_url }}">
                </div>
            </figure>
        @endif

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
            <article class="lg:col-span-8 flex flex-col space-y-space-lg min-w-0">
                {{-- Table of Contents Box --}}
                @if (count($toc) > 0)
                    <section class="bg-surface-container-low p-space-lg rounded-xl shadow-sm">
                        <div class="flex items-center gap-space-xs mb-space-sm text-primary">
                            <span class="material-symbols-outlined text-[22px]">format_list_bulleted</span>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Mục lục nội dung</h2>
                        </div>
                        <ul class="space-y-space-xs font-body-md text-body-md text-on-surface-variant">
                            @foreach ($toc as $idx => $item)
                                <li class="{{ $item['level'] === 3 ? 'pl-5' : '' }}">
                                    <a class="hover:text-primary transition-colors flex items-center gap-2" href="#{{ $item['id'] }}">
                                        <span class="text-primary font-semibold text-label-md">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}.</span>
                                        <span>{{ $item['text'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Body Prose --}}
                <div class="prose-post text-on-surface font-body-md text-body-md leading-relaxed">
                    {!! $renderedHtml !!}
                </div>

                {{-- Tags List --}}
                @if (count($post->tag_list) > 0)
                    <div class="pt-space-md flex flex-wrap items-center gap-space-xs">
                        <span class="font-label-md text-label-md text-on-surface-variant font-semibold mr-1">Thẻ bài viết:</span>
                        @foreach ($post->tag_list as $t)
                            <a class="px-3 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary hover:bg-primary hover:text-on-primary transition-all" href="{{ route('search', ['tag' => $t]) }}">#{{ $t }}</a>
                        @endforeach
                    </div>
                @endif

                {{-- Related Posts --}}
                @if ($relatedPosts->isNotEmpty())
                    <section class="space-y-space-md pt-space-md">
                        <div class="flex items-center justify-between">
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">Bài viết liên quan</h2>
                            @if ($post->category)
                                <a class="font-label-md text-label-md text-primary hover:underline flex items-center gap-1" href="{{ $post->category->url }}">
                                    Xem tất cả
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                            @foreach ($relatedPosts as $rel)
                                <article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
                                    <a href="{{ $rel->url }}" class="aspect-[16/10] w-full overflow-hidden bg-surface-container block">
                                        @if ($rel->cover_url)
                                            <img alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="{{ $rel->cover_url }}">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-primary-fixed to-surface-container flex items-center justify-center text-primary">
                                                <span class="material-symbols-outlined text-[28px]">article</span>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="p-space-md flex-1 flex flex-col justify-between space-y-space-xs">
                                        <div>
                                            @if ($rel->category)
                                                <span class="font-label-sm text-label-sm text-primary font-semibold">{{ $rel->category->name }}</span>
                                            @endif
                                            <h3 class="font-headline-sm text-[16px] text-on-surface font-bold line-clamp-2 group-hover:text-primary transition-colors">
                                                <a href="{{ $rel->url }}">{{ $rel->title }}</a>
                                            </h3>
                                        </div>
                                        <time class="font-body-sm text-xs text-on-surface-variant block">{{ $rel->display_date->format('d/m/Y') }}</time>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Comments Section --}}
                @if ($isPublished)
                    <section class="space-y-space-md pt-space-lg" id="binh-luan">
                        <div class="flex items-center justify-between">
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
                                Bình luận <span class="text-primary font-semibold text-headline-sm">({{ $totalComments }})</span>
                            </h2>
                            <div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
                                <span>Sắp xếp:</span>
                                <a href="{{ route('posts.show', [$post, 'comment_sort' => $commentSort === 'latest' ? 'oldest' : 'latest']) }}#binh-luan"
                                   class="font-label-md text-label-md text-on-surface font-semibold hover:text-primary">
                                    {{ $commentSort === 'latest' ? 'Mới nhất' : 'Cũ nhất' }}
                                </a>
                            </div>
                        </div>

                        {{-- Comment Input Form --}}
                        @auth
                            <form method="POST" action="{{ route('comments.store', $post) }}" class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm space-y-space-sm">
                                @csrf
                                <div class="flex items-center gap-space-sm">
                                    <x-avatar :user="auth()->user()" size="w-9 h-9" />
                                    <span class="font-label-md text-label-md text-on-surface font-semibold">Viết bình luận với tư cách <strong>{{ auth()->user()->name }}</strong></span>
                                </div>
                                <textarea name="content" required rows="3" maxlength="2000"
                                          class="w-full bg-surface-container-low border-0 rounded-lg p-space-sm font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/40 resize-none transition-all"
                                          placeholder="Chia sẻ suy nghĩ của bạn về bài viết này...">{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="text-error font-label-sm text-label-sm">{{ $message }}</p>
                                @enderror
                                <div class="flex items-center justify-between pt-space-xs">
                                    <span class="font-body-sm text-xs text-on-surface-variant">Vui lòng bình luận văn minh, xây dựng.</span>
                                    <button class="px-5 py-2 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md transition-colors shadow-sm font-medium" type="submit">
                                        Gửi bình luận
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-md">
                                <p class="font-body-md text-body-md text-on-surface-variant">Đăng nhập để tham gia thảo luận và bình luận bài viết này.</p>
                                <a href="{{ route('login') }}" class="px-5 py-2 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-semibold shadow-sm shrink-0">Đăng nhập ngay</a>
                            </div>
                        @endauth

                        {{-- Comments List --}}
                        <div class="space-y-space-md pt-space-xs">
                            @forelse ($comments as $comment)
                                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm space-y-space-xs" id="comment-{{ $comment->id }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-space-sm">
                                            <x-avatar :user="$comment->user" size="w-10 h-10" />
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ $comment->user->profile_url }}" class="font-label-md text-label-md text-on-surface font-bold hover:text-primary">{{ $comment->user->name }}</a>
                                                    @if ($comment->user_id === $post->user_id)
                                                        <span class="px-1.5 py-0.5 rounded text-[11px] font-semibold bg-primary-container text-on-primary">Tác giả</span>
                                                    @elseif (auth()->id() === $comment->user_id)
                                                        <span class="text-xs text-primary font-medium">(Bạn)</span>
                                                    @endif
                                                </div>
                                                <span class="font-body-sm text-xs text-on-surface-variant">{{ $comment->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center flex-wrap gap-space-sm font-label-sm text-label-sm">
                                            @auth
                                                <button type="button" onclick="toggleBox('reply-form-{{ $comment->id }}')" class="text-on-surface-variant hover:text-primary flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[16px]">reply</span>Trả lời
                                                </button>
                                                @if (auth()->id() === $post->user_id && $comment->user_id !== auth()->id())
                                                    @if ($comment->isPendingReport())
                                                        <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-error-container text-error text-[11px] font-semibold">
                                                            <span class="material-symbols-outlined text-[13px]">flag</span>Đã báo cáo
                                                        </span>
                                                    @else
                                                        <button type="button"
                                                                onclick="openReportModal({{ Js::from(route('comments.report', $comment)) }}, {{ Js::from($comment->user->name) }}, {{ Js::from(Str::limit($comment->content, 120)) }})"
                                                                class="text-amber-600 hover:text-error flex items-center gap-0.5 transition-colors">
                                                            <span class="material-symbols-outlined text-[15px]">flag</span>Báo cáo
                                                        </button>
                                                    @endif
                                                @endif
                                                @if (auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                                                    <button type="button" onclick="toggleBox('edit-form-{{ $comment->id }}')" class="text-primary hover:underline flex items-center gap-0.5">
                                                        <span class="material-symbols-outlined text-[15px]">edit</span>Sửa
                                                    </button>
                                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Xóa bình luận này?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-error hover:underline flex items-center gap-0.5">
                                                            <span class="material-symbols-outlined text-[15px]">delete</span>Xóa
                                                        </button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>

                                    <p class="font-body-md text-body-md text-on-surface pt-1 leading-relaxed whitespace-pre-line">{{ $comment->content }}</p>

                                    {{-- Inline Edit Form --}}
                                    @auth
                                        @if (auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                                            <form id="edit-form-{{ $comment->id }}" method="POST" action="{{ route('comments.update', $comment) }}" class="hidden pt-2 space-y-2">
                                                @csrf @method('PUT')
                                                <textarea name="content" rows="2" required class="w-full bg-surface-container-low border-0 rounded-lg p-2.5 text-sm text-on-surface focus:ring-2 focus:ring-primary/40">{{ $comment->content }}</textarea>
                                                <div class="flex justify-end gap-2">
                                                    <button type="button" onclick="toggleBox('edit-form-{{ $comment->id }}')" class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-medium">Hủy</button>
                                                    <button type="submit" class="px-3 py-1 rounded-lg bg-primary-container text-on-primary text-xs font-semibold">Lưu</button>
                                                </div>
                                            </form>
                                        @endif

                                        {{-- Inline Reply Form --}}
                                        <form id="reply-form-{{ $comment->id }}" method="POST" action="{{ route('comments.store', $post) }}" class="hidden pt-2 space-y-2">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <textarea name="content" rows="2" required placeholder="Trả lời {{ $comment->user->name }}..." class="w-full bg-surface-container-low border-0 rounded-lg p-2.5 text-sm text-on-surface focus:ring-2 focus:ring-primary/40"></textarea>
                                            <div class="flex justify-end gap-2">
                                                <button type="button" onclick="toggleBox('reply-form-{{ $comment->id }}')" class="px-3 py-1 rounded-lg bg-surface-container-low text-xs font-medium">Hủy</button>
                                                <button type="submit" class="px-3 py-1 rounded-lg bg-primary-container text-on-primary text-xs font-semibold">Gửi trả lời</button>
                                            </div>
                                        </form>
                                    @endauth
                                </div>

                                {{-- Replies --}}
                                @foreach ($comment->replies as $reply)
                                    <div class="ml-6 sm:ml-12 bg-surface-container-low p-space-md rounded-xl shadow-sm space-y-space-xs border-l-2 border-primary">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="flex items-center gap-space-sm">
                                                <x-avatar :user="$reply->user" size="w-9 h-9" />
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <a href="{{ $reply->user->profile_url }}" class="font-label-md text-label-md text-on-surface font-bold hover:text-primary">{{ $reply->user->name }}</a>
                                                        @if ($reply->user_id === $post->user_id)
                                                            <span class="px-1.5 py-0.5 rounded text-[11px] font-semibold bg-primary-container text-on-primary">Tác giả</span>
                                                        @endif
                                                    </div>
                                                    <span class="font-body-sm text-xs text-on-surface-variant">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                            @auth
                                                <div class="flex items-center gap-space-sm font-label-sm text-label-sm">
                                                    @if (auth()->id() === $post->user_id && $reply->user_id !== auth()->id())
                                                        @if ($reply->isPendingReport())
                                                            <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-error-container text-error text-[11px] font-semibold">
                                                                <span class="material-symbols-outlined text-[13px]">flag</span>Đã báo cáo
                                                            </span>
                                                        @else
                                                            <button type="button"
                                                                    onclick="openReportModal({{ Js::from(route('comments.report', $reply)) }}, {{ Js::from($reply->user->name) }}, {{ Js::from(Str::limit($reply->content, 120)) }})"
                                                                    class="text-amber-600 hover:text-error flex items-center gap-0.5 transition-colors">
                                                                <span class="material-symbols-outlined text-[15px]">flag</span>Báo cáo
                                                            </button>
                                                        @endif
                                                    @endif
                                                    @if (auth()->id() === $reply->user_id || auth()->user()->isAdmin())
                                                        <form method="POST" action="{{ route('comments.destroy', $reply) }}" onsubmit="return confirm('Xóa phản hồi này?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="text-error hover:underline flex items-center gap-0.5">
                                                                <span class="material-symbols-outlined text-[15px]">delete</span>Xóa
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endauth
                                        </div>
                                        <p class="font-body-md text-body-md text-on-surface pt-1 leading-relaxed whitespace-pre-line">{{ $reply->content }}</p>
                                    </div>
                                @endforeach
                            @empty
                                <p class="text-center text-on-surface-variant font-body-sm text-body-sm py-6 bg-surface-container-lowest rounded-xl">Chưa có bình luận nào. Hãy là người đầu tiên chia sẻ cảm nghĩ!</p>
                            @endforelse
                        </div>
                    </section>
                @endif
            </article>

            {{-- Sticky Sidebar --}}
            <aside class="lg:col-span-4 space-y-space-lg sticky top-20">
                {{-- Widget 1: Author Mini Card --}}
                @if ($post->author)
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm space-y-space-sm">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-space-sm min-w-0">
                                <a href="{{ $post->author->profile_url }}" class="shrink-0">
                                    <x-avatar :user="$post->author" size="w-12 h-12" class="ring-2 ring-primary/20" />
                                </a>
                                <div class="min-w-0">
                                    <h3 class="font-label-md text-label-md text-on-surface font-bold truncate">
                                        <a href="{{ $post->author->profile_url }}" class="hover:text-primary">{{ $post->author->name }}</a>
                                    </h3>
                                    <p class="font-body-sm text-xs text-on-surface-variant">{{ $post->author->role_label }}</p>
                                </div>
                            </div>
                            @auth
                                @if (auth()->id() !== $post->author->id)
                                    <form method="POST" action="{{ route('authors.follow', $post->author) }}" class="shrink-0">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg font-label-sm text-label-sm font-semibold transition-colors shadow-sm flex items-center gap-1 cursor-pointer {{ $isFollowing ? 'bg-surface-container-highest text-on-surface' : 'bg-primary-container hover:bg-primary text-on-primary' }}">
                                            <span class="material-symbols-outlined text-[16px]">{{ $isFollowing ? 'check' : 'person_add' }}</span>
                                            <span>{{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi' }}</span>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-sm text-label-sm font-semibold transition-colors shadow-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">person_add</span>
                                    <span>Theo dõi</span>
                                </a>
                            @endauth
                        </div>
                        <div class="grid grid-cols-2 gap-2 py-space-xs text-center bg-surface-container-low rounded-lg">
                            <div>
                                <span class="block font-headline-sm text-headline-sm text-primary font-bold">{{ $post->author->posts_count }}</span>
                                <span class="font-body-sm text-xs text-on-surface-variant">Bài viết</span>
                            </div>
                            <div>
                                <span class="block font-headline-sm text-headline-sm text-primary font-bold">{{ $post->author->followers_count }}</span>
                                <span class="font-body-sm text-xs text-on-surface-variant">Người theo dõi</span>
                            </div>
                        </div>
                        <a href="{{ $post->author->profile_url }}" class="w-full py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors font-medium flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                            Xem trang tác giả
                        </a>
                    </div>
                @endif

                {{-- Widget 2: Quick TOC --}}
                @if (count($toc) > 0)
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm space-y-space-sm">
                        <div class="flex items-center gap-2 text-on-surface">
                            <span class="material-symbols-outlined text-[20px] text-primary">toc</span>
                            <h3 class="font-label-md text-label-md font-bold uppercase tracking-wider">Mục lục nhanh</h3>
                        </div>
                        <nav class="space-y-space-xs text-body-sm font-body-sm text-on-surface-variant">
                            @foreach ($toc as $idx => $item)
                                <a class="block py-1 px-2 rounded hover:bg-surface-container hover:text-primary transition-all {{ $item['level'] === 3 ? 'pl-5 text-xs' : '' }}" href="#{{ $item['id'] }}">
                                    {{ $idx + 1 }}. {{ $item['text'] }}
                                </a>
                            @endforeach
                            @if ($isPublished)
                                <a class="block py-1 px-2 rounded hover:bg-surface-container hover:text-primary transition-all text-primary font-semibold" href="#binh-luan">
                                    • Thảo luận &amp; Bình luận ({{ $totalComments }})
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif

                {{-- Widget 3: Top Read in Category --}}
                @if ($topInCategory->isNotEmpty())
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm space-y-space-sm">
                        <h3 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary">trending_up</span>
                            Đọc nhiều trong Chuyên mục
                        </h3>
                        <div class="space-y-space-sm pt-space-xs">
                            @foreach ($topInCategory as $idx => $top)
                                <a class="flex items-start gap-space-sm group" href="{{ $top->url }}">
                                    <span class="font-display text-headline-sm text-primary/30 group-hover:text-primary transition-colors font-bold shrink-0">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <h4 class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors line-clamp-2 font-medium">{{ $top->title }}</h4>
                                        <span class="text-xs text-on-surface-variant font-body-sm">{{ $fmtViews($top->views) }} lượt đọc</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>

    {{-- Modal Báo cáo bình luận (dành cho tác giả bài viết) --}}
    @auth
        @if (auth()->id() === $post->user_id)
            <div id="report-comment-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-inverse-surface/60 backdrop-blur-sm p-4">
                <form id="report-comment-form" method="POST" action="" class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg shadow-xl flex flex-col gap-space-md">
                    @csrf
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-space-sm">
                            <div class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">flag</span>
                            </div>
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Báo cáo bình luận vi phạm</h3>
                                <p class="font-label-sm text-label-sm text-outline">Quản trị viên sẽ kiểm tra và ẩn hoặc xóa nếu vi phạm</p>
                            </div>
                        </div>
                        <button type="button" onclick="closeReportModal()" class="w-8 h-8 rounded-lg hover:bg-surface-container text-outline flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>

                    <div class="rounded-lg bg-surface-container-low p-space-sm space-y-1">
                        <span class="font-label-sm text-label-sm text-outline uppercase font-semibold">Bình luận của <span id="report-author" class="text-primary"></span>:</span>
                        <p id="report-excerpt" class="font-body-sm text-body-sm text-on-surface italic"></p>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="font-label-sm text-label-sm text-on-surface font-semibold">Chọn nhanh lý do:</span>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" onclick="fillReportReason('Bình luận chứa nội dung spam, quảng cáo hoặc liên kết rác.')" class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high shadow-sm">+ Spam / quảng cáo</button>
                            <button type="button" onclick="fillReportReason('Ngôn từ xúc phạm, công kích cá nhân hoặc thiếu văn minh.')" class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high shadow-sm">+ Xúc phạm / công kích</button>
                            <button type="button" onclick="fillReportReason('Nội dung sai sự thật, lạc đề hoặc gây hiểu nhầm cho độc giả.')" class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high shadow-sm">+ Lạc đề / sai sự thật</button>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="report-reason-input" class="font-label-md text-label-md text-on-surface font-semibold">Lý do báo cáo chi tiết <span class="text-error">*</span></label>
                        <textarea name="report_reason" id="report-reason-input" required minlength="5" maxlength="500" rows="3"
                                  class="w-full p-space-sm rounded-lg bg-surface border-0 text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-error shadow-sm resize-none"
                                  placeholder="Mô tả lý do bạn báo cáo bình luận này..."></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-space-sm pt-2">
                        <button type="button" onclick="closeReportModal()" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md font-semibold hover:bg-surface-container-high">Hủy</button>
                        <button type="submit" class="px-space-md py-2 rounded-lg bg-error text-on-error font-label-md text-label-md font-semibold shadow-sm hover:opacity-90 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">send</span>Gửi báo cáo
                        </button>
                    </div>
                </form>
            </div>
        @endif
    @endauth
</div>
@endsection

@push('scripts')
<script>
    function toggleBox(id) {
        document.getElementById(id)?.classList.toggle('hidden');
    }

    function openReportModal(actionUrl, authorName, excerpt) {
        const modal = document.getElementById('report-comment-modal');
        if (!modal) return;
        document.getElementById('report-comment-form').action = actionUrl;
        document.getElementById('report-author').textContent = authorName;
        document.getElementById('report-excerpt').textContent = '"' + excerpt + '"';
        document.getElementById('report-reason-input').value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeReportModal() {
        const modal = document.getElementById('report-comment-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function fillReportReason(text) {
        const ta = document.getElementById('report-reason-input');
        if (!ta) return;
        ta.value = ta.value ? ta.value + ' ' + text : text;
        ta.focus();
    }

    // Reading progress bar
    window.addEventListener('scroll', () => {
        const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const progressBar = document.getElementById('reading-progress');
        if (progressBar && height > 0) {
            progressBar.style.width = Math.min((winScroll / height) * 100, 100) + '%';
        }
    });

    // Copy link
    document.getElementById('btn-copy-link')?.addEventListener('click', function () {
        navigator.clipboard?.writeText(window.location.href);
        this.classList.add('text-primary');
        setTimeout(() => this.classList.remove('text-primary'), 1500);
    });

    // AJAX Like & Bookmark
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    document.getElementById('btn-like')?.addEventListener('click', async function () {
        const res = await fetch(this.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (!res.ok) return;
        const data = await res.json();
        document.getElementById('like-count').textContent = data.count;
        this.querySelector('.material-symbols-outlined').style.fontVariationSettings = "'FILL' " + (data.liked ? 1 : 0);
        this.classList.toggle('text-error', data.liked);
    });

    document.getElementById('btn-bookmark')?.addEventListener('click', async function () {
        const res = await fetch(this.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (!res.ok) return;
        const data = await res.json();
        this.querySelector('.material-symbols-outlined').style.fontVariationSettings = "'FILL' " + (data.bookmarked ? 1 : 0);
        this.classList.toggle('text-primary', data.bookmarked);
    });
</script>
@endpush
