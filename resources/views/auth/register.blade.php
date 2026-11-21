@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
@php
    $fieldClass = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-md text-body-md shadow-sm outline-none border-0 focus:ring-2 focus:ring-primary transition-all pl-10';
    $err = fn ($f) => $errors->has($f) ? 'box-shadow: inset 0 0 0 1.5px #EF4444;' : 'box-shadow: inset 0 0 0 1px #CBD5E1;';
@endphp
<div class="flex flex-col w-full items-center justify-center p-space-md sm:p-margin">
    <div class="relative w-full max-w-[540px]">
        <div class="absolute -top-16 -left-16 w-64 h-64 bg-primary-fixed-dim/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute -bottom-16 -right-16 w-64 h-64 bg-surface-container-highest/60 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full bg-surface-container-lowest rounded-xl shadow-xl p-space-lg sm:p-space-xl flex flex-col">
            <a href="{{ route('home') }}" class="flex flex-col items-center text-center">
                <div class="w-12 h-12 rounded-xl bg-primary-container flex items-center justify-center text-on-primary shadow-sm mb-space-md">
                    <span class="material-symbols-outlined text-[26px]">terminal</span>
                </div>
                <span class="font-headline-sm text-headline-sm text-primary font-bold tracking-tight mb-space-xs">MyBlog</span>
            </a>
            <div class="flex flex-col items-center text-center">
                <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight font-bold">Tạo tài khoản mới</h1>
            </div>

            @if ($errors->any())
                <div class="mt-space-lg flex items-start gap-3 p-3.5 bg-error-container text-on-error-container rounded-lg">
                    <span class="material-symbols-outlined text-[20px] text-error mt-0.5" style='font-variation-settings: "FILL" 1;'>error</span>
                    <ul class="font-body-sm text-body-sm list-disc pl-4">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form class="flex flex-col gap-space-md mt-space-lg" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant">person</span>Họ và tên
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Ví dụ: Nguyễn Văn A" class="{{ $fieldClass }}" style="{{ $err('name') }}">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-[18px] text-outline pointer-events-none">badge</span>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant">alternate_email</span>Email
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="email@example.com" class="{{ $fieldClass }}" style="{{ $err('email') }}">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-[18px] text-outline pointer-events-none">mail</span>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="passwordInput" class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
                        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-on-surface-variant">lock</span>Mật khẩu</span>
                        <span id="strengthLabel" class="font-label-sm text-label-sm text-outline font-semibold"></span>
                    </label>
                    <div class="relative">
                        <input id="passwordInput" name="password" type="password" required autocomplete="new-password" placeholder="Tối thiểu 8 ký tự, gồm chữ và số" class="{{ $fieldClass }} pr-10" style="{{ $err('password') }}">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-[18px] text-outline pointer-events-none">key</span>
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
                        <span class="material-symbols-outlined absolute left-3 top-3 text-[18px] text-outline pointer-events-none">lock_reset</span>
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
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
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
