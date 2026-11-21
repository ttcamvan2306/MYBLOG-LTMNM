@php
    $adminNav = [
        ['key' => 'dashboard', 'label' => 'Tổng quan', 'icon' => 'grid_view', 'url' => route('admin.dashboard')],
        ['key' => 'review', 'label' => 'Duyệt bài', 'icon' => 'rate_review', 'url' => route('admin.review'), 'badge' => $pendingCount ?? 0],
        ['key' => 'posts', 'label' => 'Quản lý bài viết', 'icon' => 'article', 'url' => route('admin.posts.index')],
        ['key' => 'categories', 'label' => 'Chuyên mục', 'icon' => 'folder', 'url' => route('admin.categories.index')],
        ['key' => 'comments', 'label' => 'Bình luận', 'icon' => 'chat_bubble', 'url' => route('admin.comments.index'), 'badge' => $reportedCommentsCount ?? 0],
        ['key' => 'users', 'label' => 'Người dùng', 'icon' => 'group', 'url' => route('admin.users.index')],
    ];
    $activeNav = trim($__env->yieldContent('active', 'dashboard'));
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface min-h-screen">
<aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="flex flex-col">
        <div class="h-16 px-space-lg flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-space-sm">
                <div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">edit_note</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-sm text-headline-sm font-bold text-on-surface tracking-tight leading-none">MyBlog</span>
                </div>
            </a>
        </div>
        <div class="px-space-md py-space-sm"></div>
        <nav class="px-space-md flex flex-col gap-1">
            @foreach ($adminNav as $item)
                @php $isActive = $activeNav === $item['key']; @endphp
                <a href="{{ $item['url'] }}"
                   @if ($isActive) aria-current="page" @endif
                   class="flex items-center justify-between px-space-md py-2.5 rounded-lg transition-all {{ $isActive ? 'bg-primary-container text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if (!empty($item['badge']))
                        <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $isActive ? 'bg-surface-container-lowest text-primary' : 'bg-error text-on-error' }}">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>
    <div class="p-space-md">
        <div class="h-px w-full bg-surface-container-high my-space-sm"></div>
        <nav class="flex flex-col gap-1">
            <a href="{{ route('home') }}" class="flex items-center justify-between px-space-md py-2.5 rounded-lg text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-low hover:text-on-surface transition-all">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                    <span>Về trang chủ Blog</span>
                </div>
                <span class="material-symbols-outlined text-[16px] text-outline">arrow_forward</span>
            </a>
        </nav>
    </div>
</aside>

<div class="pl-72 flex flex-col min-h-screen">
    <header class="fixed top-0 left-72 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg">
        <div class="flex items-center gap-space-md">
            <div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
                <span class="hover:text-on-surface cursor-pointer">Admin</span>
                <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                <span class="text-on-surface font-semibold">Quản trị hệ thống</span>
            </div>
        </div>
        <div class="flex items-center gap-space-lg">
            <div class="relative flex items-center">
                <button class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" type="button">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                </button>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-error ring-2 ring-surface-container-lowest"></span>
            </div>
            <div class="h-6 w-px bg-surface-container-high"></div>
            <div class="flex items-center gap-space-sm">
                <x-avatar :user="auth()->user()" />
                <div class="hidden md:flex flex-col text-left">
                    <span class="font-label-md text-label-md font-semibold text-on-surface leading-tight">{{ auth()->user()->name }}</span>
                    <div class="flex items-center gap-1">
                        <span class="font-label-sm text-label-sm text-primary font-medium">{{ auth()->user()->role_label }}</span>
                    </div>
                </div>
                </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Đăng xuất" class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-error-container hover:text-error transition-colors"><span class="material-symbols-outlined text-[20px]">logout</span></button></form>
        </div>
    </header>

    <main class="flex-1 w-full pt-16 bg-surface">
@yield('content')
    </main>
@yield('after-main')
</div>
<x-flash />
@stack('scripts')
</body>
</html>
