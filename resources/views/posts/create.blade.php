@extends('layouts.member')

@section('title', 'Viết bài mới')

@section('content')
<div class="flex flex-col w-full">
    <div class="relative w-full max-w-[1200px] mx-auto px-margin-mobile md:px-margin py-space-lg">
        {{-- Breadcrumb & Header --}}
        <div class="flex flex-col gap-space-xs mb-space-lg">
            <nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
                <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Trang chủ</a>
                <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
                <span class="text-on-surface font-semibold">Viết bài mới</span>
            </nav>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm pt-space-xs">
                <div>
                    <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">Tạo bài viết mới</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-0.5">Chia sẻ kiến thức kỹ thuật, tư duy lập trình và trải nghiệm thực chiến cùng cộng đồng độc giả MyBlog.</p>
                </div>
                <div class="hidden lg:flex items-center gap-space-md p-space-sm px-space-md rounded-xl bg-surface-container-low shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">schedule</span>
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Thời gian đọc</span>
                            <span class="font-label-md text-label-md font-semibold text-on-surface" id="stat-read-time">0 phút</span>
                        </div>
                    </div>
                    <div class="w-px h-6 bg-surface-container-high"></div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-tertiary text-[20px]">format_align_left</span>
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Tổng số từ</span>
                            <span class="font-label-md text-label-md font-semibold text-on-surface" id="stat-word-count">0 từ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-space-lg p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-3">
                <span class="material-symbols-outlined text-error text-[20px] mt-0.5">error</span>
                <ul class="list-disc pl-4 font-body-sm text-body-sm">
                    @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
            @csrf

            {{-- Left Column (8 cols) --}}
            <div class="lg:col-span-8 flex flex-col gap-space-lg">
                {{-- Title --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-sm">
                    <div class="flex items-center justify-between">
                        <label class="font-label-md text-label-md font-semibold text-on-surface flex items-center gap-1.5" for="post-title">
                            <span>Tiêu đề bài viết</span><span class="text-error">*</span>
                        </label>
                        <span class="font-label-sm text-label-sm text-outline font-mono" id="title-counter">0/120</span>
                    </div>
                    <input name="title" value="{{ old('title') }}" required maxlength="120" id="post-title"
                           class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low border-0 text-on-surface font-headline-sm text-headline-sm placeholder:text-outline outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary shadow-sm transition-all"
                           placeholder="Nhập tiêu đề bài viết cuốn hút..." type="text">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Một tiêu đề chuẩn kỹ thuật, ngắn gọn và rõ ý sẽ thu hút độc giả hơn.</p>
                </div>

                {{-- Category & Excerpt --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-lg">
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md font-semibold text-on-surface flex items-center gap-1.5" for="post-category">
                            <span>Chuyên mục chính</span><span class="text-error">*</span>
                        </label>
                        <div class="relative">
                            <select name="category_id" id="post-category" required class="w-full appearance-none border-0 px-space-md py-space-sm pr-10 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all cursor-pointer shadow-sm">
                                <option value="">Chọn chuyên mục...</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">unfold_more</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-space-xs">
                        <div class="flex items-center justify-between">
                            <label class="font-label-md text-label-md font-semibold text-on-surface" for="post-excerpt">Mô tả ngắn (Trích đoạn bài viết)</label>
                            <span class="font-label-sm text-label-sm text-outline font-mono" id="excerpt-counter">0/250</span>
                        </div>
                        <textarea name="excerpt" id="post-excerpt" maxlength="250" rows="3"
                                  class="w-full p-space-md rounded-lg bg-surface-container-low border-0 text-on-surface font-body-sm text-body-sm placeholder:text-outline outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary resize-none shadow-sm transition-all"
                                  placeholder="Tóm tắt ngắn gọn luận điểm chính (để trống hệ thống sẽ tự trích từ nội dung)...">{{ old('excerpt') }}</textarea>
                    </div>
                </div>

                {{-- Cover Image --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md font-semibold text-on-surface">Ảnh đại diện bài viết</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Tỷ lệ khuyến nghị 16:9, hỗ trợ JPG, PNG, WEBP tối đa 5MB.</span>
                        </div>
                        <span class="hidden sm:inline-block px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-medium">16:9 Landscape</span>
                    </div>
                    <div class="relative group cursor-pointer overflow-hidden rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col items-center justify-center p-space-lg text-center" style="aspect-ratio: 16/9;">
                        <input name="cover_image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20" id="file-cover-input" type="file">
                        <div class="flex flex-col items-center justify-center gap-space-xs z-10" id="dropzone-empty">
                            <div class="w-14 h-14 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-[28px]">add_photo_alternate</span>
                            </div>
                            <p class="font-label-md text-label-md font-semibold text-on-surface mt-2">Kéo thả hình ảnh vào đây, hoặc <span class="text-primary underline">chọn từ thiết bị</span></p>
                            <p class="font-label-sm text-label-sm text-outline">Định dạng JPG, PNG hoặc WEBP (Tối đa 5.0 MB)</p>
                        </div>
                        <div class="hidden absolute inset-0 z-10 w-full h-full" id="dropzone-preview">
                            <img class="w-full h-full object-cover" id="preview-img" src="" alt="Xem trước ảnh bìa">
                            <div class="absolute bottom-3 right-3 flex items-center gap-2 z-30">
                                <button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest/90 font-label-sm text-label-sm text-on-surface hover:bg-surface-container-lowest shadow-md flex items-center gap-1" id="btn-change-image" type="button">
                                    <span class="material-symbols-outlined text-[16px]">autorenew</span> Thay đổi
                                </button>
                                <button class="px-3 py-1.5 rounded-lg bg-error text-on-error font-label-sm text-label-sm hover:opacity-90 shadow-md flex items-center gap-1" id="btn-remove-image" type="button">
                                    <span class="material-symbols-outlined text-[16px]">delete</span> Xóa ảnh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content Editor --}}
                <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
                    <div class="bg-surface-container-low px-space-md py-2 flex flex-wrap items-center gap-1">
                        <div class="flex items-center bg-surface-container-lowest rounded-lg p-0.5 shadow-sm">
                            <button onclick="wrapTag('<strong>','</strong>')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="In đậm" type="button"><span class="material-symbols-outlined text-[18px]">format_bold</span></button>
                            <button onclick="wrapTag('<em>','</em>')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="In nghiêng" type="button"><span class="material-symbols-outlined text-[18px]">format_italic</span></button>
                            <button onclick="wrapTag('<u>','</u>')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Gạch chân" type="button"><span class="material-symbols-outlined text-[18px]">format_underlined</span></button>
                        </div>
                        <div class="flex items-center bg-surface-container-lowest rounded-lg p-0.5 shadow-sm">
                            <button onclick="wrapTag('\n<h2>','</h2>\n')" class="px-2 h-8 rounded font-label-sm text-label-sm font-bold text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Tiêu đề H2" type="button">H2</button>
                            <button onclick="wrapTag('\n<h3>','</h3>\n')" class="px-2 h-8 rounded font-label-sm text-label-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Tiêu đề H3" type="button">H3</button>
                        </div>
                        <div class="flex items-center bg-surface-container-lowest rounded-lg p-0.5 shadow-sm">
                            <button onclick="wrapTag('\n<ul>\n  <li>','</li>\n</ul>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Danh sách" type="button"><span class="material-symbols-outlined text-[18px]">format_list_bulleted</span></button>
                            <button onclick="wrapTag('\n<ol>\n  <li>','</li>\n</ol>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Danh sách số" type="button"><span class="material-symbols-outlined text-[18px]">format_list_numbered</span></button>
                        </div>
                        <div class="flex items-center bg-surface-container-lowest rounded-lg p-0.5 shadow-sm">
                            <button onclick="wrapTag('\n<blockquote>','</blockquote>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Trích dẫn" type="button"><span class="material-symbols-outlined text-[18px]">format_quote</span></button>
                            <button onclick="wrapTag('\n<pre><code>','</code></pre>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Khối mã" type="button"><span class="material-symbols-outlined text-[18px]">code_blocks</span></button>
                            <button onclick="wrapTag('<code>','</code>')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Code nội dòng" type="button"><span class="material-symbols-outlined text-[18px]">terminal</span></button>
                        </div>
                        <div class="flex items-center bg-surface-container-lowest rounded-lg p-0.5 shadow-sm">
                            <button onclick="insertLink()" class="w-8 h-8 rounded flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container" title="Chèn liên kết" type="button"><span class="material-symbols-outlined text-[18px]">link</span></button>
                        </div>
                    </div>

                    <div class="p-space-lg min-h-[380px] bg-surface-container-lowest flex flex-col">
                        <textarea name="content" id="editor-body" required rows="14"
                                  class="w-full flex-grow bg-transparent border-0 text-on-surface font-body-lg text-body-lg placeholder:text-outline outline-none focus:ring-0 resize-y leading-relaxed"
                                  placeholder="Bắt đầu chia sẻ nội dung bài viết của bạn tại đây (hỗ trợ văn bản thuần hoặc HTML cơ bản như <h2>, <p>, <pre><code>)...">{{ old('content') }}</textarea>
                    </div>

                    <div class="px-space-md py-space-xs bg-surface-container-low flex flex-wrap items-center justify-between gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
                        <div class="flex items-center gap-space-md">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">description</span><span id="editor-word-count">0 từ</span></span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">timelapse</span><span id="editor-reading-time">~ 0 phút đọc</span></span>
                        </div>
                        <span class="text-outline">Nội dung sẽ được làm sạch HTML tự động</span>
                    </div>
                </div>

                {{-- Preset Tags Selector (Moved to bottom, admin-defined only) --}}
                @php
                    $availableTags = \App\Models\Post::availableTags();
                    $selectedTags = array_values(array_filter(array_map('trim', explode(',', (string) old('tags', '')))));
                @endphp
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-label-md text-label-md font-semibold text-on-surface flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-primary text-[20px]">sell</span>
                                <span>Thẻ bài viết</span>
                            </span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Chọn các thẻ có sẵn phù hợp với nội dung bài viết (tối đa 8 thẻ).</span>
                        </div>
                        <span id="selected-tags-count" class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-semibold">
                            Đã chọn {{ count($selectedTags) }}/8
                        </span>
                    </div>
                    <input type="hidden" name="tags" id="post-tags" value="{{ implode(',', $selectedTags) }}">
                    <div class="flex flex-wrap gap-2" id="tag-pills-container">
                        @foreach ($availableTags as $tagSlug => $tagLabel)
                            @php $isActive = in_array($tagSlug, $selectedTags, true); @endphp
                            <button type="button"
                                    data-tag="{{ $tagSlug }}"
                                    onclick="togglePresetTag(this)"
                                    aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                                    class="tag-pill inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full font-label-md text-label-md transition-all duration-150 cursor-pointer select-none {{ $isActive ? 'bg-primary text-on-primary font-semibold shadow-md ring-2 ring-primary/25 -translate-y-0.5' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                                <span class="material-symbols-outlined text-[15px] tag-pill-icon">{{ $isActive ? 'check' : 'tag' }}</span>
                                <span>{{ $tagLabel }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right Column (4 cols) --}}
            <div class="lg:col-span-4 flex flex-col gap-space-lg sticky top-20">
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex items-center justify-between pb-space-xs">
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[24px]">send</span>Đăng bài
                        </h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-fixed font-label-sm text-label-sm font-semibold">Bản nháp</span>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div class="p-space-md rounded-xl bg-tertiary-fixed/40 flex items-start gap-space-sm shadow-sm">
                            <span class="material-symbols-outlined text-tertiary text-[22px] flex-shrink-0 mt-0.5">verified_user</span>
                            <div class="flex flex-col gap-0.5">
                                <p class="font-label-md text-label-md font-semibold text-on-surface">Quyền Quản trị viên</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Bài viết của Admin sẽ được xuất bản công khai ngay lập tức mà không cần qua bước chờ duyệt.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="p-space-md rounded-xl bg-surface-container flex items-start gap-space-sm shadow-sm">
                            <span class="material-symbols-outlined text-primary text-[22px] flex-shrink-0 mt-0.5">info</span>
                            <div class="flex flex-col gap-0.5">
                                <p class="font-label-md text-label-md font-semibold text-on-surface">Chính sách kiểm duyệt</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Bài viết sẽ được quản trị viên kiểm tra chất lượng trước khi hiển thị công khai trên MyBlog.
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-space-xs p-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                        <div class="flex items-center justify-between py-1">
                            <span class="text-on-surface-variant">Tác giả:</span>
                            <span class="font-semibold text-on-surface flex items-center gap-1.5">
                                <x-avatar :user="auth()->user()" size="w-5 h-5" text="text-[11px]" />
                                {{ auth()->user()->name }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-1">
                            <span class="text-on-surface-variant">Vai trò:</span>
                            <span class="font-medium text-on-surface">{{ auth()->user()->role_label }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-space-sm pt-space-xs">
                        <button name="action" value="submit" type="submit"
                                class="w-full py-space-sm px-space-md rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-semibold shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">rocket_launch</span>
                            {{ auth()->user()->isAdmin() ? 'Đăng bài viết ngay' : 'Gửi duyệt bài viết' }}
                        </button>
                        <button name="action" value="draft" type="submit"
                                class="w-full py-space-sm px-space-md rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant">save</span>
                            Lưu bản nháp
                        </button>
                        <div class="pt-space-xs text-center">
                            <a class="font-label-md text-label-md text-outline hover:text-on-surface transition-colors inline-flex items-center gap-1" href="{{ route('my.posts') }}">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>Hủy và quay lại
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Community Guidelines --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex items-center gap-2 pb-1">
                        <span class="material-symbols-outlined text-tertiary text-[22px]">verified</span>
                        <h3 class="font-headline-sm text-headline-sm font-semibold text-on-surface">Quy chuẩn MyBlog</h3>
                    </div>
                    <ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
                        <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span><span><strong class="text-on-surface">Tính xác thực:</strong> Chia sẻ giải pháp đã kiểm chứng và có ví dụ cụ thể.</span></li>
                        <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span><span><strong class="text-on-surface">Định dạng rõ ràng:</strong> Chia đoạn bằng thẻ H2/H3 và bọc mã nguồn bằng khối code.</span></li>
                        <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span><span><strong class="text-on-surface">Không spam:</strong> Không chèn nội dung quảng cáo hoặc sao chép không nguồn.</span></li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function wrapTag(before, after) {
        const el = document.getElementById('editor-body');
        if (!el) return;
        const start = el.selectionStart, end = el.selectionEnd;
        const sel = el.value.substring(start, end) || 'nội dung';
        el.value = el.value.substring(0, start) + before + sel + after + el.value.substring(end);
        el.focus();
        el.selectionStart = start + before.length;
        el.selectionEnd = start + before.length + sel.length;
        el.dispatchEvent(new Event('input'));
    }

    function insertLink() {
        const url = prompt('Nhập đường dẫn URL (https://...):', 'https://');
        if (!url) return;
        wrapTag(`<a href="${url}" target="_blank">`, '</a>');
    }

    function togglePresetTag(btn) {
        const input = document.getElementById('post-tags');
        const counter = document.getElementById('selected-tags-count');
        if (!input) return;
        const tag = btn.dataset.tag;
        let current = input.value ? input.value.split(',').map(s => s.trim()).filter(Boolean) : [];
        const exists = current.includes(tag);

        if (exists) {
            current = current.filter(t => t !== tag);
        } else {
            if (current.length >= 8) return;
            current.push(tag);
        }

        input.value = current.join(',');
        const active = current.includes(tag);
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        btn.className = 'tag-pill inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full font-label-md text-label-md transition-all duration-150 cursor-pointer select-none '
            + (active
                ? 'bg-primary text-on-primary font-semibold shadow-md ring-2 ring-primary/25 -translate-y-0.5'
                : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-on-surface');
        const icon = btn.querySelector('.tag-pill-icon');
        if (icon) icon.textContent = active ? 'check' : 'tag';
        if (counter) counter.textContent = `Đã chọn ${current.length}/8`;
    }

    (function () {
        const titleInput = document.getElementById('post-title');
        const titleCounter = document.getElementById('title-counter');
        const syncTitle = () => {
            if (!titleInput || !titleCounter) return;
            const len = titleInput.value.length;
            titleCounter.textContent = `${len}/120`;
            titleCounter.classList.toggle('text-error', len >= 115);
        };
        titleInput?.addEventListener('input', syncTitle);
        syncTitle();

        const excerptInput = document.getElementById('post-excerpt');
        const excerptCounter = document.getElementById('excerpt-counter');
        const syncExcerpt = () => {
            if (!excerptInput || !excerptCounter) return;
            excerptCounter.textContent = `${excerptInput.value.length}/250`;
        };
        excerptInput?.addEventListener('input', syncExcerpt);
        syncExcerpt();

        const bodyInput = document.getElementById('editor-body');
        const syncWords = () => {
            if (!bodyInput) return;
            const plain = bodyInput.value.replace(/<[^>]+>/g, ' ').trim();
            const words = plain ? plain.split(/\s+/).filter(Boolean).length : 0;
            const mins = Math.max(words ? 1 : 0, Math.ceil(words / 200));
            document.getElementById('editor-word-count').textContent = `${words} từ`;
            document.getElementById('editor-reading-time').textContent = `~ ${mins} phút đọc`;
            document.getElementById('stat-word-count').textContent = `${words} từ`;
            document.getElementById('stat-read-time').textContent = `${mins} phút`;
        };
        bodyInput?.addEventListener('input', syncWords);
        syncWords();

        const fileInput = document.getElementById('file-cover-input');
        const dropEmpty = document.getElementById('dropzone-empty');
        const dropPreview = document.getElementById('dropzone-preview');
        const previewImg = document.getElementById('preview-img');
        fileInput?.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    dropEmpty.classList.add('hidden');
                    dropPreview.classList.remove('hidden');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
        document.getElementById('btn-change-image')?.addEventListener('click', (e) => { e.stopPropagation(); fileInput.click(); });
        document.getElementById('btn-remove-image')?.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.value = '';
            previewImg.src = '';
            dropPreview.classList.add('hidden');
            dropEmpty.classList.remove('hidden');
        });
    })();
</script>
@endpush
