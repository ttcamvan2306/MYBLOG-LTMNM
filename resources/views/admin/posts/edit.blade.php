@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết')

@section('active', 'posts')

@section('content')
<div class="flex flex-col w-full">
    <div class="px-space-lg py-space-md flex flex-col gap-space-lg max-w-[1400px] w-full mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-space-md">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
                    <a href="{{ route('admin.posts.index') }}" class="hover:text-primary transition-colors">Bài viết</a>
                    <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
                    <span class="text-primary font-semibold">Chỉnh sửa #{{ $post->id }}</span>
                </div>
                <h1 class="font-headline-md text-headline-md font-bold text-on-surface tracking-tight">Chỉnh sửa bài viết</h1>
            </div>
            <a href="{{ $post->url }}" target="_blank" class="px-space-md py-2 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-primary font-label-md text-label-md font-semibold shadow-sm flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">visibility</span>Xem bài viết
            </a>
        </div>

        @include('admin.posts._form', ['post' => $post])
    </div>
</div>
@endsection
