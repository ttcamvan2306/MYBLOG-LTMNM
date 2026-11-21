@extends('layouts.member')

@section('title', 'Bài viết của tôi')

@section('content')
@php
    $isAdminUser = auth()->user()->isAdmin();
    $publishedPercent = $counts['all'] > 0 ? (int) round(($counts['published'] / $counts['all']) * 100) : 0;
    $tabs = $isAdminUser
        ? [
            ['key' => null, 'label' => 'Tất cả', 'count' => $counts['all']],
            ['key' => 'published', 'label' => 'Đã đăng', 'count' => $counts['published']],
            ['key' => 'draft', 'label' => 'Nháp', 'count' => $counts['draft']],
        ]
        : [
            ['key' => null, 'label' => 'Tất cả', 'count' => $counts['all']],
            ['key' => 'draft', 'label' => 'Nháp', 'count' => $counts['draft']],
            ['key' => 'pending', 'label' => 'Chờ duyệt', 'count' => $counts['pending']],
            ['key' => 'published', 'label' => 'Đã đăng', 'count' => $counts['published']],
            ['key' => 'rejected', 'label' => 'Bị từ chối', 'count' => $counts['rejected']],
        ];
    $statusStyle = fn (string $s) => match ($s) {
        'published' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant',
        'pending' => 'bg-secondary-fixed text-on-secondary-fixed-variant',
        'rejected' => 'bg-error-container text-on-error-container',
        default => 'bg-surface-container text-on-surface-variant',
    };
@endphp

<div class="flex flex-col w-full">
    <div class="max-w-[1200px] w-full mx-auto px-margin py-space-xl flex flex-col gap-space-xl">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-space-xs">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">Bài viết của tôi</h1>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                    Theo dõi vòng đời bài viết, chỉnh sửa ấn phẩm kỹ thuật và quản lý các bản thảo cá nhân của bạn trên MyBlog.
                </p>
            </div>
            <div class="flex items-center gap-space-sm flex-shrink-0">
                <a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:shadow-md hover:bg-primary transition-all duration-200" href="{{ route('posts.create') }}">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span>
                    <span>Viết bài mới</span>
                </a>
            </div>
        </div>

        {{-- Metric Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-space-md">
            <div class="flex flex-col p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center justify-between text-outline">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Tổng bài viết</span>
                    <span class="material-symbols-outlined text-[20px] text-primary">folder_open</span>
                </div>
                <div class="mt-space-sm flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">{{ $counts['all'] }}</span>
                    <span class="font-label-sm text-label-sm text-tertiary font-semibold">+{{ $counts['this_month'] }} tháng này</span>
                </div>
            </div>
            <div class="flex flex-col p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center justify-between text-outline">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Đã xuất bản</span>
                    <span class="material-symbols-outlined text-[20px] text-tertiary">check_circle</span>
                </div>
                <div class="mt-space-sm flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">{{ $counts['published'] }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $publishedPercent }}% tổng số</span>
                </div>
            </div>
            <div class="flex flex-col p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center justify-between text-outline">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Chờ duyệt</span>
                    <span class="material-symbols-outlined text-[20px] text-secondary">hourglass_top</span>
                </div>
                <div class="mt-space-sm flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">{{ $counts['pending'] }}</span>
                    <span class="font-label-sm text-label-sm text-secondary">Đang xét duyệt</span>
                </div>
            </div>
            <div class="flex flex-col p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center justify-between text-outline">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Bản nháp</span>
                    <span class="material-symbols-outlined text-[20px] text-outline">edit_note</span>
                </div>
                <div class="mt-space-sm flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">{{ $counts['draft'] }}</span>
                    <span class="font-label-sm text-label-sm text-outline">Chưa gửi</span>
                </div>
            </div>
            <div class="col-span-2 md:col-span-1 flex flex-col p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center justify-between text-outline">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Bị từ chối</span>
                    <span class="material-symbols-outlined text-[20px] text-error">cancel</span>
                </div>
                <div class="mt-space-sm flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-error font-extrabold">{{ $counts['rejected'] }}</span>
                    <span class="font-label-sm text-label-sm text-error">Cần sửa đổi</span>
                </div>
            </div>
        </div>

        {{-- Filter Bar & Status Tabs --}}
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md bg-surface-container-lowest p-space-sm rounded-xl shadow-sm">
            <div class="flex items-center gap-1 overflow-x-auto pb-1 lg:pb-0">
                @foreach ($tabs as $tab)
                    @php $active = $status === $tab['key'] || (! $status && $tab['key'] === null); @endphp
                    <a href="{{ route('my.posts', array_filter(['status' => $tab['key'], 'q' => $q, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                       class="px-space-md py-space-xs rounded-lg font-label-md text-label-md flex items-center gap-space-xs transition-all whitespace-nowrap {{ $active ? 'font-semibold bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-label-sm {{ $active ? 'bg-white/20 text-on-primary' : 'bg-surface-container-high text-on-surface-variant' }}">{{ $tab['count'] }}</span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('my.posts') }}" class="flex items-center gap-space-sm">
                @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
                <div class="relative flex-1 sm:w-64">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                    <input name="q" value="{{ $q }}" class="w-full pl-9 pr-3 py-space-xs bg-surface-container-low border-0 rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary outline-none transition-all" placeholder="Tìm theo tiêu đề..." type="text">
                </div>
                <select name="sort" onchange="this.form.submit()" class="px-3 py-space-xs rounded-lg bg-surface-container-low border-0 font-label-md text-label-md text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                    <option value="latest" @selected($sort === 'latest')>Mới nhất</option>
                    <option value="views" @selected($sort === 'views')>Xem nhiều</option>
                    <option value="oldest" @selected($sort === 'oldest')>Cũ nhất</option>
                </select>
            </form>
        </div>

        {{-- Table or Empty State --}}
        @if ($posts->isEmpty())
            <div class="p-space-xl rounded-xl bg-surface-container-low/60 flex flex-col items-center text-center gap-space-md">
                <div class="w-16 h-16 rounded-full bg-surface-container-high flex items-center justify-center text-primary shadow-sm">
                    <span class="material-symbols-outlined text-[32px]">post_add</span>
                </div>
                <div class="max-w-md flex flex-col gap-space-xs">
                    <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Chưa có bài viết nào phù hợp</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Bắt đầu chia sẻ kinh nghiệm làm việc, kiến thức lập trình hoặc ghi chép học tập cùng cộng đồng MyBlog.
                    </p>
                </div>
                <a class="px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:bg-primary transition-all flex items-center gap-space-xs" href="{{ route('posts.create') }}">
                    <span class="material-symbols-outlined text-[18px]">edit_note</span>
                    <span>Bắt đầu viết bài ngay</span>
                </a>
            </div>
        @else
            <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                                <th class="py-space-md px-space-lg font-semibold">Bài viết</th>
                                <th class="py-space-md px-space-md font-semibold">Chuyên mục</th>
                                <th class="py-space-md px-space-md font-semibold">Cập nhật</th>
                                <th class="py-space-md px-space-md font-semibold text-center">Lượt xem</th>
                                <th class="py-space-md px-space-md font-semibold">Trạng thái</th>
                                <th class="py-space-md px-space-lg font-semibold text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-sm text-body-sm text-on-surface divide-y divide-surface-container-low">
                            @foreach ($posts as $post)
                                <tr class="hover:bg-surface-container-low/60 transition-colors group">
                                    <td class="py-space-md px-space-lg max-w-md">
                                        <div class="flex items-center gap-space-md">
                                            <div class="w-20 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container-high">
                                                @if ($post->cover_url)
                                                    <img alt="{{ $post->title }}" class="w-full h-full object-cover" src="{{ $post->cover_url }}">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined text-[20px]">article</span></div>
                                                @endif
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <a class="font-headline-sm text-[16px] leading-snug font-semibold text-on-surface hover:text-primary transition-colors truncate" href="{{ $post->url }}">
                                                    {{ $post->title }}
                                                </a>
                                                @if ($post->status === 'rejected' && $post->reject_reason)
                                                    <p class="font-body-sm text-label-sm text-error truncate mt-0.5">Lý do từ chối: {{ $post->reject_reason }}</p>
                                                @else
                                                    <p class="font-body-sm text-label-sm text-on-surface-variant truncate mt-0.5">{{ $post->excerpt_text }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md whitespace-nowrap">
                                        @if ($post->category)
                                            <span class="inline-flex items-center px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-primary-fixed text-on-primary-fixed font-medium">{{ $post->category->name }}</span>
                                        @else
                                            <span class="text-outline">—</span>
                                        @endif
                                    </td>
                                    <td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-sm">
                                        <div class="flex flex-col">
                                            <span>{{ $post->updated_at->format('d/m/Y') }}</span>
                                            <span class="text-outline text-[11px]">{{ $post->updated_at->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md whitespace-nowrap text-center">
                                        @if ($post->status === 'published')
                                            <div class="inline-flex items-center gap-1 font-label-md text-label-md text-on-surface font-semibold">
                                                <span class="material-symbols-outlined text-[16px] text-tertiary">visibility</span>
                                                <span>{{ number_format($post->views) }}</span>
                                            </div>
                                        @else
                                            <span class="text-outline font-label-sm italic">—</span>
                                        @endif
                                    </td>
                                    <td class="py-space-md px-space-md whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm font-semibold {{ $statusStyle($post->status) }}">
                                            {{ $post->status_label }}
                                        </span>
                                    </td>
                                    <td class="py-space-md px-space-lg whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-space-xs">
                                            @if (in_array($post->status, ['draft', 'rejected'], true))
                                                <form method="POST" action="{{ route('posts.submit', $post) }}">
                                                    @csrf
                                                    <button type="submit" class="p-1.5 rounded-lg text-tertiary hover:bg-tertiary-fixed/40 transition-colors" title="Gửi duyệt">
                                                        <span class="material-symbols-outlined text-[18px]">send</span>
                                                    </button>
                                                </form>
                                            @endif
                                            <a class="p-1.5 rounded-lg text-primary hover:bg-surface-container-high transition-colors" href="{{ route('posts.edit', $post) }}" title="Chỉnh sửa bài viết">
                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                            </a>
                                            <button class="p-1.5 rounded-lg text-error hover:bg-error-container hover:text-on-error-container transition-colors"
                                                    onclick="openDeleteModal({{ Js::from($post->title) }}, {{ Js::from(route('posts.destroy', $post)) }})" title="Xóa bài viết" type="button">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-space-md p-space-md bg-surface-container-lowest">
                    <div class="font-body-sm text-body-sm text-outline">
                        Hiển thị <span class="font-semibold text-on-surface">{{ $posts->firstItem() }} - {{ $posts->lastItem() }}</span> trong tổng số <span class="font-semibold text-on-surface">{{ $posts->total() }}</span> bài viết
                    </div>
                    <div>{{ $posts->links() }}</div>
                </div>
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center p-space-md bg-inverse-surface/40 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-200" id="deleteModal">
        <div class="w-full max-w-md bg-surface-container-lowest rounded-xl shadow-xl p-space-lg flex flex-col gap-space-md transform scale-95 transition-transform duration-200" id="modalCard">
            <div class="flex items-start gap-space-md">
                <div class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-[24px]">warning</span>
                </div>
                <div class="flex flex-col gap-1 min-w-0">
                    <h3 class="font-headline-sm text-[18px] text-on-surface font-bold">Xác nhận xóa bài viết?</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                        Bạn có chắc chắn muốn xóa bài viết <span class="font-semibold text-on-surface" id="modalTargetTitle"></span>? Hành động này không thể hoàn tác.
                    </p>
                </div>
            </div>
            <form id="deletePostForm" method="POST" action="" class="flex items-center justify-end gap-space-sm pt-space-xs">
                @csrf
                @method('DELETE')
                <button class="px-space-lg py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" onclick="closeDeleteModal()" type="button">Hủy</button>
                <button class="px-space-lg py-space-xs rounded-lg bg-error text-on-error font-label-md text-label-md shadow-sm hover:opacity-90 transition-opacity flex items-center gap-1.5" type="submit">
                    <span class="material-symbols-outlined text-[18px]">delete</span><span>Xác nhận xóa</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDeleteModal(title, actionUrl) {
        const modal = document.getElementById('deleteModal');
        const card = document.getElementById('modalCard');
        document.getElementById('modalTargetTitle').textContent = '"' + title + '"';
        document.getElementById('deletePostForm').action = actionUrl;
        modal.classList.remove('opacity-0', 'pointer-events-none');
        card.classList.remove('scale-95');
        card.classList.add('scale-100');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        const card = document.getElementById('modalCard');
        modal.classList.add('opacity-0', 'pointer-events-none');
        card.classList.remove('scale-100');
        card.classList.add('scale-95');
    }
</script>
@endpush
