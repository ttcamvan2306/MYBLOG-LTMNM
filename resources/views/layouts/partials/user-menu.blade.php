{{-- Menu người dùng (đã đăng nhập) hoặc nút Đăng nhập / Đăng ký (khách) --}}
@auth
    <div class="relative group">
        <button class="flex items-center gap-space-xs py-space-xs px-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors" type="button">
            <span class="font-label-md text-label-md text-on-surface font-medium hidden sm:inline-block">{{ auth()->user()->name }}</span>
            <x-avatar :user="auth()->user()" />
            <span class="material-symbols-outlined text-on-surface-variant text-[18px]">expand_more</span>
        </button>
        <div class="absolute right-0 top-full w-56 pt-1 z-50 hidden group-hover:block group-focus-within:block">
            <div class="bg-surface-container-lowest rounded-xl shadow-lg ring-1 ring-outline-variant/40 p-space-xs flex flex-col gap-0.5">
                <div class="px-space-md py-space-xs mb-space-xs border-b border-surface-container-high">
                    <p class="font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()->name }}</p>
                    <p class="font-label-sm text-label-sm text-outline truncate">{{ auth()->user()->email }}</p>
                </div>
                <a href="{{ route('posts.create') }}" class="flex items-center gap-space-sm px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-body-sm text-body-sm transition-colors"><span class="material-symbols-outlined text-[18px]">edit_square</span>Viết bài mới</a>
                <a href="{{ route('my.posts') }}" class="flex items-center gap-space-sm px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-body-sm text-body-sm transition-colors"><span class="material-symbols-outlined text-[18px]">library_books</span>Bài viết của tôi</a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-space-sm px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-body-sm text-body-sm transition-colors"><span class="material-symbols-outlined text-[18px]">account_circle</span>Hồ sơ cá nhân</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-space-sm px-space-md py-space-xs rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-body-sm text-body-sm transition-colors"><span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>Trang quản trị</a>
                @endif
                <div class="my-space-xs border-t border-surface-container-high"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-space-sm px-space-md py-space-xs rounded-lg text-error hover:bg-error-container hover:text-on-error-container font-body-sm text-body-sm transition-colors"><span class="material-symbols-outlined text-[18px]">logout</span>Đăng xuất</button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="flex items-center gap-space-sm">
        <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg border border-primary-container text-sm font-medium text-primary-container hover:bg-primary-fixed/40 transition-colors">Đăng nhập</a>
        <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-primary-container text-sm font-medium text-on-primary hover:bg-primary shadow-sm transition-colors">Đăng ký</a>
    </div>
@endauth
