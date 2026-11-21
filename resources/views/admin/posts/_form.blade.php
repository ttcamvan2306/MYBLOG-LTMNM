@php
    $isEdit = isset($post);
    $rawStatus = old('status', $isEdit ? $post->status : 'published');
    $currentStatus = in_array($rawStatus, ['published', 'draft'], true) ? $rawStatus : 'published';
@endphp

@if ($errors->any())
    <div class="p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-3">
        <span class="material-symbols-outlined text-error text-[20px] mt-0.5">error</span>
        <ul class="list-disc pl-4 font-body-sm text-body-sm">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
    @csrf
    @if ($isEdit)
        @method('PUT')
        <input type="hidden" name="remove_cover" id="admin-remove-cover" value="0">
    @endif

    {{-- Left Column (8 cols) --}}
    <div class="lg:col-span-8 flex flex-col gap-space-lg">
        {{-- Title & Excerpt --}}
        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-lg">
            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between items-center">
                    <label class="font-label-md text-label-md font-bold text-on-surface" for="post-title">Tiêu đề bài viết <span class="text-error">*</span></label>
                    <span class="font-label-sm text-label-sm text-outline" id="title-counter">0 / 120 ký tự</span>
                </div>
                <input name="title" id="post-title" maxlength="120" required type="text" value="{{ old('title', $isEdit ? $post->title : '') }}"
                       class="w-full px-space-md py-3 rounded-lg bg-surface-container-low border-0 font-headline-sm text-headline-sm font-semibold text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-colors"
                       placeholder="Nhập tiêu đề bài viết tại đây...">
                @if ($isEdit)
                    <div class="flex items-center gap-1.5 text-outline font-label-sm text-label-sm pt-1">
                        <span class="material-symbols-outlined text-[14px]">link</span>
                        <span>Slug:</span>
                        <span class="text-primary font-mono bg-surface-container-high px-1.5 py-0.5 rounded">{{ $post->slug }}</span>
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md font-bold text-on-surface" for="post-excerpt">Mô tả ngắn</label>
                <textarea name="excerpt" id="post-excerpt" maxlength="250" rows="3"
                          class="w-full p-space-md rounded-lg bg-surface-container-low border-0 font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-colors resize-none"
                          placeholder="Tóm tắt nội dung hiển thị trên thẻ bài viết...">{{ old('excerpt', $isEdit ? $post->excerpt : '') }}</textarea>
            </div>
        </div>

        {{-- Cover Image --}}
        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">image</span><span>Ảnh đại diện bài viết</span>
            </h2>
            <input name="cover_image" id="admin-cover-input" type="file" accept="image/*" class="hidden">
            <div class="grid grid-cols-1 md:flex gap-space-md items-start">
                <div class="relative w-full md:w-64 h-44 rounded-lg overflow-hidden shadow-sm bg-surface-container-low shrink-0 flex items-center justify-center">
                    <img id="admin-cover-img" src="{{ $isEdit && $post->cover_url ? $post->cover_url : '' }}" alt="Ảnh bìa" class="w-full h-full object-cover {{ $isEdit && $post->cover_url ? '' : 'hidden' }}">
                    <span id="admin-cover-placeholder" class="material-symbols-outlined text-[36px] text-outline {{ $isEdit && $post->cover_url ? 'hidden' : '' }}">image</span>
                </div>
                <div onclick="document.getElementById('admin-cover-input').click()" class="flex-1 p-space-md rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors flex flex-col items-center justify-center gap-1 text-center cursor-pointer min-h-[176px]">
                    <span class="material-symbols-outlined text-primary text-[28px]">cloud_upload</span>
                    <span class="font-label-md text-label-md font-semibold text-on-surface">Chọn ảnh đại diện từ máy tính</span>
                    <span class="font-label-sm text-label-sm text-outline">JPG, PNG, WEBP (Tối đa 5MB)</span>
                    @if ($isEdit && $post->cover_url)
                        <button type="button" onclick="event.stopPropagation(); clearAdminCover()" class="mt-2 px-3 py-1 rounded-lg bg-error-container text-error font-label-sm text-label-sm font-semibold">Xóa ảnh hiện tại</button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Content Editor --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-space-lg pt-space-md pb-2 flex items-center justify-between">
                <label class="font-label-md text-label-md font-bold text-on-surface" for="admin-editor-body">Nội dung bài viết <span class="text-error">*</span></label>
                <span class="font-label-sm text-label-sm text-outline" id="admin-word-stat"></span>
            </div>
            <div class="px-space-md py-2 bg-surface-container-low flex flex-wrap items-center gap-1">
                <button onclick="adminWrap('<strong>','</strong>')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface hover:bg-surface-container-high" title="Đậm" type="button"><span class="material-symbols-outlined text-[18px]">format_bold</span></button>
                <button onclick="adminWrap('<em>','</em>')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface hover:bg-surface-container-high" title="Nghiêng" type="button"><span class="material-symbols-outlined text-[18px]">format_italic</span></button>
                <button onclick="adminWrap('\n<h2>','</h2>\n')" class="px-2 h-8 rounded font-bold text-xs text-on-surface hover:bg-surface-container-high" title="H2" type="button">H2</button>
                <button onclick="adminWrap('\n<h3>','</h3>\n')" class="px-2 h-8 rounded font-semibold text-xs text-on-surface hover:bg-surface-container-high" title="H3" type="button">H3</button>
                <button onclick="adminWrap('\n<ul>\n  <li>','</li>\n</ul>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface hover:bg-surface-container-high" title="Danh sách" type="button"><span class="material-symbols-outlined text-[18px]">format_list_bulleted</span></button>
                <button onclick="adminWrap('\n<blockquote>','</blockquote>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface hover:bg-surface-container-high" title="Trích dẫn" type="button"><span class="material-symbols-outlined text-[18px]">format_quote</span></button>
                <button onclick="adminWrap('\n<pre><code>','</code></pre>\n')" class="w-8 h-8 rounded flex items-center justify-center text-on-surface hover:bg-surface-container-high" title="Khối mã" type="button"><span class="material-symbols-outlined text-[18px]">code_blocks</span></button>
            </div>
            <div class="p-space-lg">
                <textarea name="content" id="admin-editor-body" required rows="16"
                          class="w-full bg-transparent border-0 font-body-md text-body-md text-on-surface leading-relaxed focus:ring-0 resize-y"
                          placeholder="Nhập nội dung bài viết (hỗ trợ HTML cơ bản hoặc văn bản thuần)...">{{ old('content', $isEdit ? $post->content : '') }}</textarea>
            </div>
        </div>

        {{-- Tags (Preset tags at bottom) --}}
        @php
            $availableTags = \App\Models\Post::availableTags();
            $selectedTags = array_values(array_filter(array_map('trim', explode(',', (string) old('tags', $isEdit ? ($post->tags ?? '') : '')))));
        @endphp
        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-col gap-0.5">
                    <span class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">sell</span>
                        <span>Thẻ bài viết</span>
                    </span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">Chọn các thẻ mặc định cho bài viết (tối đa 8 thẻ).</span>
                </div>
                <span id="selected-tags-count" class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-semibold">
                    Đã chọn {{ count($selectedTags) }}/8
                </span>
            </div>
            <input type="hidden" name="tags" id="admin-tags" value="{{ implode(',', $selectedTags) }}">
            <div class="flex flex-wrap gap-2">
                @foreach ($availableTags as $tagSlug => $tagLabel)
                    @php $isActive = in_array($tagSlug, $selectedTags, true); @endphp
                    <button type="button"
                            data-tag="{{ $tagSlug }}"
                            onclick="toggleAdminPresetTag(this)"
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
            <div class="flex items-center justify-between pb-2 border-b border-surface-container-high">
                <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">publish</span><span>Trạng thái &amp; Xuất bản</span>
                </h2>
            </div>

            <div class="flex flex-col gap-2">
                @foreach (['published' => 'Xuất bản công khai', 'draft' => 'Lưu bản nháp'] as $val => $lbl)
                    <label class="flex items-center gap-space-sm p-space-sm rounded-lg border cursor-pointer transition-colors {{ $currentStatus === $val ? 'bg-surface-container-low border-primary/40' : 'border-outline-variant/50 hover:bg-surface-container-low' }}">
                        <input type="radio" name="status" value="{{ $val }}" @checked($currentStatus === $val) class="w-4 h-4 text-primary focus:ring-primary">
                        <span class="font-label-md text-label-md font-semibold text-on-surface">{{ $lbl }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface-variant" for="published-at">Ngày giờ xuất bản (tùy chọn)</label>
                <input name="published_at" id="published-at" type="datetime-local"
                       value="{{ old('published_at', $isEdit && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                       class="w-full px-3 py-2 rounded-lg bg-surface-container-low border-0 font-body-sm text-body-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center gap-space-sm pt-2 border-t border-surface-container-high">
                <a href="{{ route('admin.posts.index') }}" class="flex-1 py-2.5 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-label-md text-label-md text-center transition-colors">Hủy</a>
                <button type="submit" class="flex-1 py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md font-semibold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>{{ $isEdit ? 'Lưu thay đổi' : 'Lưu bài viết' }}</span>
                </button>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">category</span><span>Chuyên mục bài viết</span>
            </h2>
            <div class="flex flex-col gap-1.5">
                <label class="font-label-sm text-label-sm text-on-surface-variant font-medium" for="post-category">Chuyên mục <span class="text-error">*</span></label>
                <select name="category_id" id="post-category" required class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 font-body-sm text-body-sm text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                    <option value="">Chọn chuyên mục...</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) old('category_id', $isEdit ? $post->category_id : '') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    function adminWrap(before, after) {
        const el = document.getElementById('admin-editor-body');
        if (!el) return;
        const s = el.selectionStart, e = el.selectionEnd;
        const sel = el.value.substring(s, e) || 'nội dung';
        el.value = el.value.substring(0, s) + before + sel + after + el.value.substring(e);
        el.focus();
        syncAdminStats();
    }
    function syncAdminStats() {
        const t = document.getElementById('post-title');
        const tc = document.getElementById('title-counter');
        if (t && tc) tc.textContent = `${t.value.length} / 120 ký tự`;
        const b = document.getElementById('admin-editor-body');
        const ws = document.getElementById('admin-word-stat');
        if (b && ws) {
            const plain = b.value.replace(/<[^>]+>/g, ' ').trim();
            const words = plain ? plain.split(/\s+/).filter(Boolean).length : 0;
            ws.textContent = `${words} từ • ~${Math.max(1, Math.ceil(words / 200))} phút đọc`;
        }
    }
    document.getElementById('post-title')?.addEventListener('input', syncAdminStats);
    document.getElementById('admin-editor-body')?.addEventListener('input', syncAdminStats);
    syncAdminStats();

    document.getElementById('admin-cover-input')?.addEventListener('change', function () {
        if (!this.files?.[0]) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.getElementById('admin-cover-img');
            img.src = e.target.result;
            img.classList.remove('hidden');
            document.getElementById('admin-cover-placeholder')?.classList.add('hidden');
            const rm = document.getElementById('admin-remove-cover');
            if (rm) rm.value = '0';
        };
        reader.readAsDataURL(this.files[0]);
    });
    function clearAdminCover() {
        document.getElementById('admin-cover-input').value = '';
        document.getElementById('admin-cover-img').classList.add('hidden');
        document.getElementById('admin-cover-placeholder')?.classList.remove('hidden');
        const rm = document.getElementById('admin-remove-cover');
        if (rm) rm.value = '1';
    }
    function toggleAdminPresetTag(btn) {
        const input = document.getElementById('admin-tags');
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
</script>
@endpush
