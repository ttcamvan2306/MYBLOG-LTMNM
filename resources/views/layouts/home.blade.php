<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-[#f8fafc] font-sans text-slate-800 antialiased min-h-screen flex flex-col">
@include('layouts.partials.header')
<main class="w-full flex-1 pb-space-xl">
@yield('content')
</main>
@include('layouts.partials.footer')
<x-flash />
@stack('scripts')
</body>
</html>
