@extends('layouts.member')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
@php
    $isRejected = $post->status === \App\Models\Post::REJECTED;
    $statusBadge = match ($post->status) {
        'published' => ['bg-tertiary-fixed text-on-tertiary-fixed-variant', 'bg-tertiary'],
        'pending' => ['bg-secondary-fixed text-on-secondary-fixed-variant', 'bg-secondary'],
        'rejected' => ['bg-error-container text-error', 'bg-error'],
        default => ['bg-surface-container text-on-surface-variant', 'bg-outline'],
    };
@endphp

<div class="flex flex-col w-full">
    {{-- Rejection Banner (only when status === rejected) --}}
    @if ($isRejected)
        <div class="w-full bg-error-container text-on-error-container py-space-md px-margin shadow-sm">
            <div class="max-w-[1200px] mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
                <div class="flex items-start gap-space-md">
                    <div class="w-10 h-10 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">warning</span>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-space-xs flex-wrap">
                            <span class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-error-container">Bài viết bị từ chối phê duyệt</span>
                            <span class="px-space-xs py-0.5 rounded-full bg-error/15 text-error font-label-sm text-label-sm uppercase tracking-wider font-semibold">Cần chỉnh sửa</span>
                        </div>
                        <p class="font-body-md text-body-md mt-1 text-on-error-container/90">
                            <strong class="font-semibold text-error">Lý do từ Admin:</strong> {{ $post->reject_reason ?: 'Vui lòng rà soát lại nội dung theo quy chuẩn biên tập.' }}
                        </p>
                        <div class="flex items-center gap-space-md mt-2 text-on-error-container/75 font-body-sm text-body-sm">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">schedule</span>
                                Cập nhật lúc {{ $post->updated_at->format('H:i - d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Breadcrumb & Context Header --}}
    <div class="w-full bg-surface-container-low py-space-md px-margin">
        <div class="max-w-[1200px] mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
                <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Trang chủ</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <a class="hover:text-primary transition-colors" href="{{ route('my.posts') }}">Bài viết của tôi</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-on-surface font-semibold truncate max-w-xs sm:max-w-md">Chỉnh sửa bài viết</span>
            </div>
            <div class="flex items-center gap-space-sm text-outline font-label-sm text-label-sm">
                <span>ID #{{ $post->id }}</span>
                <span>•</span>
                <span>Cập nhật {{ $post->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>

    <div class="w-full max-w-[1200px] mx-auto px-margin py-space-xl">
        @if ($errors->any())
            <div class="mb-space-lg p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-3">
                <span class="material-symbols-outlined text-error text-[20px] mt-0.5">error</span>
                <ul class="list-disc pl-4 font-body-sm text-body-sm">
                    @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
            @csrf
            @method('PUT')
            <input type="hidden" name="remove_cover" id="remove-cover-flag" value="0">

            {{-- Primary Editor Column (8 cols) --}}
            <section class="lg:col-span-8 flex flex-col gap-space-lg">
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex items-center justify-between">
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary">edit_document</span>Thông tin tổng quan
                        </h2>
                        <span class="font-label-sm text-label-sm px-space-sm py-1 bg-surface-container text-on-surface-variant rounded-full">Bắt buộc</span>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <div class="flex justify-between items-center">
                            <label class="font-label-md text-label-md font-semibold text-on-surface" for="post-title">Tiêu đề bài viết</label>
                            <span class="font-label-sm text-label-sm text-outline font-mono" id="title-counter">{{ mb_strlen(old('title', $post->title)) }}/120</span>
                        </div>
                        <input name="title" id="post-title" maxlength="120" required type="text" value="{{ old('title', $post->title) }}"
                               oninput="document.getElementById('title-counter').textContent = this.value.length + '/120'"
                               class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low border-0 text-on-surface font-headline-sm text-headline-sm font-semibold outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary shadow-sm transition-all">
                    </div>

                    <div class="flex flex-col gap-1.5 pt-space-xs">
                        <label class="font-label-md text-label-md font-semibold text-on-surface" for="post-category">Chuyên mục chính</label>
                        <div class="relative">
                            <select name="category_id" id="post-category" required class="w-full px-space-md py-space-sm rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary shadow-sm appearance-none cursor-pointer">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected((string) old('category_id', $post->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-outline">expand_more</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 pt-space-xs">
                        <div class="flex justify-between items-center">
                            <label class="font-label-md text-label-md font-semibold text-on-surface" for="post-summary">Mô tả ngắn</label>
                            <span class="font-label-sm text-label-sm text-outline font-mono" id="excerpt-counter">{{ mb_strlen(old('excerpt', $post->excerpt ?? '')) }}/250</span>
                        </div>
                        <textarea name="excerpt" id="post-summary" maxlength="250" rows="3"
                                  oninput="document.getElementById('excerpt-counter').textContent = this.value.length + '/250'"
                                  class="w-full p-space-md rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary shadow-sm transition-all resize-none">{{ old('excerpt', $post->excerpt) }}</textarea>
                    </div>

                    {{-- Cover Image --}}
                    <div class="flex flex-col gap-2 pt-space-xs">
                        <div class="flex items-center justify-between">
                            <label class="font-label-md text-label-md font-semibold text-on-surface">Ảnh bìa bài viết</label>
                            <span class="font-label-sm text-label-sm text-outline">Khuyến nghị tỉ lệ 16:9, tối đa 5MB</span>
                        </div>
                        <input name="cover_image" id="edit-cover-input" type="file" accept="image/*" class="hidden">
                        <div class="relative w-full h-64 rounded-xl overflow-hidden shadow-sm bg-surface-container-low flex items-center justify-center">
                            <img id="edit-cover-preview" src="{{ $post->cover_url ?? '' }}" alt="Ảnh bìa" class="w-full h-full object-cover {{ $post->cover_url ? '' : 'hidden' }}">
                            <div id="edit-cover-empty" class="text-center p-4 {{ $post->cover_url ? 'hidden' : '' }}">
                                <span class="material-symbols-outlined text-[36px] text-outline">image</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Chưa có ảnh bìa</p>
                            </div>
                            <div class="absolute bottom-3 right-3 flex items-center gap-space-xs">
                                <button type="button" onclick="document.getElementById('edit-cover-input').click()"
                                        class="px-space-md py-space-xs rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-md hover:bg-surface-container-high transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">change_circle</span>Thay đổi ảnh
                                </button>
                                <button type="button" id="btn-remove-edit-cover"
                                        class="p-space-xs rounded-lg bg-error text-on-error shadow-md hover:bg-error/90 transition-colors {{ $post->cover_url ? '' : 'hidden' }}" title="Xóa ảnh">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content Editor --}}
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
                        <div>
                            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Trình soạn thảo nội dung</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Chỉnh sửa nội dung bài viết và bấm Xem trước để kiểm tra hiển thị</p>
                        </div>
                        <div class="flex items-center gap-space-xs">
                            <button id="tab-write" type="button" onclick="setEditorMode('write')" class="px-space-sm py-1 rounded bg-primary-container text-on-primary font-label-sm text-label-sm font-medium">Soạn thảo</button>
                            <button id="tab-preview" type="button" onclick="setEditorMode('preview')" class="px-space-sm py-1 rounded bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Xem trước</button>
                        </div>
                    </div>

                    <div class="flex items-center flex-wrap gap-1 p-space-xs rounded-lg bg-surface-container-low">
                        <button onclick="wrapEdit('<strong>','</strong>')" class="p-1.5 rounded hover:bg-surface-container text-on-surface" title="Đậm" type="button"><span class="material-symbols-outlined text-[20px]">format_bold</span></button>
                        <button onclick="wrapEdit('<em>','</em>')" class="p-1.5 rounded hover:bg-surface-container text-on-surface" title="Nghiêng" type="button"><span class="material-symbols-outlined text-[20px]">format_italic</span></button>
                        <button onclick="wrapEdit('\n<h2>','</h2>\n')" class="px-2 py-1 rounded hover:bg-surface-container font-bold text-xs text-on-surface" title="H2" type="button">H2</button>
                        <button onclick="wrapEdit('\n<h3>','</h3>\n')" class="px-2 py-1 rounded hover:bg-surface-container font-semibold text-xs text-on-surface" title="H3" type="button">H3</button>
                        <div class="w-px h-5 bg-outline-variant mx-1 self-center"></div>
                        <button onclick="wrapEdit('\n<ul>\n  <li>','</li>\n</ul>\n')" class="p-1.5 rounded hover:bg-surface-container text-on-surface" title="Danh sách" type="button"><span class="material-symbols-outlined text-[20px]">format_list_bulleted</span></button>
                        <button onclick="wrapEdit('\n<blockquote>','</blockquote>\n')" class="p-1.5 rounded hover:bg-surface-container text-on-surface" title="Trích dẫn" type="button"><span class="material-symbols-outlined text-[20px]">format_quote</span></button>
                        <button onclick="wrapEdit('\n<pre><code>','</code></pre>\n')" class="p-1.5 rounded hover:bg-surface-container text-primary font-semibold" title="Khối mã" type="button"><span class="material-symbols-outlined text-[20px]">code</span></button>
                        <div class="ml-auto text-outline font-label-sm text-label-sm pr-2" id="edit-word-stat"></div>
                    </div>

                    <textarea name="content" id="edit-body" required rows="16"
                              class="w-full p-space-md rounded-xl bg-surface-container-low border-0 font-body-md text-body-md text-on-surface leading-relaxed focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary resize-y">{{ old('content', $post->content) }}</textarea>
                    <div id="edit-preview" class="hidden prose-post p-space-lg rounded-xl bg-surface-bright min-h-[360px]"></div>
                </div>

                {{-- Preset Tags Selector (at bottom) --}}
                @php
                    $availableTags = \App\Models\Post::availableTags();
                    $selectedTags = array_values(array_filter(array_map('trim', explode(',', (string) old('tags', $post->tags ?? '')))));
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
                    <div class="flex flex-wrap gap-2">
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
            </section>

            {{-- Sidebar Action Column (4 cols) --}}
            <aside class="lg:col-span-4 flex flex-col gap-space-lg sticky top-20">
                <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md">
                    <div class="flex items-center justify-between">
                        <span class="font-label-md text-label-md font-semibold text-on-surface">Trạng thái bài viết</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-bold {{ $statusBadge[0] }}">
                            <span class="w-2 h-2 rounded-full {{ $statusBadge[1] }}"></span>
                            {{ $post->status_label }}
                        </span>
                    </div>

                    <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1 text-on-surface font-body-sm text-body-sm">
                        <div class="flex justify-between">
                            <span class="text-outline">Tác giả:</span>
                            <span class="font-semibold text-on-surface">{{ $post->author?->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-outline">Ngày tạo:</span>
                            <span>{{ $post->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-outline">Lượt xem:</span>
                            <span class="font-semibold">{{ number_format($post->views) }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-space-sm pt-space-xs">
                        <button name="action" value="submit" type="submit"
                                class="w-full py-space-sm px-space-md rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-semibold shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-space-xs">
                            <span class="material-symbols-outlined text-[20px]">send</span>
                            {{ auth()->user()->isAdmin() ? 'Lưu & Xuất bản ngay' : ($isRejected ? 'Gửi duyệt lại ngay' : 'Lưu & Gửi duyệt') }}
                        </button>
                        <button name="action" value="draft" type="submit"
                                class="w-full py-space-sm px-space-md rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold shadow-sm transition-all flex items-center justify-center gap-space-xs">
                            <span class="material-symbols-outlined text-[20px]">save</span>
                            Lưu bản nháp
                        </button>
                        <a class="w-full py-space-xs text-center text-on-surface-variant hover:text-error font-label-md text-label-md transition-colors flex items-center justify-center gap-1" href="{{ route('my.posts') }}">
                            <span class="material-symbols-outlined text-[16px]">close</span>Hủy chỉnh sửa và quay lại
                        </a>
                    </div>
                </div>

                @if ($isRejected && $post->reject_reason)
                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-sm">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-error">assignment_late</span>
                            <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Phản hồi từ Ban Biên Tập</h3>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant whitespace-pre-line">{{ $post->reject_reason }}</p>
                    </div>
                @endif
            </aside>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function wrapEdit(before, after) {
        const el = document.getElementById('edit-body');
        if (!el) return;
        const s = el.selectionStart, e = el.selectionEnd;
        const sel = el.value.substring(s, e) || 'nội dung';
        el.value = el.value.substring(0, s) + before + sel + after + el.value.substring(e);
        el.focus();
        syncEditWords();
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

    function setEditorMode(mode) {
        const area = document.getElementById('edit-body');
        const prev = document.getElementById('edit-preview');
        const tw = document.getElementById('tab-write');
        const tp = document.getElementById('tab-preview');
        if (mode === 'preview') {
            prev.innerHTML = area.value;
            area.classList.add('hidden');
            prev.classList.remove('hidden');
            tp.className = 'px-space-sm py-1 rounded bg-primary-container text-on-primary font-label-sm text-label-sm font-medium';
            tw.className = 'px-space-sm py-1 rounded bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high';
        } else {
            prev.classList.add('hidden');
            area.classList.remove('hidden');
            tw.className = 'px-space-sm py-1 rounded bg-primary-container text-on-primary font-label-sm text-label-sm font-medium';
            tp.className = 'px-space-sm py-1 rounded bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high';
        }
    }

    function syncEditWords() {
        const el = document.getElementById('edit-body');
        const plain = (el?.value || '').replace(/<[^>]+>/g, ' ').trim();
        const words = plain ? plain.split(/\s+/).filter(Boolean).length : 0;
        const mins = Math.max(1, Math.ceil(words / 200));
        const stat = document.getElementById('edit-word-stat');
        if (stat) stat.textContent = `${words} từ • ${mins} phút đọc`;
    }
    document.getElementById('edit-body')?.addEventListener('input', syncEditWords);
    syncEditWords();

    document.getElementById('edit-cover-input')?.addEventListener('change', function () {
        if (!this.files?.[0]) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.getElementById('edit-cover-preview');
            img.src = e.target.result;
            img.classList.remove('hidden');
            document.getElementById('edit-cover-empty').classList.add('hidden');
            document.getElementById('btn-remove-edit-cover').classList.remove('hidden');
            document.getElementById('remove-cover-flag').value = '0';
        };
        reader.readAsDataURL(this.files[0]);
    });

    document.getElementById('btn-remove-edit-cover')?.addEventListener('click', function () {
        document.getElementById('edit-cover-input').value = '';
        document.getElementById('edit-cover-preview').classList.add('hidden');
        document.getElementById('edit-cover-empty').classList.remove('hidden');
        this.classList.add('hidden');
        document.getElementById('remove-cover-flag').value = '1';
    });
</script>
@endpush
