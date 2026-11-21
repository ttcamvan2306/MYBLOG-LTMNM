<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased min-h-screen flex flex-col">
@include('layouts.partials.header')
<main class="w-full flex-1 pb-space-xl bg-surface">
@yield('content')
</main>
@include('layouts.partials.footer')
<x-flash />
@stack('scripts')
</body>
</html>
