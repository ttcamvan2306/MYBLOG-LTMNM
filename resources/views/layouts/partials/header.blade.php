<header class="sticky top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200">
    <div class="h-16 max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-8">
            <a class="flex items-center gap-2" href="{{ route('home') }}">
                <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center text-white shadow-sm shadow-blue-500/30">
                    <span class="material-symbols-outlined text-[22px]">code</span>
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-900">My<span class="text-blue-600">Blog</span></span>
            </a>
            <nav class="hidden md:flex items-center gap-1">
                <a class="px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('home') && ! request('category') ? 'font-semibold text-blue-600 bg-blue-50' : 'font-medium text-slate-600 hover:text-blue-600 hover:bg-slate-50' }}" href="{{ route('home') }}">Trang chủ</a>
                @foreach ($navCategories as $cat)
                    <a class="px-3 py-2 rounded-lg text-sm transition-colors {{ request('category') === $cat->slug ? 'font-semibold text-blue-600 bg-blue-50' : 'font-medium text-slate-600 hover:text-blue-600 hover:bg-slate-50' }}" href="{{ $cat->url }}">{{ $cat->name }}</a>
                @endforeach
            </nav>
        </div>
        @include('layouts.partials.user-menu')
    </div>
</header>
