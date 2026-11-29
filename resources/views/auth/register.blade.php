@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
@php
    $fieldClass = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-md text-body-md shadow-sm outline-none border-0 focus:ring-2 focus:ring-primary transition-all';
    $err = fn ($f) => $errors->has($f) ? 'box-shadow: inset 0 0 0 1.5px #EF4444;' : 'box-shadow: inset 0 0 0 1px #CBD5E1;';
@endphp
<div class="flex flex-col w-full items-center justify-center p-space-md sm:p-margin">
    <div class="relative w-full max-w-[540px]">
        <div class="absolute -top-16 -left-16 w-64 h-64 bg-primary-fixed-dim/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute -bottom-16 -right-16 w-64 h-64 bg-surface-container-highest/60 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full bg-surface-container-lowest rounded-xl shadow-xl p-space-lg sm:p-space-xl flex flex-col">
            <a href="{{ route('home') }}" class="flex flex-col items-center text-center">
                <img src="{{ asset('images/logo.png') }}" alt="MyBlog" class="w-12 h-12 object-contain mb-space-sm">
                <span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight mb-space-xs">My<span class="text-primary">Blog</span></span>
            </a>
            <div class="flex flex-col items-center text-center">
                <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight font-bold">TẠO TÀI KHOẢN MỚI</h1>
            </div>

            @if ($errors->any())
                <div class="mt-space-lg flex items-start gap-3 p-3.5 bg-error-container text-on-error-container rounded-lg">
                    <span class="material-symbols-outlined text-[20px] text-error mt-0.5" style='font-variation-settings: "FILL" 1;'>error</span>
                    <ul class="font-body-sm text-body-sm list-disc pl-4">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            {{-- Nút Đăng ký bằng Google --}}
            <a href="{{ route('auth.google') }}"
               class="mt-space-md w-full py-2.5 px-4 rounded-lg bg-white hover:bg-slate-50 text-slate-800 font-label-md text-label-md font-semibold border border-slate-300 shadow-sm hover:shadow transition-all flex items-center justify-center gap-3">
                <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span>Đăng ký bằng Google</span>
            </a>

            <div class="relative flex items-center justify-center mt-space-md">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-surface-container-lowest px-3 text-xs text-outline whitespace-nowrap">hoặc điền thông tin bên dưới</span>
                <div class="border-t border-slate-200 w-full"></div>
            </div>

            <form class="flex flex-col gap-space-md mt-space-md" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant">person</span>Họ và tên
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Ví dụ: Nguyễn Văn A" class="{{ $fieldClass }}" style="{{ $err('name') }}">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant">alternate_email</span>Email
                    </label>
                    
                    <div class="relative">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="email@example.com" class="{{ $fieldClass }}" style="{{ $err('email') }}">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="passwordInput" class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
                        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-on-surface-variant">lock</span>Mật khẩu</span>
                        <span id="strengthLabel" class="font-label-sm text-label-sm text-outline font-semibold"></span>
                    </label>
                    <div class="relative">
                        <input id="passwordInput" name="password" type="password" required autocomplete="new-password" placeholder="Tối thiểu 8 ký tự, gồm chữ và số" class="{{ $fieldClass }} pr-10" style="{{ $err('password') }}">
                        <button class="absolute right-3 top-3 text-outline hover:text-on-surface transition-colors focus:outline-none" type="button"
                                onclick="const p = document.getElementById('passwordInput'); const isPass = p.type === 'password'; p.type = isPass ? 'text' : 'password'; this.querySelector('span').textContent = isPass ? 'visibility_off' : 'visibility';">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                        </button>
                    </div>
                    <div class="flex flex-col gap-1 mt-1">
                        <div class="grid grid-cols-4 gap-1.5 w-full" id="strengthBars">
                            <div class="h-1.5 rounded-full bg-surface-container-high transition-all"></div>
                            <div class="h-1.5 rounded-full bg-surface-container-high transition-all"></div>
                            <div class="h-1.5 rounded-full bg-surface-container-high transition-all"></div>
                            <div class="h-1.5 rounded-full bg-surface-container-high transition-all"></div>
                        </div>
                        <div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm pt-0.5">
                            <span>Mức độ bảo mật</span>
                            <span id="strengthCount" class="font-medium">0/4</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant">verified_user</span>Xác nhận mật khẩu
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Nhập lại mật khẩu vừa đặt" class="{{ $fieldClass }}" style="{{ $err('password') }}">
                    </div>
                </div>

                <div class="flex items-start gap-2.5 mt-0.5">
                    <input id="agreeTerms" name="terms" value="1" type="checkbox" required @checked(old('terms')) class="w-4 h-4 mt-0.5 rounded text-primary-container focus:ring-primary cursor-pointer">
                    <label class="font-body-sm text-body-sm text-on-surface-variant leading-tight cursor-pointer" for="agreeTerms">
                        Tôi đồng ý với <span class="text-primary font-semibold">Điều khoản dịch vụ</span> và <span class="text-primary font-semibold">Chính sách bảo mật</span> của MyBlog.
                    </label>
                </div>

                <button class="w-full h-11 mt-1 bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-semibold rounded-lg shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2 group active:scale-[0.99]" type="submit">
                    <span>Đăng ký</span>
                </button>
            </form>

            <div class="mt-space-md pt-space-md border-t border-dashed border-outline-variant/60 text-center">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Đã có tài khoản?
                    <a class="text-primary font-semibold hover:underline inline-flex items-center gap-0.5 ml-1" href="{{ route('login') }}">Đăng nhập ngay<span class="material-symbols-outlined text-[16px]">chevron_right</span></a>
                </p>
            </div>
        </div>

        <footer class="mt-space-md text-center font-label-sm text-label-sm text-on-surface-variant">
            © {{ date('Y') }} MyBlog Tech Editorial. Bản quyền được bảo lưu.
        </footer>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('passwordInput');
        const bars = document.querySelectorAll('#strengthBars > div');
        const label = document.getElementById('strengthLabel');
        const count = document.getElementById('strengthCount');
        const labels = ['', 'Yếu', 'Trung bình', 'Khá mạnh', 'Mạnh'];
        input.addEventListener('input', () => {
            const v = input.value;
            const score = [v.length >= 8, /[a-zA-Z]/.test(v), /\d/.test(v), /[^a-zA-Z0-9]/.test(v)].filter(Boolean).length;
            bars.forEach((b, i) => {
                b.className = 'h-1.5 rounded-full transition-all ' + (i < score ? 'bg-tertiary-container' : 'bg-surface-container-high');
            });
            label.textContent = v ? labels[score] : '';
            count.textContent = score + '/4 tiêu chuẩn';
        });
    })();
</script>
@endpush
