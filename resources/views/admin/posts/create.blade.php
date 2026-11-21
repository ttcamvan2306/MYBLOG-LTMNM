@extends('layouts.admin')

@section('title', 'Thêm bài viết')

@section('active', 'posts')

@section('content')
<div class="flex flex-col w-full">
    <div class="px-space-lg py-space-md flex flex-col gap-space-lg max-w-[1400px] w-full mx-auto">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
                <a href="{{ route('admin.posts.index') }}" class="hover:text-primary transition-colors">Bài viết</a>
                <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
                <span class="text-primary font-semibold">Tạo mới</span>
            </div>
            <h1 class="font-headline-md text-headline-md font-bold text-on-surface tracking-tight">Thêm bài viết mới</h1>
        </div>

        @include('admin.posts._form')
    </div>
</div>
@endsection
