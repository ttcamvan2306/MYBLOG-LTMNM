@extends('layouts.auth')

@section('title', 'Đăng nhập')

@section('content')
<div class="flex flex-col w-full items-center justify-center min-h-[calc(100vh-4rem)] px-4 py-8 relative">
    <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-primary-fixed blur-3xl opacity-40 pointer-events-none rounded-full"></div>

    <a href="{{ route('home') }}" class="flex flex-col items-center text-center mb-8 relative z-10">
        <div class="flex items-center gap-2.5 mb-2">
            <img src="{{ asset('images/logo.png') }}" alt="MyBlog" class="w-11 h-11 object-contain">
            <span class="font-headline-md text-headline-md font-bold tracking-tight text-on-surface">My<span class="text-primary">Blog</span></span>
        </div>
    </a>

    <div class="w-full max-w-[460px] bg-surface-container-lowest rounded-xl shadow-xl p-8 relative z-10">
        <div class="text-center mb-6">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-1">ĐĂNG NHẬP</h1>
            <p class="font-body-sm text-body-sm text-secondary">MyBlog xin gửi lời chào thân thương đến bạn nhé!</p>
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

        {{-- Nút Đăng nhập bằng Google --}}
        <a href="{{ route('auth.google') }}"
           class="w-full py-2.5 px-4 rounded-lg bg-white hover:bg-slate-50 text-slate-800 font-label-md text-label-md font-semibold border border-slate-300 shadow-sm hover:shadow transition-all flex items-center justify-center gap-3 mb-5">
            <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            <span>Tiếp tục với Google</span>
        </a>

        <div class="relative flex items-center justify-center mb-5">
            <div class="border-t border-slate-200 w-full"></div>
            <span class="bg-surface-container-lowest px-3 text-xs text-outline whitespace-nowrap">hoặc đăng nhập bằng email</span>
            <div class="border-t border-slate-200 w-full"></div>
        </div>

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
