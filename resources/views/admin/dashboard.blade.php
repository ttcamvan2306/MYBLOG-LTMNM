@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('active', 'dashboard')

@section('content')
@php
    $maxDay = max(1, (int) $chartDays->max('count'));
    $points = $chartDays->values()->map(function ($d, $i) use ($maxDay) {
        $x = $i * 116;
        $y = 140 - (int) round(($d['count'] / $maxDay) * 115);
        return ['x' => $x, 'y' => $y, 'label' => $d['label'], 'count' => $d['count']];
    });
    $poly = $points->map(fn ($p) => $p['x'].','.$p['y'])->implode(' ');
    $area = $poly.' 696,155 0,155';
    $barColors = ['bg-primary-container', 'bg-secondary', 'bg-tertiary-container', 'bg-primary-fixed-dim'];
@endphp

<div class="flex flex-col w-full p-margin">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md mb-space-xl">
        <div class="flex flex-col">
            <div class="flex items-center gap-space-sm">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-primary-container animate-pulse"></span>
                <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Bảng điều khiển quản trị</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">Tổng quan hệ thống</h1>
            <div class="flex items-center gap-2 mt-1 text-on-surface-variant font-body-sm text-body-sm">
                <span class="material-symbols-outlined text-[16px] text-outline">calendar_today</span>
                <span id="current-datetime">{{ now()->format('d/m/Y • H:i:s') }} (GMT+7)</span>
            </div>
        </div>
        <div class="flex items-center gap-space-md self-start md:self-auto">
            <a href="{{ route('admin.review') }}" class="flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-label-md text-label-md shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px] text-primary">rate_review</span>
                <span>Duyệt bài ({{ $pendingPostsCount }})</span>
            </a>
            <a href="{{ route('admin.posts.create') }}" class="flex items-center gap-space-xs px-space-lg py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md shadow-sm transition-all">
                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                <span class="font-semibold">Viết bài mới</span>
            </a>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter mb-space-xl">
        <div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container-low rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-300"></div>
            <div class="flex items-center justify-between mb-space-md relative z-10">
                <span class="font-label-md text-label-md font-semibold text-on-surface-variant">Tổng số bài viết</span>
                <div class="w-11 h-11 rounded-lg bg-surface-container-low text-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">description</span>
                </div>
            </div>
            <div class="relative z-10">
                <div class="flex items-baseline gap-2">
                    <span class="font-display text-display text-on-surface leading-none font-extrabold tracking-tight">{{ number_format($totalPosts) }}</span>
                    <span class="font-label-sm text-label-sm text-secondary font-medium">bài</span>
                </div>
                <div class="flex items-center gap-1.5 mt-space-sm pt-space-xs">
                    <div class="flex items-center text-primary-container font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[16px]">trending_up</span>
                        <span class="ml-0.5">+{{ $postsThisMonth }} bài</span>
                    </div>
                    <span class="text-on-surface-variant font-label-sm text-label-sm">tháng này</span>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-secondary-container/40 rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-300"></div>
            <div class="flex items-center justify-between mb-space-md relative z-10">
                <span class="font-label-md text-label-md font-semibold text-on-surface-variant">Chuyên mục</span>
                <div class="w-11 h-11 rounded-lg bg-secondary-container text-on-secondary-fixed-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">category</span>
                </div>
            </div>
            <div class="relative z-10">
                <div class="flex items-baseline gap-2">
                    <span class="font-display text-display text-on-surface leading-none font-extrabold tracking-tight">{{ number_format($totalCategories) }}</span>
                    <span class="font-label-sm text-label-sm text-secondary font-medium">danh mục</span>
                </div>
                <div class="flex items-center gap-1.5 mt-space-sm pt-space-xs">
                    <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold">
                        {{ number_format($totalViews) }} lượt xem
                    </span>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary-fixed/40 rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-300"></div>
            <div class="flex items-center justify-between mb-space-md relative z-10">
                <span class="font-label-md text-label-md font-semibold text-on-surface-variant">Người dùng hệ thống</span>
                <div class="w-11 h-11 rounded-lg bg-tertiary-fixed-dim/40 text-on-tertiary-fixed-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">groups</span>
                </div>
            </div>
            <div class="relative z-10">
                <div class="flex items-baseline gap-2">
                    <span class="font-display text-display text-on-surface leading-none font-extrabold tracking-tight">{{ number_format($totalUsers) }}</span>
                    <span class="font-label-sm text-label-sm text-secondary font-medium">thành viên</span>
                </div>
                <div class="flex items-center gap-1.5 mt-space-sm pt-space-xs">
                    <div class="flex items-center text-tertiary font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
                        <span class="ml-0.5">+{{ $usersThisMonth }}</span>
                    </div>
                    <span class="text-on-surface-variant font-label-sm text-label-sm">trong tháng này</span>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container-high rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-300"></div>
            <div class="flex items-center justify-between mb-space-md relative z-10">
                <span class="font-label-md text-label-md font-semibold text-on-surface-variant">Tương tác thảo luận</span>
                <div class="w-11 h-11 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">forum</span>
                </div>
            </div>
            <div class="relative z-10">
                <div class="flex items-baseline gap-2">
                    <span class="font-display text-display text-on-surface leading-none font-extrabold tracking-tight">{{ number_format($totalComments) }}</span>
                    <span class="font-label-sm text-label-sm text-secondary font-medium">bình luận</span>
                </div>
                <div class="flex items-center gap-1.5 mt-space-sm pt-space-xs">
                    <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                        {{ $pendingPostsCount }} bài chờ duyệt
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart + Category Distribution --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-space-xl">
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-md">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Hoạt động xuất bản 7 ngày gần nhất</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Số bài viết được tạo mới mỗi ngày trong hệ thống</p>
                </div>
                <span class="px-3 py-1 rounded-lg bg-surface-container-low font-label-sm text-label-sm font-semibold text-primary self-start">
                    {{ $chartDays->sum('count') }} bài / 7 ngày
                </span>
            </div>
            <div class="w-full h-48 py-2">
                <svg class="w-full h-full overflow-visible" fill="none" viewBox="0 0 700 160" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="primaryGradient" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#2563eb" stop-opacity="0.28"></stop>
                            <stop offset="100%" stop-color="#2563eb" stop-opacity="0.0"></stop>
                        </linearGradient>
                    </defs>
                    <line stroke="#eff4ff" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="25" y2="25"></line>
                    <line stroke="#eff4ff" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="80" y2="80"></line>
                    <line stroke="#eff4ff" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="135" y2="135"></line>
                    <polygon points="{{ $area }}" fill="url(#primaryGradient)"></polygon>
                    <polyline points="{{ $poly }}" fill="none" stroke="#2563eb" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></polyline>
                    @foreach ($points as $pt)
                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" fill="#ffffff" r="4.5" stroke="#2563eb" stroke-width="3">
                            <title>{{ $pt['label'] }}: {{ $pt['count'] }} bài</title>
                        </circle>
                    @endforeach
                </svg>
            </div>
            <div class="grid grid-cols-7 text-center font-label-sm text-label-sm text-outline pt-space-xs">
                @foreach ($chartDays as $d)
                    <span class="{{ $d['count'] > 0 ? 'text-primary font-bold' : '' }}">{{ $d['label'] }} ({{ $d['count'] }})</span>
                @endforeach
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Chuyên mục phổ biến</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Phân bố bài viết theo từng chuyên mục</p>
            </div>
            <div class="flex flex-col gap-space-md my-space-md">
                @foreach ($categoryStats as $i => $cat)
                    <div>
                        <div class="flex justify-between font-label-sm text-label-sm mb-1">
                            <span class="font-semibold text-on-surface">{{ $cat->name }}</span>
                            <span class="text-secondary font-medium">{{ $cat->posts_count }} bài ({{ $cat->percent }}%)</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface-container-low overflow-hidden">
                            <div class="h-full {{ $barColors[$i % count($barColors)] }} rounded-full" style="width: {{ $cat->percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between pt-space-sm bg-surface-container-low/60 rounded-lg p-space-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                    <span class="font-label-sm text-label-sm text-on-surface font-medium">{{ $totalCategories }} chuyên mục hoạt động</span>
                </div>
                <a class="font-label-sm text-label-sm text-primary font-semibold hover:underline" href="{{ route('admin.categories.index') }}">Quản lý</a>
            </div>
        </div>
    </div>

    {{-- Recent Posts + Recent Comments --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-gutter">
        {{-- 5 Recent Posts --}}
        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-space-md">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-8 h-8 rounded-lg bg-surface-container-low text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">article</span>
                        </div>
                        <div>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">5 bài viết mới nhất</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Cập nhật theo tiến độ biên tập</p>
                        </div>
                    </div>
                    <a class="text-primary font-label-md text-label-md font-semibold hover:text-primary-container flex items-center gap-0.5" href="{{ route('admin.posts.index') }}">
                        <span>Xem tất cả</span><span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-secondary font-label-sm text-label-sm uppercase">
                                <th class="py-3 px-3 rounded-l-lg">Tiêu đề</th>
                                <th class="py-3 px-3">Chuyên mục</th>
                                <th class="py-3 px-3 text-right">Xem</th>
                                <th class="py-3 px-3">Trạng thái</th>
                                <th class="py-3 px-3 text-right rounded-r-lg">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-sm text-body-sm divide-y divide-surface-container-low">
                            @foreach ($recentPosts as $p)
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-3">
                                        <a href="{{ $p->url }}" class="font-semibold text-on-surface max-w-[190px] truncate block hover:text-primary-container" title="{{ $p->title }}">{{ $p->title }}</a>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-medium">{{ $p->category?->name ?? '—' }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-code-inline text-code-inline text-on-surface font-medium">{{ number_format($p->views) }}</td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $p->status === 'published' ? 'bg-surface-container-highest text-primary' : ($p->status === 'pending' ? 'bg-secondary-container text-on-secondary-container' : ($p->status === 'rejected' ? 'bg-error-container text-error' : 'bg-surface-container text-secondary')) }}">
                                            {{ $p->status_label }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            <a href="{{ $p->url }}" target="_blank" class="p-1 rounded text-outline hover:text-primary hover:bg-surface-container inline-flex" title="Xem bài viết">
                                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                                            </a>
                                            @if ($p->user_id === auth()->id())
                                                <a href="{{ route('admin.posts.edit', $p) }}" class="p-1 rounded text-outline hover:text-primary hover:bg-surface-container inline-flex" title="Chỉnh sửa bài của tôi">
                                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pt-space-md flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
                <span>Hiển thị {{ $recentPosts->count() }} trên {{ $totalPosts }} bài viết</span>
                <a href="{{ route('admin.posts.index') }}" class="text-primary font-medium hover:underline">Quản lý tất cả →</a>
            </div>
        </div>

        {{-- 5 Recent Comments --}}
        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-space-md">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-8 h-8 rounded-lg bg-surface-container-low text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">comment</span>
                        </div>
                        <div>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">5 bình luận mới nhất</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Phản hồi gần đây của độc giả</p>
                        </div>
                    </div>
                    <a class="text-primary font-label-md text-label-md font-semibold hover:text-primary-container flex items-center gap-0.5" href="{{ route('admin.comments.index') }}">
                        <span>Xem tất cả</span><span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-secondary font-label-sm text-label-sm uppercase">
                                <th class="py-3 px-3 rounded-l-lg">Người bình luận</th>
                                <th class="py-3 px-3">Nội dung</th>
                                <th class="py-3 px-3">Trạng thái</th>
                                <th class="py-3 px-3 text-right rounded-r-lg">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-sm text-body-sm divide-y divide-surface-container-low">
                            @forelse ($recentComments as $c)
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <x-avatar :user="$c->user" size="w-7 h-7" text="text-xs" />
                                            <span class="font-semibold text-on-surface">{{ $c->user?->name ?? 'Ẩn danh' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <p class="text-on-surface-variant max-w-[180px] truncate" title="{{ $c->content }}">{{ $c->content }}</p>
                                        <span class="text-outline text-[11px]">{{ $c->created_at->diffForHumans() }}</span>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $c->status === 'visible' ? 'bg-surface-container-highest text-primary' : 'bg-error-container text-on-error-container' }}">
                                            {{ $c->status === 'visible' ? 'Hiển thị' : 'Đang ẩn' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            <form method="POST" action="{{ route('admin.comments.toggle', $c) }}">
                                                @csrf
                                                <button type="submit" class="p-1 rounded text-primary hover:bg-surface-container" title="{{ $c->status === 'visible' ? 'Ẩn bình luận' : 'Hiện bình luận' }}">
                                                    <span class="material-symbols-outlined text-[18px]">{{ $c->status === 'visible' ? 'visibility_off' : 'visibility' }}</span>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" onsubmit="return confirm('Xóa bình luận này?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-1 rounded text-error hover:bg-error-container/40" title="Xóa">
                                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-outline">Chưa có bình luận nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pt-space-md flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
                <span>Có <strong class="text-error">{{ $reportedCommentsCount }}</strong> báo cáo bình luận chờ xử lý ({{ $hiddenCommentsCount }} đã ẩn)</span>
                <a href="{{ route('admin.comments.index') }}" class="text-primary font-medium hover:underline">Xử lý báo cáo →</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function updateClock() {
        const el = document.getElementById('current-datetime');
        if (!el) return;
        const now = new Date();
        const days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
        const pad = n => String(n).padStart(2, '0');
        el.innerHTML = `${days[now.getDay()]}, ${pad(now.getDate())}/${pad(now.getMonth()+1)}/${now.getFullYear()} &bull; ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} (GMT+7)`;
        setTimeout(updateClock, 1000);
    })();
</script>
@endpush
