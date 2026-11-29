<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-slate-900/50 backdrop-blur-md font-body-md text-body-md text-on-surface min-h-screen flex flex-col">
@include('layouts.partials.header')
<main class="w-full flex-1 flex items-center justify-center py-6">
@yield('content')
</main>
@stack('scripts')
</body>
</html>
