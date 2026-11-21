<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface min-h-screen flex items-center justify-center">
<main class="w-full">
@yield('content')
</main>
@stack('scripts')
</body>
</html>
