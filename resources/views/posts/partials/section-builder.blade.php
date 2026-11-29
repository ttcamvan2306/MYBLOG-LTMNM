@php
    $initialHtml = $initialContent ?? old('content', '');
    $targetTextareaId = $textareaId ?? 'editor-body';
@endphp

<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col" id="section-builder-root" data-textarea-id="{{ $targetTextareaId }}">
    {{-- Danh sách các Phần (Sections) --}}
    <div class="p-space-md sm:p-space-lg flex flex-col gap-4 bg-surface/50" id="sections-container"></div>

    {{-- Hidden textarea synced with form submission --}}
    <textarea name="content" id="{{ $targetTextareaId }}" class="hidden">{{ $initialHtml }}</textarea>

    {{-- Footer word count --}}
    <div class="px-space-md py-space-xs bg-surface-container-low border-t border-surface-container-high flex flex-wrap items-center justify-between gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
        <div class="flex items-center gap-space-md">
            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">layers</span><span id="builder-section-count">1 phần</span></span>
            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">description</span><span id="editor-word-count">0 từ</span></span>
            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">timelapse</span><span id="editor-reading-time">~ 0 phút đọc</span></span>
        </div>
    </div>
</div>

<script>
(function () {
    const root = document.getElementById('section-builder-root');
    if (!root) return;
    const textareaId = root.dataset.textareaId || 'editor-body';
    const hiddenTextarea = document.getElementById(textareaId);
    const container = document.getElementById('sections-container');
    const uploadUrl = {{ Js::from(route('posts.uploadImage')) }};

    let sectionUid = 0;

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value
            || '';
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function createImageCardElement(imgData = { url: '', caption: '' }) {
        const wrapper = document.createElement('div');
        wrapper.className = 'section-image-item rounded-xl border border-surface-container-high bg-surface-container-low/60 p-3 flex flex-col sm:flex-row gap-3 items-start sm:items-center';
        wrapper.dataset.url = imgData.url || '';

        wrapper.innerHTML = `
            <div class="w-full sm:w-44 h-28 rounded-lg overflow-hidden bg-surface-container shrink-0 flex items-center justify-center relative">
                <img src="${escapeHtml(imgData.url)}" alt="Ảnh minh họa" class="w-full h-full object-cover">
            </div>
            <div class="flex-1 w-full flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface flex items-center gap-1">
                        <span class="material-symbols-outlined text-primary text-[16px]">closed_caption</span>
                        <span>Chú thích ảnh (Caption)</span>
                    </label>
                    <button type="button" class="btn-remove-sec-img text-error hover:bg-error-container px-2 py-0.5 rounded-md font-label-sm text-label-sm font-semibold flex items-center gap-0.5 cursor-pointer">
                        <span class="material-symbols-outlined text-[15px]">delete</span>
                        <span>Xóa ảnh</span>
                    </button>
                </div>
                <input type="text" maxlength="200" value="${escapeHtml(imgData.caption || '')}"
                       placeholder="Nhập chú thích hiển thị bên dưới ảnh này (ví dụ: Hình 1: Mô hình hệ thống)..."
                       class="sec-img-caption w-full px-3 py-2 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:ring-2 focus:ring-primary outline-none">
            </div>
        `;

        wrapper.querySelector('.btn-remove-sec-img')?.addEventListener('click', () => {
            wrapper.remove();
            syncAllToTextarea();
        });
        wrapper.querySelector('.sec-img-caption')?.addEventListener('input', syncAllToTextarea);

        return wrapper;
    }

    function createSectionElement(data = { heading: '', bodyHtml: '', images: [] }) {
        sectionUid++;
        const uid = sectionUid;
        const card = document.createElement('div');
        card.className = 'section-block group/sec relative flex flex-col gap-2';
        card.dataset.uid = uid;

        card.innerHTML = `
            <div class="bg-surface-container-lowest rounded-xl border border-surface-container-high shadow-sm p-space-md sm:p-space-lg flex flex-col gap-3 transition-all focus-within:border-primary/50 focus-within:shadow-md">
                {{-- Thanh tiêu đề của Phần --}}
                <div class="flex items-center justify-between gap-2 pb-2 border-b border-surface-container-low">
                    <div class="flex items-center gap-2">
                        <span class="sec-badge px-2.5 py-1 rounded-lg bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-bold">
                            Phần 1
                        </span>
                        <span class="font-body-sm text-xs text-outline hidden sm:inline">Tiêu đề mục &amp; nội dung của phần</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" class="btn-move-up w-7 h-7 rounded-lg hover:bg-surface-container text-on-surface-variant flex items-center justify-center cursor-pointer" title="Đưa phần này lên trên">
                            <span class="material-symbols-outlined text-[17px]">arrow_upward</span>
                        </button>
                        <button type="button" class="btn-move-down w-7 h-7 rounded-lg hover:bg-surface-container text-on-surface-variant flex items-center justify-center cursor-pointer" title="Đưa phần này xuống dưới">
                            <span class="material-symbols-outlined text-[17px]">arrow_downward</span>
                        </button>
                        <button type="button" class="btn-delete-sec w-7 h-7 rounded-lg hover:bg-error-container text-error flex items-center justify-center cursor-pointer" title="Xóa phần này">
                            <span class="material-symbols-outlined text-[17px]">delete</span>
                        </button>
                    </div>
                </div>

                {{-- Ô nhập Tiêu đề phần (H2 - tùy chọn) --}}
                <div class="flex flex-col gap-1">
                    <input type="text" maxlength="150" value="${escapeHtml(data.heading || '')}"
                           placeholder="Tiêu đề của phần này (tùy chọn — ví dụ: 1. Bối cảnh và vấn đề)..."
                           class="sec-heading-input w-full px-3.5 py-2 rounded-lg bg-surface-container-low border-0 font-headline-sm text-[17px] font-bold text-on-surface placeholder:text-outline placeholder:font-normal focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary outline-none transition-all">
                </div>

                {{-- Thanh công cụ định dạng nhanh + Nút thêm ảnh cho phần này --}}
                <div onmousedown="event.preventDefault()" class="flex flex-wrap items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg bg-surface-container-low">
                    <div class="flex flex-wrap items-center gap-1">
                        <button type="button" data-cmd="bold" class="sec-cmd-btn w-7 h-7 rounded hover:bg-surface-container-lowest text-on-surface flex items-center justify-center cursor-pointer" title="In đậm (Ctrl+B)">
                            <span class="material-symbols-outlined text-[17px]">format_bold</span>
                        </button>
                        <button type="button" data-cmd="italic" class="sec-cmd-btn w-7 h-7 rounded hover:bg-surface-container-lowest text-on-surface flex items-center justify-center cursor-pointer" title="In nghiêng (Ctrl+I)">
                            <span class="material-symbols-outlined text-[17px]">format_italic</span>
                        </button>
                        <button type="button" data-cmd="underline" class="sec-cmd-btn w-7 h-7 rounded hover:bg-surface-container-lowest text-on-surface flex items-center justify-center cursor-pointer" title="Gạch chân (Ctrl+U)">
                            <span class="material-symbols-outlined text-[17px]">format_underlined</span>
                        </button>
                        <div class="w-px h-4 bg-surface-container-highest mx-1"></div>
                        <button type="button" data-cmd="insertUnorderedList" class="sec-cmd-btn w-7 h-7 rounded hover:bg-surface-container-lowest text-on-surface flex items-center justify-center cursor-pointer" title="Danh sách chấm">
                            <span class="material-symbols-outlined text-[17px]">format_list_bulleted</span>
                        </button>
                        <button type="button" data-cmd="insertOrderedList" class="sec-cmd-btn w-7 h-7 rounded hover:bg-surface-container-lowest text-on-surface flex items-center justify-center cursor-pointer" title="Danh sách số">
                            <span class="material-symbols-outlined text-[17px]">format_list_numbered</span>
                        </button>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <input type="file" accept="image/*" class="sec-file-input hidden">
                        <button type="button" class="btn-add-sec-image px-3 py-1 rounded-lg bg-surface-container-lowest hover:bg-primary hover:text-on-primary text-primary border border-primary/20 font-label-sm text-label-sm font-semibold shadow-sm flex items-center gap-1 cursor-pointer transition-all">
                            <span class="material-symbols-outlined text-[16px]">add_photo_alternate</span>
                            <span class="btn-add-sec-image-text">Thêm ảnh &amp; chú thích</span>
                        </button>
                    </div>
                </div>

                {{-- Khung soạn thảo nội dung của Phần --}}
                <div contenteditable="true"
                     data-placeholder="Nhập nội dung đoạn văn cho phần này..."
                     class="sec-body-editor prose-post w-full min-h-[120px] p-3.5 rounded-lg bg-surface-container-low/50 focus:bg-surface-container-lowest border border-transparent focus:border-primary/40 text-on-surface font-body-md text-body-md leading-relaxed outline-none transition-all empty:before:content-[attr(data-placeholder)] empty:before:text-outline">${data.bodyHtml || ''}</div>

                {{-- Danh sách ảnh + caption đã thêm vào Phần này --}}
                <div class="sec-images-list flex flex-col gap-2.5 empty:hidden"></div>
            </div>

            {{-- Thanh nút Dấu Cộng (+) ngay phía dưới mỗi phần để chèn phần tiếp theo --}}
            <div class="flex items-center justify-center gap-2 py-1">
                <div class="h-px flex-1 bg-surface-container-high"></div>
                <button type="button" class="btn-insert-below inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-surface-container-lowest hover:bg-primary text-primary hover:text-on-primary border border-primary/30 shadow-sm hover:shadow transition-all font-label-sm text-label-sm font-semibold cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Thêm phần mới</span>
                </button>
                <div class="h-px flex-1 bg-surface-container-high"></div>
            </div>
        `;

        const headingInput = card.querySelector('.sec-heading-input');
        const bodyEditor = card.querySelector('.sec-body-editor');
        const imagesList = card.querySelector('.sec-images-list');
        const fileInput = card.querySelector('.sec-file-input');
        const addImgBtn = card.querySelector('.btn-add-sec-image');
        const addImgText = card.querySelector('.btn-add-sec-image-text');

        // Khởi tạo các ảnh có sẵn của phần này (nếu có)
        if (Array.isArray(data.images)) {
            data.images.forEach(img => {
                if (img && img.url) {
                    imagesList.appendChild(createImageCardElement(img));
                }
            });
        }

        // Sự kiện định dạng văn bản (In đậm, In nghiêng, Gạch chân, Danh sách) trong phần này
        card.querySelectorAll('.sec-cmd-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                bodyEditor.focus({ preventScroll: true });
                document.execCommand(btn.dataset.cmd, false, null);
                syncAllToTextarea();
            });
        });

        // Sự kiện tải ảnh lên ngay trong phần này
        addImgBtn?.addEventListener('click', () => fileInput?.click());
        fileInput?.addEventListener('change', async function () {
            if (!this.files || !this.files[0]) return;
            const file = this.files[0];
            const formData = new FormData();
            formData.append('image', file);

            addImgBtn.disabled = true;
            addImgText.textContent = 'Đang tải ảnh...';

            try {
                const res = await fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Accept': 'application/json',
                    },
                    body: formData,
                });
                const json = await res.json();
                if (!res.ok || !json.url) {
                    throw new Error(json?.errors?.image?.[0] || json?.message || 'Không thể tải ảnh lên.');
                }
                const imgCard = createImageCardElement({ url: json.url, caption: '' });
                imagesList.appendChild(imgCard);
                syncAllToTextarea();
                imgCard.querySelector('.sec-img-caption')?.focus();
            } catch (err) {
                alert(err.message || 'Lỗi tải ảnh lên.');
            } finally {
                this.value = '';
                addImgBtn.disabled = false;
                addImgText.innerHTML = 'Thêm ảnh &amp; chú thích';
            }
        });

        // Sự kiện nhấn dấu (+) bên dưới để chèn phần mới ngay sau phần này
        card.querySelector('.btn-insert-below')?.addEventListener('click', () => {
            const newSec = createSectionElement({ heading: '', bodyHtml: '', images: [] });
            card.insertAdjacentElement('afterend', newSec);
            refreshSectionNumbers();
            syncAllToTextarea();
            newSec.querySelector('.sec-heading-input')?.focus();
        });

        // Di chuyển lên / xuống / xóa phần
        card.querySelector('.btn-move-up')?.addEventListener('click', () => {
            const prev = card.previousElementSibling;
            if (prev) {
                container.insertBefore(card, prev);
                refreshSectionNumbers();
                syncAllToTextarea();
            }
        });

        card.querySelector('.btn-move-down')?.addEventListener('click', () => {
            const next = card.nextElementSibling;
            if (next) {
                container.insertBefore(next, card);
                refreshSectionNumbers();
                syncAllToTextarea();
            }
        });

        card.querySelector('.btn-delete-sec')?.addEventListener('click', () => {
            const all = container.querySelectorAll('.section-block');
            if (all.length <= 1) {
                headingInput.value = '';
                bodyEditor.innerHTML = '';
                imagesList.innerHTML = '';
                syncAllToTextarea();
                return;
            }
            card.remove();
            refreshSectionNumbers();
            syncAllToTextarea();
        });

        headingInput?.addEventListener('input', syncAllToTextarea);
        bodyEditor?.addEventListener('input', syncAllToTextarea);

        return card;
    }

    function refreshSectionNumbers() {
        const blocks = container.querySelectorAll('.section-block');
        blocks.forEach((b, i) => {
            const badge = b.querySelector('.sec-badge');
            if (badge) badge.textContent = `Phần ${i + 1}`;
            const upBtn = b.querySelector('.btn-move-up');
            const downBtn = b.querySelector('.btn-move-down');
            if (upBtn) upBtn.classList.toggle('opacity-30', i === 0);
            if (downBtn) downBtn.classList.toggle('opacity-30', i === blocks.length - 1);
        });
        const countEl = document.getElementById('builder-section-count');
        if (countEl) countEl.textContent = `${blocks.length} phần`;
    }

    function syncAllToTextarea() {
        const blocks = container.querySelectorAll('.section-block');
        const htmlParts = [];

        blocks.forEach(b => {
            const heading = (b.querySelector('.sec-heading-input')?.value || '').trim();
            const bodyEditor = b.querySelector('.sec-body-editor');
            const rawBody = (bodyEditor?.innerHTML || '').trim();

            if (heading) {
                htmlParts.push(`<h2>${escapeHtml(heading)}</h2>`);
            }

            if (rawBody && rawBody !== '<br>') {
                if (!/^<(p|ul|ol|blockquote|pre|div|h[1-6])\b/i.test(rawBody)) {
                    htmlParts.push(`<p>${rawBody}</p>`);
                } else {
                    htmlParts.push(rawBody);
                }
            }

            b.querySelectorAll('.section-image-item').forEach(imgItem => {
                const url = (imgItem.dataset.url || '').trim();
                const cap = (imgItem.querySelector('.sec-img-caption')?.value || '').trim();
                if (url) {
                    const altText = escapeHtml(cap || heading || 'Hình ảnh bài viết');
                    if (cap) {
                        htmlParts.push(`<figure><img src="${escapeHtml(url)}" alt="${altText}"><figcaption>${escapeHtml(cap)}</figcaption></figure>`);
                    } else {
                        htmlParts.push(`<figure><img src="${escapeHtml(url)}" alt="${altText}"></figure>`);
                    }
                }
            });
        });

        if (hiddenTextarea) {
            hiddenTextarea.value = htmlParts.join('\n');
            hiddenTextarea.dispatchEvent(new Event('input'));
        }
        updateWordStats(hiddenTextarea?.value || '');
    }

    function updateWordStats(html) {
        const plain = html.replace(/<[^>]+>/g, ' ').trim();
        const words = plain ? plain.split(/\s+/).filter(Boolean).length : 0;
        const mins = Math.max(words ? 1 : 0, Math.ceil(words / 200));

        const wc1 = document.getElementById('editor-word-count');
        const rt1 = document.getElementById('editor-reading-time');
        const wc2 = document.getElementById('stat-word-count');
        const rt2 = document.getElementById('stat-read-time');
        const adminStat = document.getElementById('admin-word-stat');
        const editStat = document.getElementById('edit-word-stat');

        if (wc1) wc1.textContent = `${words} từ`;
        if (rt1) rt1.textContent = `~ ${mins} phút đọc`;
        if (wc2) wc2.textContent = `${words} từ`;
        if (rt2) rt2.textContent = `${mins} phút`;
        if (adminStat) adminStat.textContent = `${words} từ • ~${Math.max(1, mins)} phút đọc`;
        if (editStat) editStat.textContent = `${words} từ • ${Math.max(1, mins)} phút đọc`;
    }

    function parseInitialHtmlToSections(rawHtml) {
        const html = (rawHtml || '').trim();
        if (!html) {
            return [{ heading: '', bodyHtml: '', images: [] }];
        }

        const temp = document.createElement('div');
        temp.innerHTML = html;

        // Nếu chỉ là văn bản thuần chưa có thẻ block
        if (temp.children.length === 0) {
            return [{ heading: '', bodyHtml: html, images: [] }];
        }

        const sections = [];
        let current = { heading: '', bodyHtml: '', images: [] };
        const pushCurrentIfNotEmpty = () => {
            if (current.heading || current.bodyHtml.trim() || current.images.length > 0) {
                sections.push(current);
                current = { heading: '', bodyHtml: '', images: [] };
            }
        };

        Array.from(temp.childNodes).forEach(node => {
            if (node.nodeType === Node.ELEMENT_NODE) {
                const tag = node.tagName.toUpperCase();
                if (tag === 'H2' || tag === 'H1') {
                    pushCurrentIfNotEmpty();
                    current.heading = (node.textContent || '').trim();
                } else if (tag === 'FIGURE') {
                    const imgEl = node.querySelector('img');
                    const capEl = node.querySelector('figcaption');
                    if (imgEl && imgEl.getAttribute('src')) {
                        current.images.push({
                            url: imgEl.getAttribute('src'),
                            caption: (capEl?.textContent || '').trim(),
                        });
                    }
                } else if (tag === 'IMG' && node.getAttribute('src')) {
                    current.images.push({
                        url: node.getAttribute('src'),
                        caption: node.getAttribute('alt') || '',
                    });
                } else {
                    current.bodyHtml += node.outerHTML;
                }
            } else if (node.nodeType === Node.TEXT_NODE) {
                const txt = (node.textContent || '').trim();
                if (txt) {
                    current.bodyHtml += `<p>${escapeHtml(txt)}</p>`;
                }
            }
        });

        pushCurrentIfNotEmpty();
        return sections.length > 0 ? sections : [{ heading: '', bodyHtml: '', images: [] }];
    }

    // Khởi tạo từ dữ liệu ban đầu
    const initialSections = parseInitialHtmlToSections(hiddenTextarea?.value || '');
    initialSections.forEach(sec => {
        container.appendChild(createSectionElement(sec));
    });
    refreshSectionNumbers();
    syncAllToTextarea();

    root.closest('form')?.addEventListener('submit', syncAllToTextarea);

    window.SectionBuilder = {
        addSectionAtEnd() {
            const newSec = createSectionElement({ heading: '', bodyHtml: '', images: [] });
            container.appendChild(newSec);
            refreshSectionNumbers();
            syncAllToTextarea();
            newSec.querySelector('.sec-heading-input')?.focus();
        },
        sync: syncAllToTextarea,
    };
})();
</script>
