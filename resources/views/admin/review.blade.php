@extends('layouts.admin')

@section('title', 'Duyệt bài viết')

@section('active', 'review')

@section('content')
<div class="flex flex-col w-full">
    <div class="p-space-lg lg:p-space-xl flex flex-col gap-space-lg max-w-[1360px] mx-auto w-full">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-space-xs">
                <div class="flex items-center gap-space-xs">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-primary-container text-on-primary">
                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    </span>
                    <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-bold">Ban biên tập &amp; Kiểm duyệt</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">Duyệt bài viết</h1>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                    Kiểm tra, rà soát chất lượng nội dung và phê duyệt các bài viết do thành viên gửi trước khi xuất bản công khai trên MyBlog.
                </p>
            </div>
            <div class="flex items-center gap-space-sm self-start md:self-auto">
                @if ($stats['pending'] > 0)
                    <form method="POST" action="{{ route('admin.review.approveAll') }}" onsubmit="return confirm('Phê duyệt và xuất bản toàn bộ {{ $stats['pending'] }} bài đang chờ duyệt?')">
                        @csrf
                        <button type="submit" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[18px] text-tertiary">done_all</span>
                            <span>Duyệt nhanh tất cả</span>
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.review') }}" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px] text-outline">refresh</span>
                    <span>Làm mới</span>
                </a>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col gap-space-xs">
                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Cần xử lý</span>
                        <div class="flex items-baseline gap-space-xs">
                            <span class="font-display text-display text-primary font-black tracking-tight leading-none">{{ $stats['pending'] }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant font-medium">bài viết</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">hourglass_top</span>
                    </div>
                </div>
            </div>
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col gap-space-xs">
                        <span class="font-label-sm text-label-sm text-tertiary uppercase tracking-wider font-semibold">Đã duyệt hôm nay</span>
                        <div class="flex items-baseline gap-space-xs">
                            <span class="font-display text-display text-tertiary-container font-black tracking-tight leading-none">{{ $stats['approved_today'] }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant font-medium">bài viết</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">task_alt</span>
                    </div>
                </div>
            </div>
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col gap-space-xs">
                        <span class="font-label-sm text-label-sm text-error uppercase tracking-wider font-semibold">Từ chối hôm nay</span>
                        <div class="flex items-baseline gap-space-xs">
                            <span class="font-display text-display text-error font-black tracking-tight leading-none">{{ $stats['rejected_today'] }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant font-medium">bài viết</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-error-container flex items-center justify-center text-on-error-container shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">do_not_disturb_on</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter & Search --}}
        <form method="GET" action="{{ route('admin.review') }}" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
            <div class="relative flex-1 min-w-[260px]">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                <input name="q" value="{{ $q }}" class="w-full pl-10 pr-space-md py-2.5 rounded-lg bg-surface border-0 text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary shadow-sm transition-all" placeholder="Tìm theo tiêu đề bài viết, từ khóa..." type="text">
            </div>
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-space-sm">
                <select name="category" onchange="this.form.submit()" class="px-space-md py-2.5 rounded-lg bg-surface border-0 text-on-surface font-label-md text-label-md focus:ring-2 focus:ring-primary shadow-sm cursor-pointer">
                    <option value="">Tất cả chuyên mục</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="author" onchange="this.form.submit()" class="px-space-md py-2.5 rounded-lg bg-surface border-0 text-on-surface font-label-md text-label-md focus:ring-2 focus:ring-primary shadow-sm cursor-pointer">
                    <option value="">Tất cả tác giả</option>
                    @foreach ($authors as $au)
                        <option value="{{ $au->id }}" @selected((string) $authorId === (string) $au->id)>{{ $au->name }}</option>
                    @endforeach
                </select>
                <select name="sort" onchange="this.form.submit()" class="px-space-md py-2.5 rounded-lg bg-surface border-0 text-on-surface font-label-md text-label-md focus:ring-2 focus:ring-primary shadow-sm cursor-pointer">
                    <option value="newest" @selected($sort === 'newest')>Ngày gửi: Mới nhất</option>
                    <option value="oldest" @selected($sort === 'oldest')>Ngày gửi: Cũ nhất</option>
                </select>
            </div>
        </form>

        {{-- Table --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-space-lg py-space-md bg-surface-container-low flex items-center justify-between">
                <div class="flex items-center gap-space-sm">
                    <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Danh sách bài viết chờ duyệt</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold">{{ $posts->total() }} bài</span>
                </div>
            </div>

            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container text-on-surface-variant font-label-md text-label-md">
                            <th class="py-3 px-space-lg font-semibold w-[44%]">Bài viết &amp; Tóm tắt</th>
                            <th class="py-3 px-space-md font-semibold w-[18%]">Tác giả</th>
                            <th class="py-3 px-space-md font-semibold w-[14%]">Chuyên mục</th>
                            <th class="py-3 px-space-md font-semibold w-[12%]">Ngày gửi</th>
                            <th class="py-3 px-space-lg font-semibold text-right w-[12%]">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low">
                        @forelse ($posts as $post)
                            <tr class="group hover:bg-surface-container-low transition-colors duration-150">
                                <td class="py-4 px-space-lg">
                                    <div class="flex items-start gap-space-md">
                                        <div class="w-20 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container shadow-sm">
                                            @if ($post->cover_url)
                                                <img alt="{{ $post->title }}" class="w-full h-full object-cover" src="{{ $post->cover_url }}">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-outline"><span class="material-symbols-outlined text-[20px]">article</span></div>
                                            @endif
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <a class="font-headline-sm text-[16px] text-on-surface font-semibold hover:text-primary transition-colors line-clamp-1" href="{{ $post->url }}" target="_blank">{{ $post->title }}</a>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1 mt-0.5">{{ $post->excerpt_text }}</p>
                                            <div class="flex items-center gap-space-sm mt-1.5 font-label-sm text-label-sm text-outline">
                                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">timer</span>{{ $post->reading_time }} phút đọc</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-space-md">
                                    <div class="flex items-center gap-space-sm">
                                        <x-avatar :user="$post->author" size="w-9 h-9" />
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $post->author?->name }}</span>
                                            <span class="font-label-sm text-label-sm text-outline">{{ $post->author?->posts_count ?? 0 }} bài đã đăng</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-space-md">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
                                        {{ $post->category?->name ?? 'Chưa phân loại' }}
                                    </span>
                                </td>
                                <td class="py-4 px-space-md whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-label-md text-on-surface font-semibold">{{ $post->updated_at->format('H:i') }}</span>
                                        <span class="font-label-sm text-label-sm text-outline">{{ $post->updated_at->format('d/m/Y') }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-space-lg text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ $post->url }}" target="_blank" class="p-2 rounded-lg bg-surface text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors shadow-sm" title="Xem trước bài viết">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.review.approve', $post) }}">
                                            @csrf
                                            <button type="submit" class="flex items-center gap-1 px-3 py-1.5 rounded-lg bg-tertiary text-on-tertiary font-label-md text-label-md font-semibold hover:opacity-95 shadow-sm transition-all" title="Phê duyệt xuất bản">
                                                <span class="material-symbols-outlined text-[16px]">check</span><span>Duyệt</span>
                                            </button>
                                        </form>
                                        <button type="button"
                                                onclick="openRejectModal({{ Js::from(route('admin.review.reject', $post)) }}, {{ Js::from($post->title) }}, {{ Js::from($post->author?->name ?? '') }})"
                                                class="flex items-center gap-1 px-3 py-1.5 rounded-lg bg-error-container text-error font-label-md text-label-md font-semibold hover:bg-error hover:text-on-error shadow-sm transition-all" title="Từ chối và yêu cầu chỉnh sửa">
                                            <span class="material-symbols-outlined text-[16px]">close</span><span>Từ chối</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[36px] text-tertiary block mb-2">task_alt</span>
                                    Hiện không có bài viết nào đang chờ duyệt.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->total() > 0)
                <div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-sm">
                    <p class="font-body-sm text-body-sm text-outline">
                        Đang hiển thị <span class="font-semibold text-on-surface">{{ $posts->firstItem() }} - {{ $posts->lastItem() }}</span> trên tổng số <span class="font-semibold text-on-surface">{{ $posts->total() }}</span> bài viết chờ xét duyệt
                    </p>
                    <div>{{ $posts->links() }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Từ chối bài viết --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-inverse-surface/60 backdrop-blur-sm p-4 hidden" id="reject-modal">
        <form id="reject-form" method="POST" action="" class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg shadow-xl flex flex-col gap-space-md">
            @csrf
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-space-sm">
                    <div class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[22px]">gavel</span>
                    </div>
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Từ chối duyệt bài viết</h3>
                        <p class="font-label-sm text-label-sm text-outline">Gửi phản hồi chỉnh sửa đến tác giả</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg hover:bg-surface-container text-outline hover:text-on-surface flex items-center justify-center" onclick="closeRejectModal()">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="rounded-lg bg-surface-container-low p-space-sm flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-outline uppercase font-semibold">Bài viết đang xử lý:</span>
                <p class="font-label-md text-label-md text-on-surface font-bold line-clamp-2" id="modal-post-title"></p>
                <span class="font-body-sm text-[12px] text-primary font-medium" id="modal-post-author"></span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-sm text-label-sm text-on-surface font-semibold">Chọn nhanh lý do mẫu:</label>
                <div class="flex flex-wrap gap-1.5">
                    <button class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high shadow-sm" onclick="applyReasonSnippet('Nội dung sơ sài, thiếu ví dụ minh họa và giải thích chi tiết.')" type="button">+ Nội dung sơ sài</button>
                    <button class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high shadow-sm" onclick="applyReasonSnippet('Bài viết chưa đính kèm nguồn tham khảo chính thức hoặc trích dẫn tài liệu.')" type="button">+ Thiếu nguồn tham khảo</button>
                    <button class="px-2.5 py-1 rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high shadow-sm" onclick="applyReasonSnippet('Trùng lặp chủ đề đã xuất bản gần đây trên MyBlog.')" type="button">+ Trùng lặp chủ đề</button>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface font-semibold" for="reject-reason-text">Lý do từ chối chi tiết <span class="text-error">*</span></label>
                <textarea name="reject_reason" id="reject-reason-text" required minlength="5" rows="4"
                          class="w-full p-space-sm rounded-lg bg-surface border-0 text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-error shadow-sm resize-none"
                          placeholder="Nhập lý do chi tiết để tác giả chỉnh sửa bài viết..."></textarea>
            </div>

            <div class="flex items-center justify-end gap-space-sm pt-2">
                <button class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md font-semibold hover:bg-surface-container-high" onclick="closeRejectModal()" type="button">Hủy bỏ</button>
                <button class="flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-error text-on-error font-label-md text-label-md font-bold hover:opacity-90 shadow-sm" type="submit">
                    <span class="material-symbols-outlined text-[18px]">cancel</span><span>Xác nhận từ chối</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal(actionUrl, title, author) {
        document.getElementById('reject-form').action = actionUrl;
        document.getElementById('modal-post-title').textContent = title;
        document.getElementById('modal-post-author').textContent = 'Tác giả: ' + author;
        document.getElementById('reject-reason-text').value = '';
        document.getElementById('reject-modal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('reject-modal').classList.add('hidden');
    }
    function applyReasonSnippet(text) {
        const ta = document.getElementById('reject-reason-text');
        ta.value = ta.value ? ta.value + ' ' + text : text;
        ta.focus();
    }
</script>
@endpush
