@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('active', 'users')

@section('content')
<div class="flex flex-col w-full p-space-lg gap-space-lg">
    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline-md text-headline-md font-bold text-on-surface tracking-tight">Quản lý người dùng</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Quản lý tài khoản thành viên, phân quyền vai trò và trạng thái truy cập hệ thống MyBlog</p>
        </div>
        <div class="flex items-center gap-space-sm flex-wrap">
            <button type="button" onclick="document.getElementById('modal-create-user').classList.remove('hidden')"
                    class="flex items-center gap-space-xs px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:bg-primary transition-all">
                <span class="material-symbols-outlined text-[18px]">person_add</span>
                <span>Thêm người dùng mới</span>
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-3">
            <span class="material-symbols-outlined text-error text-[20px] mt-0.5">error</span>
            <ul class="list-disc pl-4 font-body-sm text-body-sm">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Tổng thành viên</span>
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface mt-1">{{ number_format($stats['total']) }}</span>
                <span class="font-label-sm text-label-sm text-tertiary flex items-center gap-1 mt-0.5">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span> +{{ $stats['this_week'] }} tuần này
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[24px]">group</span>
            </div>
        </div>
        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Đang hoạt động</span>
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface mt-1">{{ number_format($stats['active']) }}</span>
                <span class="font-label-sm text-label-sm text-outline">Chiếm {{ $stats['active_percent'] }}% tổng số</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-tertiary-fixed/40 flex items-center justify-center text-tertiary">
                <span class="material-symbols-outlined text-[24px]">verified_user</span>
            </div>
        </div>
        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Quản trị viên</span>
                <span class="font-headline-sm text-headline-sm font-bold text-on-surface mt-1">{{ number_format($stats['admins']) }}</span>
                <span class="font-label-sm text-label-sm text-primary-container font-medium">Toàn quyền hệ thống</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[24px]">admin_panel_settings</span>
            </div>
        </div>
        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Bị tạm khóa</span>
                <span class="font-headline-sm text-headline-sm font-bold text-error mt-1">{{ number_format($stats['locked']) }}</span>
                <span class="font-label-sm text-label-sm text-error/80 flex items-center gap-1 mt-0.5">
                    <span class="material-symbols-outlined text-[14px]">warning</span> Đã hạn chế đăng nhập
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-error-container/40 flex items-center justify-center text-error">
                <span class="material-symbols-outlined text-[24px]">lock_person</span>
            </div>
        </div>
    </div>

    {{-- Filter Toolbar --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm flex-1">
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                <input name="q" value="{{ $q }}" class="w-full pl-10 pr-space-md py-2 rounded-lg bg-surface-container-low border-0 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary" placeholder="Tìm tên, email tài khoản..." type="text">
            </div>
            <select name="role" onchange="this.form.submit()" class="bg-surface-container-low border-0 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                <option value="all" @selected($role === 'all')>Tất cả vai trò</option>
                <option value="admin" @selected($role === 'admin')>Quản trị viên (Admin)</option>
                <option value="user" @selected($role === 'user')>Thành viên (User)</option>
            </select>
            <select name="status" onchange="this.form.submit()" class="bg-surface-container-low border-0 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                <option value="all" @selected($status === 'all')>Tất cả trạng thái</option>
                <option value="active" @selected($status === 'active')>Đang hoạt động</option>
                <option value="locked" @selected($status === 'locked')>Đã bị khóa</option>
            </select>
        </div>
        <div class="flex items-center gap-space-sm">
            <span class="font-label-sm text-label-sm text-on-surface-variant">Tìm thấy <strong class="text-on-surface">{{ $users->total() }}</strong> tài khoản</span>
            @if ($q || $role !== 'all' || $status !== 'all')
                <a href="{{ route('admin.users.index') }}" class="text-primary hover:underline font-label-sm text-label-sm font-semibold flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[16px]">refresh</span>Làm mới
                </a>
            @endif
        </div>
    </form>

    {{-- Users Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/70">
                        <th class="py-3.5 px-space-md font-label-sm text-label-sm font-semibold text-outline uppercase tracking-wider">Người dùng</th>
                        <th class="py-3.5 px-space-md font-label-sm text-label-sm font-semibold text-outline uppercase tracking-wider">Email</th>
                        <th class="py-3.5 px-space-md font-label-sm text-label-sm font-semibold text-outline uppercase tracking-wider">Vai trò</th>
                        <th class="py-3.5 px-space-md font-label-sm text-label-sm font-semibold text-outline uppercase tracking-wider">Ngày tham gia</th>
                        <th class="py-3.5 px-space-md font-label-sm text-label-sm font-semibold text-outline uppercase tracking-wider">Trạng thái</th>
                        <th class="py-3.5 px-space-md font-label-sm text-label-sm font-semibold text-outline uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm text-on-surface divide-y divide-surface-container-low">
                    @forelse ($users as $u)
                        @php $isSelf = $u->id === auth()->id(); @endphp
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <x-avatar :user="$u" size="w-10 h-10" />
                                    <div class="flex flex-col min-w-0">
                                        <a href="{{ $u->profile_url }}" class="font-label-md text-label-md font-semibold text-on-surface hover:text-primary truncate">
                                            {{ $u->name }} @if ($isSelf)<span class="text-xs text-primary">(Bạn)</span>@endif
                                        </a>
                                        <span class="font-label-sm text-label-sm text-outline">{{ $u->posts_count }} bài viết</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-space-md font-code-inline text-code-inline text-on-surface-variant font-medium">{{ $u->email }}</td>
                            <td class="py-4 px-space-md whitespace-nowrap">
                                @if ($u->isAdmin())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">shield_person</span><span>Admin</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-secondary font-label-sm text-label-sm font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">person</span><span>Thành viên</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-space-md text-on-surface-variant font-label-md text-label-md whitespace-nowrap">{{ $u->created_at->format('d/m/Y') }}</td>
                            <td class="py-4 px-space-md whitespace-nowrap">
                                @if ($u->isLocked())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-error-container text-error font-label-sm text-label-sm font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">lock</span><span>Bị khóa</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-tertiary-fixed/60 text-tertiary font-label-sm text-label-sm font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span><span>Hoạt động</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-space-md text-right whitespace-nowrap">
                                @if ($isSelf)
                                    <span class="font-label-sm text-label-sm text-outline italic">Tài khoản hiện tại</span>
                                @else
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button"
                                                onclick="openRoleModal({{ Js::from(route('admin.users.role', $u)) }}, {{ Js::from($u->name) }}, {{ Js::from($u->role) }})"
                                                class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-primary transition-all" title="Đổi vai trò">
                                            <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                                        </button>
                                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="p-1.5 rounded-lg transition-all {{ $u->isLocked() ? 'text-tertiary hover:bg-tertiary-fixed/40' : 'text-on-surface-variant hover:bg-error-container hover:text-error' }}"
                                                    title="{{ $u->isLocked() ? 'Mở khóa tài khoản' : 'Khóa tài khoản' }}">
                                                <span class="material-symbols-outlined text-[20px]">{{ $u->isLocked() ? 'lock_open' : 'lock' }}</span>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Xóa tài khoản {{ $u->name }} và toàn bộ bài viết của họ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-error hover:bg-error-container transition-all" title="Xóa tài khoản">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-outline">Không tìm thấy người dùng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->total() > 0)
            <div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-sm">
                <span class="font-label-sm text-label-sm text-on-surface-variant">
                    Hiển thị <strong>{{ $users->firstItem() }} - {{ $users->lastItem() }}</strong> trong tổng số <strong>{{ $users->total() }}</strong> thành viên
                </span>
                <div>{{ $users->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Modal: Create User --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-inverse-surface/40 backdrop-blur-sm p-4 hidden" id="modal-create-user">
        <form method="POST" action="{{ route('admin.users.store') }}" class="bg-surface-container-lowest w-full max-w-lg rounded-xl shadow-xl p-space-lg flex flex-col gap-space-md">
            @csrf
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                    </div>
                    <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Thêm người dùng mới</span>
                </div>
                <button type="button" class="p-1 rounded-lg hover:bg-surface-container-low text-outline" onclick="document.getElementById('modal-create-user').classList.add('hidden')">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <div class="flex flex-col gap-space-sm font-body-sm text-body-sm">
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Họ và tên</label>
                    <input name="name" required class="px-space-md py-2 rounded-lg bg-surface-container-low border-0 text-on-surface focus:ring-2 focus:ring-primary" placeholder="Ví dụ: Hoàng Đình Trọng" type="text">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-sm text-label-sm font-semibold text-on-surface">Địa chỉ Email</label>
                    <input name="email" required class="px-space-md py-2 rounded-lg bg-surface-container-low border-0 text-on-surface focus:ring-2 focus:ring-primary" placeholder="email@myblog.test" type="email">
                </div>
                <div class="grid grid-cols-2 gap-space-sm">
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface">Vai trò</label>
                        <select name="role" class="px-space-md py-2 rounded-lg bg-surface-container-low border-0 text-on-surface focus:ring-2 focus:ring-primary cursor-pointer">
                            <option value="user">Thành viên (User)</option>
                            <option value="admin">Quản trị viên (Admin)</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-label-sm font-semibold text-on-surface">Mật khẩu (tối thiểu 8 ký tự)</label>
                        <input name="password" required minlength="8" class="px-space-md py-2 rounded-lg bg-surface-container-low border-0 text-on-surface focus:ring-2 focus:ring-primary" type="password">
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-space-sm mt-2">
                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container-high" onclick="document.getElementById('modal-create-user').classList.add('hidden')">Hủy bỏ</button>
                <button type="submit" class="px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:bg-primary">Xác nhận tạo</button>
            </div>
        </form>
    </div>

    {{-- Modal: Change Role --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-inverse-surface/40 backdrop-blur-sm p-4 hidden" id="modal-role-change">
        <form id="role-change-form" method="POST" action="" class="bg-surface-container-lowest w-full max-w-md rounded-xl shadow-xl p-space-lg flex flex-col gap-space-md">
            @csrf @method('PUT')
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                    </div>
                    <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Thay đổi vai trò</span>
                </div>
                <button type="button" class="p-1 rounded-lg hover:bg-surface-container-low text-outline" onclick="document.getElementById('modal-role-change').classList.add('hidden')">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                Cập nhật quyền hạn cho tài khoản: <strong class="text-on-surface font-semibold" id="modal-role-username"></strong>
            </p>
            <div class="flex flex-col gap-2">
                <label class="flex items-center gap-space-sm p-3 rounded-lg bg-surface-container-low cursor-pointer hover:bg-surface-container">
                    <input class="text-primary focus:ring-0" name="role" type="radio" value="admin">
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md font-semibold text-on-surface">Quản trị viên (Admin)</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Toàn quyền duyệt bài, quản lý người dùng và chuyên mục</span>
                    </div>
                </label>
                <label class="flex items-center gap-space-sm p-3 rounded-lg bg-surface-container-low cursor-pointer hover:bg-surface-container">
                    <input class="text-primary focus:ring-0" name="role" type="radio" value="user">
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md font-semibold text-on-surface">Thành viên (User)</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Đọc, viết bài cá nhân và bình luận</span>
                    </div>
                </label>
            </div>
            <div class="flex items-center justify-end gap-space-sm mt-2">
                <button type="button" class="px-space-md py-2 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md" onclick="document.getElementById('modal-role-change').classList.add('hidden')">Đóng</button>
                <button type="submit" class="px-space-md py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:bg-primary">Cập nhật vai trò</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRoleModal(actionUrl, name, currentRole) {
        const form = document.getElementById('role-change-form');
        form.action = actionUrl;
        document.getElementById('modal-role-username').textContent = name;
        form.querySelectorAll('input[name="role"]').forEach(r => r.checked = r.value === currentRole);
        document.getElementById('modal-role-change').classList.remove('hidden');
    }
</script>
@endpush
