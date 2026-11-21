@extends('layouts.admin')

@section('title', 'Quản lý chuyên mục')

@section('active', 'categories')

@section('content')
<div class="flex flex-col w-full p-space-lg gap-space-lg max-w-[1360px] mx-auto">
    <div>
        <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight mt-0.5">Quản lý chuyên mục</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">Thêm mới, chỉnh sửa hoặc xóa các chuyên mục hiển thị trên thanh điều hướng và bài viết.</p>
    </div>

    @if ($errors->any())
        <div class="p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-3">
            <span class="material-symbols-outlined text-error text-[20px] mt-0.5">error</span>
            <ul class="list-disc pl-4 font-body-sm text-body-sm">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        {{-- Create Form (4 cols) --}}
        <form method="POST" action="{{ route('admin.categories.store') }}" class="lg:col-span-4 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
            @csrf
            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">add_circle</span>Thêm chuyên mục mới
            </h2>
            <div class="flex flex-col gap-1.5">
                <label for="cat-name" class="font-label-md text-label-md font-semibold text-on-surface">Tên chuyên mục <span class="text-error">*</span></label>
                <input id="cat-name" name="name" type="text" required maxlength="80" value="{{ old('name') }}" placeholder="Ví dụ: Trí tuệ nhân tạo"
                       class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 text-on-surface font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="cat-desc" class="font-label-md text-label-md font-semibold text-on-surface">Mô tả ngắn</label>
                <textarea id="cat-desc" name="description" rows="3" maxlength="300" placeholder="Giới thiệu ngắn gọn về chuyên mục..."
                          class="w-full p-space-md rounded-lg bg-surface-container-low border-0 text-on-surface font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary resize-none">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-semibold shadow-sm transition-colors">
                Tạo chuyên mục
            </button>
        </form>

        {{-- Categories List (8 cols) --}}
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                            <th class="py-3.5 px-space-md font-semibold">Tên chuyên mục</th>
                            <th class="py-3.5 px-space-md font-semibold">Slug</th>
                            <th class="py-3.5 px-space-md font-semibold text-center">Số bài viết</th>
                            <th class="py-3.5 px-space-md font-semibold text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low font-body-sm text-body-sm">
                        @forelse ($categories as $cat)
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="py-4 px-space-md">
                                    <div class="font-label-md text-label-md font-semibold text-on-surface">{{ $cat->name }}</div>
                                    @if ($cat->description)
                                        <p class="text-xs text-on-surface-variant line-clamp-1 mt-0.5">{{ $cat->description }}</p>
                                    @endif
                                </td>
                                <td class="py-4 px-space-md font-code-inline text-code-inline text-primary">/{{ $cat->slug }}</td>
                                <td class="py-4 px-space-md text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold">{{ $cat->posts_count }}</span>
                                </td>
                                <td class="py-4 px-space-md text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button"
                                                onclick="openEditCat({{ Js::from(route('admin.categories.update', $cat)) }}, {{ Js::from($cat->name) }}, {{ Js::from($cat->description ?? '') }})"
                                                class="p-1.5 rounded-lg text-primary hover:bg-surface-container-high" title="Chỉnh sửa">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Xóa chuyên mục {{ $cat->name }}? Các bài viết trong mục này vẫn được giữ nguyên.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-error hover:bg-error-container" title="Xóa">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-outline">Chưa có chuyên mục nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Edit Category Modal --}}
    <div id="edit-cat-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-inverse-surface/40 backdrop-blur-sm p-4 flex">
        <form id="edit-cat-form" method="POST" action="" class="bg-surface-container-lowest w-full max-w-md rounded-xl shadow-xl p-space-lg flex flex-col gap-space-md">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Chỉnh sửa chuyên mục</h3>
                <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="p-1 rounded-lg hover:bg-surface-container-low text-outline">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Tên chuyên mục</label>
                <input id="edit-cat-name" name="name" type="text" required maxlength="80" class="px-space-md py-2 rounded-lg bg-surface-container-low border-0 text-on-surface focus:ring-2 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="font-label-sm text-label-sm font-semibold text-on-surface">Mô tả</label>
                <textarea id="edit-cat-desc" name="description" rows="3" maxlength="300" class="p-space-md rounded-lg bg-surface-container-low border-0 text-on-surface focus:ring-2 focus:ring-primary resize-none"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md">Hủy</button>
                <button type="submit" class="px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md font-semibold">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditCat(url, name, desc) {
        document.getElementById('edit-cat-form').action = url;
        document.getElementById('edit-cat-name').value = name;
        document.getElementById('edit-cat-desc').value = desc;
        document.getElementById('edit-cat-modal').classList.remove('hidden');
    }
</script>
@endpush
