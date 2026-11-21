@extends('layouts.auth')

@section('title', 'Đăng nhập')

@section('content')
<div class="flex flex-col w-full items-center justify-center min-h-[calc(100vh-4rem)] px-4 py-8 relative">
    <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-primary-fixed blur-3xl opacity-40 pointer-events-none rounded-full"></div>

    <a href="{{ route('home') }}" class="flex flex-col items-center text-center mb-8 relative z-10">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-md">
                <span class="material-symbols-outlined text-headline-sm">terminal</span>
            </div>
            <span class="font-headline-md text-headline-md font-bold tracking-tight text-on-surface">MyBlog</span>
        </div>
    </a>

    <div class="w-full max-w-[460px] bg-surface-container-lowest rounded-xl shadow-xl p-8 relative z-10">
        <div class="text-center mb-6">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-1">Đăng nhập</h1>
            <p class="font-body-sm text-body-sm text-secondary">Chào mừng bạn quay trở lại với MyBlog</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 flex items-start gap-3 p-3.5 bg-error-container text-on-error-container rounded-lg shadow-sm">
                <span class="material-symbols-outlined text-[20px] text-error flex-shrink-0 mt-0.5" style='font-variation-settings: "FILL" 1;'>error</span>
                <div class="flex flex-col">
                    <span class="font-label-sm text-label-sm font-semibold text-error">Xác thực thất bại</span>
                    <span class="font-body-sm text-body-sm text-on-error-container mt-0.5 leading-snug">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label class="block font-label-md text-label-md text-on-surface font-medium mb-1.5" for="email-input">Email</label>
                <div class="relative flex items-center">
                    <input id="email-input" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full text-on-surface font-body-md text-body-md pl-10 pr-3 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border-0 {{ $errors->has('email') ? 'bg-error-container/30' : 'bg-surface-container-lowest' }}"
                           style="box-shadow: 0 0 0 {{ $errors->has('email') ? '1.5px #EF4444' : '1px #CBD5E1' }};" placeholder="email@example.com">
                    <span class="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">mail</span>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block font-label-md text-label-md text-on-surface font-medium" for="password-input">Mật khẩu</label>
                </div>
                <div class="relative flex items-center">
                    <input id="password-input" name="password" type="password" required autocomplete="current-password"
                           class="w-full bg-surface-container-lowest text-on-surface font-body-md text-body-md pl-10 pr-10 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary shadow-sm border-0"
                           style="box-shadow: 0 0 0 1px #CBD5E1;" placeholder="••••••••">
                    <span class="material-symbols-outlined absolute left-3 text-secondary text-[20px] pointer-events-none">lock</span>
                    <button class="absolute right-3 text-secondary hover:text-on-surface flex items-center justify-center p-0.5 rounded transition-colors" type="button"
                            onclick="const p = document.getElementById('password-input'); const i = this.querySelector('span'); if(p.type==='password'){p.type='text'; i.textContent='visibility_off';}else{p.type='password'; i.textContent='visibility';}">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded text-primary-container focus:ring-primary cursor-pointer">
                    <span class="font-body-sm text-body-sm text-on-surface">Ghi nhớ đăng nhập trên thiết bị này</span>
                </label>
            </div>

            <button class="w-full py-3 px-4 rounded-lg bg-primary-container hover:bg-[#1D4ED8] text-on-primary font-label-md text-label-md font-semibold transition-all duration-200 shadow-sm hover:shadow-md flex items-center justify-center gap-2 mt-2" type="submit">
                <span>Đăng nhập</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>

        <div class="mt-8 text-center pt-4 bg-surface-container-low/50 -mx-8 -mb-8 p-4 rounded-b-xl">
            <p class="font-body-sm text-body-sm text-secondary">
                Chưa có tài khoản?
                <a class="font-label-md text-label-md text-primary font-semibold hover:underline ml-1" href="{{ route('register') }}">Đăng ký ngay</a>
            </p>
        </div>
    </div>

    <footer class="mt-12 text-center text-secondary font-label-sm text-label-sm relative z-10">
        <span>© {{ date('Y') }} MyBlog Vietnam. Bảo lưu mọi quyền.</span>
    </footer>
</div>
@endsection
