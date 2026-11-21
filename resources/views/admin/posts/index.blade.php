@extends('layouts.admin')

@section('title', 'Quản lý bài viết')

@section('active', 'posts')

@section('content')
@php
    $statusBadge = fn (string $s) => match ($s) {
        'published' => ['bg-tertiary-fixed text-on-tertiary-fixed-variant', 'bg-tertiary'],
        'pending' => ['bg-secondary-container text-on-secondary-container', 'bg-secondary'],
        'rejected' => ['bg-error-container text-error', 'bg-error'],
        default => ['bg-surface-container-high text-outline', 'bg-outline'],
    };
@endphp

<div class="flex flex-col w-full p-space-lg space-y-space-lg">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
        <div>
            <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">Quản lý bài viết</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Xem, tìm kiếm, chỉnh sửa và quản lý danh sách toàn bộ bài viết trên blog</p>
        </div>
        <div class="flex items-center gap-space-sm flex-wrap">
            <div class="hidden xl:flex items-center gap-space-md bg-surface-container-low px-space-md py-2 rounded-xl">
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span><span class="font-label-sm text-label-sm text-on-surface-variant">Tổng: <strong class="text-on-surface font-bold">{{ $counts['all'] }}</strong></span></div>
                <div class="h-4 w-px bg-surface-container-highest"></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span><span class="font-label-sm text-label-sm text-on-surface-variant">Công khai: <strong class="text-on-surface font-bold">{{ $counts['published'] }}</strong></span></div>
                <div class="h-4 w-px bg-surface-container-highest"></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-secondary"></span><span class="font-label-sm text-label-sm text-on-surface-variant">Chờ duyệt: <strong class="text-on-surface font-bold">{{ $counts['pending'] }}</strong></span></div>
                <div class="h-4 w-px bg-surface-container-highest"></div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-error"></span><span class="font-label-sm text-label-sm text-on-surface-variant">Từ chối: <strong class="text-on-surface font-bold">{{ $counts['rejected'] }}</strong></span></div>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="flex items-center gap-2 px-space-lg py-2.5 bg-primary-container hover:bg-primary text-on-primary rounded-lg font-label-md text-label-md font-semibold shadow-sm hover:shadow-md transition-all">
                <span class="material-symbols-outlined text-[20px]">add</span><span>Thêm bài viết mới</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.posts.index') }}" class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
        <div class="relative flex-1 min-w-[260px]">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
            <input name="q" value="{{ $q }}" class="w-full pl-10 pr-space-md py-2.5 rounded-lg bg-surface-container-low border-0 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" placeholder="Tìm kiếm theo tiêu đề, tác giả, thẻ tag..." type="text">
        </div>
        <div class="flex flex-wrap items-center gap-space-sm">
            <select name="category" onchange="this.form.submit()" class="bg-surface-container-low border-0 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                <option value="">Chuyên mục: Tất cả</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="bg-surface-container-low border-0 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                <option value="">Trạng thái: Tất cả</option>
                <option value="published" @selected($status === 'published')>Đã đăng</option>
                <option value="pending" @selected($status === 'pending')>Chờ duyệt</option>
                <option value="draft" @selected($status === 'draft')>Bản nháp</option>
                <option value="rejected" @selected($status === 'rejected')>Bị từ chối</option>
            </select>
            <select name="sort" onchange="this.form.submit()" class="bg-surface-container-low border-0 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                <option value="latest" @selected($sort === 'latest')>Mới nhất</option>
                <option value="views" @selected($sort === 'views')>Xem nhiều nhất</option>
                <option value="oldest" @selected($sort === 'oldest')>Cũ nhất</option>
            </select>
            @if ($q || $categoryId || $status)
                <a href="{{ route('admin.posts.index') }}" class="px-3 py-2 rounded-lg text-primary font-label-sm text-label-sm font-semibold hover:bg-surface-container-low">Xóa lọc</a>
            @endif
        </div>
    </form>

    {{-- Bulk Action Bar (hidden until checked) --}}
    <form id="bulk-form" method="POST" action="{{ route('admin.posts.bulk') }}" class="hidden items-center justify-between gap-space-md bg-surface-container-high px-space-lg py-3 rounded-xl">
        @csrf
        <span class="font-label-md text-label-md text-on-surface font-semibold">Đã chọn <span id="selectedCount">0</span> bài viết</span>
        <div class="flex items-center gap-2">
            <button name="bulk_action" value="publish" type="submit" class="px-3 py-1.5 rounded-lg bg-tertiary text-on-tertiary font-label-sm text-label-sm font-semibold">Xuất bản</button>
            <button name="bulk_action" value="draft" type="submit" class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm font-semibold">Chuyển nháp</button>
            <button name="bulk_action" value="delete" type="submit" onclick="return confirm('Xóa tất cả các bài viết đã chọn?')" class="px-3 py-1.5 rounded-lg bg-error text-on-error font-label-sm text-label-sm font-semibold flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">delete_sweep</span>Xóa đã chọn
            </button>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-4 w-12 text-center"><input class="w-4 h-4 rounded text-primary-container cursor-pointer" id="selectAllCheckbox" type="checkbox"></th>
                        <th class="py-3.5 px-4 w-24">Ảnh</th>
                        <th class="py-3.5 px-4 min-w-[300px]">Tiêu đề bài viết</th>
                        <th class="py-3.5 px-4 w-36">Chuyên mục</th>
                        <th class="py-3.5 px-4 w-36">Trạng thái</th>
                        <th class="py-3.5 px-4 w-28 text-right">Lượt xem</th>
                        <th class="py-3.5 px-4 w-32">Cập nhật</th>
                        <th class="py-3.5 px-4 w-28 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low text-on-surface font-body-sm text-body-sm">
                    @forelse ($posts as $post)
                        @php $sb = $statusBadge($post->status); @endphp
                        <tr class="hover:bg-surface-container-low/60 transition-colors group">
                            <td class="py-4 px-4 text-center">
                                <input class="row-checkbox w-4 h-4 rounded text-primary-container cursor-pointer" type="checkbox" name="ids[]" value="{{ $post->id }}" form="bulk-form">
                            </td>
                            <td class="py-4 px-4">
                                <div class="w-16 h-12 rounded-lg overflow-hidden shadow-sm bg-surface-container-high">
                                    @if ($post->cover_url)
                                        <img alt="{{ $post->title }}" class="w-full h-full object-cover" src="{{ $post->cover_url }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined text-[18px]">article</span></div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex flex-col">
                                    <a class="font-headline-sm text-body-md font-bold text-on-surface group-hover:text-primary-container transition-colors line-clamp-1" href="{{ $post->url }}" target="_blank">{{ $post->title }}</a>
                                    <div class="flex items-center gap-2 mt-1 text-on-surface-variant font-label-sm text-label-sm">
                                        <span class="text-primary font-medium truncate max-w-[200px]">/{{ $post->slug }}</span>
                                        <span>•</span>
                                        <span>Tác giả: {{ $post->author?->name }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm font-medium bg-primary-fixed text-on-primary-fixed-variant">
                                    {{ $post->category?->name ?? 'Chưa phân loại' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm font-semibold {{ $sb[0] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sb[1] }}"></span>{{ $post->status_label }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap font-label-md text-label-md font-semibold">{{ number_format($post->views) }}</td>
                            <td class="py-4 px-4 text-on-surface-variant font-code-inline text-code-inline whitespace-nowrap">{{ $post->updated_at->format('d/m/Y') }}</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ $post->url }}" target="_blank" class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors" title="Xem bài viết">
                                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                                    </a>
                                    @if ($post->user_id === auth()->id())
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-primary-container hover:bg-surface-container-high transition-colors" title="Chỉnh sửa bài của tôi">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Xóa bài viết này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-error hover:bg-error-container transition-colors" title="Xóa">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-outline">Không tìm thấy bài viết nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->total() > 0)
            <div class="px-space-lg py-4 bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md">
                <div class="font-body-sm text-body-sm text-on-surface-variant">
                    Hiển thị <span class="font-semibold text-on-surface">{{ $posts->firstItem() }} - {{ $posts->lastItem() }}</span> trên tổng số <span class="font-semibold text-on-surface">{{ $posts->total() }}</span> bài viết
                </div>
                <div>{{ $posts->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const selectAll = document.getElementById('selectAllCheckbox');
        const rows = document.querySelectorAll('.row-checkbox');
        const bulkBar = document.getElementById('bulk-form');
        const countEl = document.getElementById('selectedCount');
        function sync() {
            const n = document.querySelectorAll('.row-checkbox:checked').length;
            countEl.textContent = n;
            bulkBar.classList.toggle('hidden', n === 0);
            bulkBar.classList.toggle('flex', n > 0);
            if (selectAll) {
                selectAll.checked = n === rows.length && n > 0;
                selectAll.indeterminate = n > 0 && n < rows.length;
            }
        }
        selectAll?.addEventListener('change', () => { rows.forEach(c => c.checked = selectAll.checked); sync(); });
        rows.forEach(c => c.addEventListener('change', sync));
    })();
</script>
@endpush
