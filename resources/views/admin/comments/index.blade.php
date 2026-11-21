@extends('layouts.admin')

@section('title', 'Quản lý bình luận & Báo cáo')

@section('active', 'comments')

@section('content')
@php
    $tabs = [
        ['key' => 'reported', 'label' => 'Chờ xử lý báo cáo', 'count' => $counts['reported'], 'icon' => 'flag'],
        ['key' => 'hidden', 'label' => 'Đã ẩn', 'count' => $counts['hidden'], 'icon' => 'visibility_off'],
        ['key' => 'dismissed', 'label' => 'Đã từ chối báo cáo', 'count' => $counts['dismissed'], 'icon' => 'check_circle'],
        ['key' => 'all', 'label' => 'Tất cả bình luận', 'count' => $counts['all'], 'icon' => 'forum'],
    ];
@endphp

<div class="flex flex-col w-full p-space-lg lg:p-space-xl gap-space-lg max-w-[1360px] mx-auto">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-space-xs">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-error-container text-error">
                    <span class="material-symbols-outlined text-[18px]">report</span>
                </span>
                <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-bold">Kiểm duyệt bình luận</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg font-extrabold text-on-surface tracking-tight">Quản lý bình luận &amp; Báo cáo vi phạm</h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                Kiểm tra các bình luận do tác giả bài viết báo cáo. Nếu báo cáo hợp lệ, quản trị viên có thể <strong>ẩn</strong> hoặc <strong>xóa vĩnh viễn</strong> bình luận; nếu không vi phạm, chọn <strong>Giữ lại</strong>.
            </p>
        </div>
        <a href="{{ route('admin.comments.index', ['tab' => $tab]) }}" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors shadow-sm self-start md:self-auto">
            <span class="material-symbols-outlined text-[18px] text-outline">refresh</span>
            <span>Làm mới</span>
        </a>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
        <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div>
                <span class="font-label-sm text-label-sm text-error uppercase tracking-wider font-semibold">Báo cáo chờ xử lý</span>
                <div class="font-headline-lg text-headline-lg text-error font-extrabold mt-1">{{ $counts['reported'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-error-container text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">flag</span>
            </div>
        </div>
        <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Bình luận đã ẩn</span>
                <div class="font-headline-lg text-headline-lg text-on-surface font-extrabold mt-1">{{ $counts['hidden'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-secondary-container text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">visibility_off</span>
            </div>
        </div>
        <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div>
                <span class="font-label-sm text-label-sm text-tertiary uppercase tracking-wider font-semibold">Báo cáo bị từ chối</span>
                <div class="font-headline-lg text-headline-lg text-tertiary font-extrabold mt-1">{{ $counts['dismissed'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-tertiary-fixed text-tertiary flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">verified</span>
            </div>
        </div>
        <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center justify-between">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Tổng bình luận</span>
                <div class="font-headline-lg text-headline-lg text-on-surface font-extrabold mt-1">{{ $counts['all'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">forum</span>
            </div>
        </div>
    </div>

    {{-- Tabs & Search Toolbar --}}
    <div class="bg-surface-container-lowest p-space-sm rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
        <div class="flex items-center gap-1 overflow-x-auto pb-1 lg:pb-0">
            @foreach ($tabs as $t)
                @php $active = $tab === $t['key']; @endphp
                <a href="{{ route('admin.comments.index', array_filter(['tab' => $t['key'], 'q' => $q])) }}"
                   class="px-space-md py-space-xs rounded-lg font-label-md text-label-md flex items-center gap-1.5 transition-all whitespace-nowrap {{ $active ? 'bg-primary-container text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined text-[18px]">{{ $t['icon'] }}</span>
                    <span>{{ $t['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-label-sm {{ $active ? 'bg-white/20 text-on-primary' : ($t['key'] === 'reported' && $t['count'] > 0 ? 'bg-error text-on-error' : 'bg-surface-container-high text-on-surface-variant') }}">
                        {{ $t['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.comments.index') }}" class="flex items-center gap-space-sm">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="relative flex-1 sm:w-72">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                <input name="q" value="{{ $q }}" type="text" placeholder="Tìm nội dung, lý do, người viết..."
                       class="w-full pl-9 pr-3 py-space-xs rounded-lg bg-surface-container-low border-0 text-on-surface font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>
            @if ($q)
                <a href="{{ route('admin.comments.index', ['tab' => $tab]) }}" class="text-primary font-label-sm text-label-sm font-semibold hover:underline whitespace-nowrap">Xóa lọc</a>
            @endif
        </form>
    </div>

    {{-- Comments Moderation Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-space-md font-semibold w-[30%]">Người bình luận &amp; Nội dung</th>
                        <th class="py-3.5 px-space-md font-semibold w-[22%]">Bài viết &amp; Tác giả</th>
                        <th class="py-3.5 px-space-md font-semibold w-[24%]">Thông tin báo cáo</th>
                        <th class="py-3.5 px-space-md font-semibold w-[10%]">Trạng thái</th>
                        <th class="py-3.5 px-space-md font-semibold text-right w-[14%]">Xử lý của Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low font-body-sm text-body-sm">
                    @forelse ($comments as $c)
                        <tr class="hover:bg-surface-container-low/50 transition-colors align-top">
                            {{-- Commenter + Content --}}
                            <td class="py-4 px-space-md">
                                <div class="flex items-start gap-2.5">
                                    <x-avatar :user="$c->user" size="w-8 h-8" text="text-xs" class="mt-0.5" />
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-on-surface">{{ $c->user?->name ?? 'Đã xóa' }}</span>
                                            <span class="text-[11px] text-outline">{{ $c->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <p class="text-on-surface mt-1 leading-relaxed break-words">{{ $c->content }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Post & Author --}}
                            <td class="py-4 px-space-md">
                                @if ($c->post)
                                    <a href="{{ $c->post->url }}#comment-{{ $c->id }}" target="_blank" class="font-semibold text-primary hover:underline line-clamp-2">
                                        {{ $c->post->title }}
                                    </a>
                                    <p class="text-xs text-outline mt-1">Tác giả bài: <strong class="text-on-surface-variant">{{ $c->post->author?->name }}</strong></p>
                                @else
                                    <span class="text-outline">Bài viết đã xóa</span>
                                @endif
                            </td>

                            {{-- Report Info --}}
                            <td class="py-4 px-space-md">
                                @if ($c->is_reported)
                                    <div class="p-2.5 rounded-lg {{ $c->isPendingReport() ? 'bg-error-container/50 border border-error/20' : 'bg-surface-container-low' }} space-y-1">
                                        <div class="flex items-center gap-1.5 text-xs font-semibold {{ $c->isPendingReport() ? 'text-error' : 'text-on-surface-variant' }}">
                                            <span class="material-symbols-outlined text-[15px]">flag</span>
                                            <span>Báo cáo bởi {{ $c->reporter?->name ?? 'Tác giả' }}</span>
                                        </div>
                                        <p class="text-xs text-on-surface leading-snug">{{ $c->report_reason }}</p>
                                        @if ($c->reported_at)
                                            <span class="block text-[11px] text-outline">{{ $c->reported_at->diffForHumans() }}</span>
                                        @endif
                                        @if ($c->reviewer && $c->reviewed_at)
                                            <span class="block text-[11px] text-primary pt-0.5">
                                                Admin {{ $c->reviewer->name }} đã xử lý {{ $c->reviewed_at->diffForHumans() }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-outline italic">Chưa có báo cáo</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="py-4 px-space-md whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $c->status === 'visible' ? 'bg-tertiary-fixed text-on-tertiary-fixed-variant' : 'bg-secondary-container text-on-secondary-container' }}">
                                        {{ $c->status === 'visible' ? 'Hiển thị' : 'Đã ẩn' }}
                                    </span>
                                    @if ($c->report_status === 'pending')
                                        <span class="px-2 py-0.5 rounded-full bg-error-container text-error text-[11px] font-semibold">Chờ kiểm tra</span>
                                    @elseif ($c->report_status === 'resolved')
                                        <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary text-[11px] font-semibold">Đã chấp nhận BC</span>
                                    @elseif ($c->report_status === 'dismissed')
                                        <span class="px-2 py-0.5 rounded-full bg-surface-container text-outline text-[11px] font-semibold">Từ chối BC</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Admin Actions --}}
                            <td class="py-4 px-space-md text-right whitespace-nowrap">
                                @if ($c->isPendingReport())
                                    <div class="flex flex-col items-end gap-1.5">
                                        <div class="flex items-center gap-1">
                                            <form method="POST" action="{{ route('admin.comments.acceptHide', $c) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-secondary text-on-secondary font-label-sm text-label-sm font-semibold hover:opacity-90 shadow-sm" title="Chấp nhận báo cáo và ẩn bình luận">
                                                    <span class="material-symbols-outlined text-[15px]">visibility_off</span>Ẩn
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" onsubmit="return confirm('Chấp nhận báo cáo và XÓA vĩnh viễn bình luận này?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-error text-on-error font-label-sm text-label-sm font-semibold hover:opacity-90 shadow-sm" title="Chấp nhận báo cáo và xóa bình luận">
                                                    <span class="material-symbols-outlined text-[15px]">delete</span>Xóa
                                                </button>
                                            </form>
                                        </div>
                                        <form method="POST" action="{{ route('admin.comments.dismiss', $c) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-medium" title="Từ chối báo cáo, giữ bình luận hiển thị">
                                                <span class="material-symbols-outlined text-[15px]">undo</span>Giữ lại (Từ chối BC)
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-1">
                                        <form method="POST" action="{{ route('admin.comments.toggle', $c) }}">
                                            @csrf
                                            <button type="submit" class="p-1.5 rounded-lg text-primary hover:bg-surface-container-high" title="{{ $c->status === 'visible' ? 'Ẩn bình luận' : 'Hiện lại bình luận' }}">
                                                <span class="material-symbols-outlined text-[18px]">{{ $c->status === 'visible' ? 'visibility_off' : 'visibility' }}</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" onsubmit="return confirm('Xóa vĩnh viễn bình luận này?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-error hover:bg-error-container" title="Xóa bình luận">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-[36px] text-tertiary block mb-2">task_alt</span>
                                @if ($tab === 'reported')
                                    Hiện không có báo cáo bình luận nào cần xử lý.
                                @else
                                    Không tìm thấy bình luận nào phù hợp.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($comments->total() > 0)
            <div class="p-space-md flex flex-col sm:flex-row items-center justify-between gap-space-sm border-t border-surface-container-low">
                <span class="font-label-sm text-label-sm text-on-surface-variant">
                    Hiển thị <strong>{{ $comments->firstItem() }} - {{ $comments->lastItem() }}</strong> trong <strong>{{ $comments->total() }}</strong> bình luận
                </span>
                <div>{{ $comments->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection
