<footer class="w-full bg-surface-container-lowest mt-auto border-t border-outline-variant/20">
    <div class="max-w-7xl mx-auto px-gutter py-space-xl">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-space-lg mb-space-xl">
            <div class="space-y-space-sm md:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-headline-sm text-headline-sm text-on-surface font-bold">
                    <img src="{{ asset('images/logo.png') }}" alt="MyBlog" class="w-8 h-8 object-contain">
                    <span>My<span class="text-primary">Blog</span></span>
                </a>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Nền tảng chia sẻ kiến thức công nghệ, kỹ năng lập trình và suy ngẫm học tập dành cho người Việt.</p>
            </div>
            <div class="space-y-space-sm">
                <h3 class="font-label-md text-label-md text-on-surface font-semibold uppercase tracking-wider">Chuyên mục</h3>
                <ul class="space-y-space-xs font-body-sm text-body-sm">
                    @foreach ($navCategories as $cat)
                        <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ $cat->url }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="space-y-space-sm">
                <h3 class="font-label-md text-label-md text-on-surface font-semibold uppercase tracking-wider">Điều hướng</h3>
                <ul class="space-y-space-xs font-body-sm text-body-sm">
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ route('home') }}">Trang chủ</a></li>
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ route('search') }}">Tất cả bài viết</a></li>
                    <li><a class="text-on-surface-variant hover:text-primary transition-colors" href="{{ route('posts.create') }}">Viết bài mới</a></li>
                </ul>
            </div>
            <div class="space-y-space-sm">
                <h3 class="font-label-md text-label-md text-on-surface font-semibold uppercase tracking-wider">Kết nối</h3>
                <div class="flex items-center gap-space-sm">
                    <a aria-label="Cộng đồng" class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" href="{{ route('search') }}"><span class="material-symbols-outlined text-[20px]">forum</span></a>
                    <a aria-label="Bài mới" class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" href="{{ route('home') }}"><span class="material-symbols-outlined text-[20px]">rss_feed</span></a>
                </div>
            </div>
        </div>
        <div class="pt-space-md border-t border-outline-variant/30 flex flex-col sm:flex-row items-center justify-between gap-space-sm text-center sm:text-left">
            <p class="font-body-sm text-body-sm text-on-surface-variant">© {{ date('Y') }} MyBlog. Tất cả các quyền được bảo lưu.</p>
            <span class="font-label-sm text-label-sm text-outline">Phiên bản 1.0.0</span>
        </div>
    </div>
</footer>
