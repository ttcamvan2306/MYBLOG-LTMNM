@guest
@php
    $openModalMode = session('auth_modal');
    if (! $openModalMode && $errors->any()) {
        $openModalMode = old('name') !== null || old('password_confirmation') !== null ? 'register' : 'login';
    }
@endphp

{{-- Modal Đăng nhập & Đăng ký --}}
<div id="auth-modal-backdrop"
     class="fixed inset-0 z-[100] {{ $openModalMode ? 'flex' : 'hidden' }} items-center justify-center bg-slate-900/55 backdrop-blur-md p-4 overflow-y-auto transition-opacity duration-200"
     onclick="if (event.target === this) closeAuthModal()">

    <div class="relative w-full max-w-[480px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-150">
        {{-- Nút đóng góc phải --}}
        <button type="button" onclick="closeAuthModal()" aria-label="Đóng"
                class="absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 flex items-center justify-center transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        {{-- Logo & Chuyển tab --}}
        <div class="pt-7 pb-4 px-6 sm:px-8 flex flex-col items-center text-center">
            <div class="flex items-center gap-2 mb-3">
                <img src="{{ asset('images/logo.png') }}" alt="MyBlog" class="w-10 h-10 object-contain">
                <span class="text-xl font-extrabold tracking-tight text-slate-900">My<span class="text-blue-600">Blog</span></span>
            </div>

            <div class="grid grid-cols-2 p-1 rounded-xl bg-slate-100 w-full max-w-xs">
                <button type="button" id="auth-tab-login" onclick="switchAuthModal('login')"
                        class="py-1.5 px-4 rounded-lg text-sm font-semibold transition-all cursor-pointer {{ ($openModalMode ?? 'login') === 'login' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Đăng nhập
                </button>
                <button type="button" id="auth-tab-register" onclick="switchAuthModal('register')"
                        class="py-1.5 px-4 rounded-lg text-sm font-semibold transition-all cursor-pointer {{ ($openModalMode ?? 'login') === 'register' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Đăng ký
                </button>
            </div>
        </div>

        {{-- ================= PANEL 1: FORM ĐĂNG NHẬP ================= --}}
        <div id="auth-panel-login" class="px-6 sm:px-8 pb-7 {{ ($openModalMode ?? 'login') === 'register' ? 'hidden' : '' }}">
            <div class="text-center mb-4">
                <h2 class="text-lg font-bold text-slate-900">ĐĂNG NHẬP</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">MyBlog xin gửi lời chào thân thương đến bạn nhé!</p>
            </div>

            @if ($errors->any() && ($openModalMode ?? 'login') === 'login')
                <div class="mb-4 flex items-start gap-2.5 p-3 bg-red-50 text-red-700 border border-red-200 rounded-xl text-xs sm:text-sm">
                    <span class="material-symbols-outlined text-[18px] text-red-600 shrink-0 mt-0.5">error</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <a href="{{ route('auth.google') }}"
               class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-800 text-sm font-semibold border border-slate-300 shadow-sm hover:shadow transition-all flex items-center justify-center gap-3 mb-4">
                <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span>Tiếp tục với Google</span>
            </a>

            <div class="relative flex items-center justify-center mb-4">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-white px-3 text-xs text-slate-400 whitespace-nowrap">hoặc đăng nhập bằng email</span>
                <div class="border-t border-slate-200 w-full"></div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="modal-login-email">Email</label>
                    <input id="modal-login-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                           placeholder="email@example.com"
                           class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="modal-login-password">Mật khẩu</label>
                    <div class="relative flex items-center">
                        <input id="modal-login-password" name="password" type="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full h-11 pl-3.5 pr-10 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                        <button type="button"
                                onclick="const p = document.getElementById('modal-login-password'); const i = this.querySelector('span'); if(p.type==='password'){p.type='text'; i.textContent='visibility_off';}else{p.type='password'; i.textContent='visibility';}"
                                class="absolute right-3 text-slate-400 hover:text-slate-700 flex items-center justify-center cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-600 cursor-pointer">
                        <span class="text-xs sm:text-sm text-slate-600">Ghi nhớ đăng nhập trên thiết bị này</span>
                    </label>
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm hover:shadow transition-all cursor-pointer">
                    Đăng nhập
                </button>
            </form>

            <div class="mt-5 pt-3.5 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-600">
                Chưa có tài khoản?
                <button type="button" onclick="switchAuthModal('register')" class="text-blue-600 font-semibold hover:underline ml-1 cursor-pointer">Đăng ký ngay</button>
            </div>
        </div>

        {{-- ================= PANEL 2: FORM ĐĂNG KÝ ================= --}}
        <div id="auth-panel-register" class="px-6 sm:px-8 pb-7 {{ ($openModalMode ?? 'login') === 'register' ? '' : 'hidden' }}">
            <div class="text-center mb-4">
                <h2 class="text-lg font-bold text-slate-900">TẠO TÀI KHOẢN MỚI</h2>
            </div>

            @if ($errors->any() && ($openModalMode ?? 'login') === 'register')
                <div class="mb-4 flex items-start gap-2.5 p-3 bg-red-50 text-red-700 border border-red-200 rounded-xl text-xs">
                    <span class="material-symbols-outlined text-[18px] text-red-600 shrink-0 mt-0.5">error</span>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <a href="{{ route('auth.google') }}"
               class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-800 text-sm font-semibold border border-slate-300 shadow-sm hover:shadow transition-all flex items-center justify-center gap-3 mb-4">
                <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span>Đăng ký bằng Google</span>
            </a>

            <div class="relative flex items-center justify-center mb-4">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-white px-3 text-xs text-slate-400 whitespace-nowrap">hoặc điền thông tin bên dưới</span>
                <div class="border-t border-slate-200 w-full"></div>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf
                <div>
                    <label for="modal-reg-name" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5 mb-1">
                        <span class="material-symbols-outlined text-[17px] text-slate-500">person</span>Họ và tên
                    </label>
                    <input id="modal-reg-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                           placeholder="Ví dụ: Nguyễn Văn A"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>

                <div>
                    <label for="modal-reg-email" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5 mb-1">
                        <span class="material-symbols-outlined text-[17px] text-slate-500">alternate_email</span>Email
                    </label>
                    <input id="modal-reg-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                           placeholder="email@example.com"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>

                <div>
                    <label for="modal-reg-password" class="text-sm font-semibold text-slate-700 flex items-center justify-between mb-1">
                        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[17px] text-slate-500">lock</span>Mật khẩu</span>
                        <span id="modal-strength-label" class="text-xs text-slate-500 font-semibold"></span>
                    </label>
                    <div class="relative flex items-center">
                        <input id="modal-reg-password" name="password" type="password" required autocomplete="new-password"
                               placeholder="Tối thiểu 8 ký tự, gồm chữ và số"
                               class="w-full h-10 pl-3.5 pr-10 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                        <button type="button"
                                onclick="const p = document.getElementById('modal-reg-password'); const isPass = p.type === 'password'; p.type = isPass ? 'text' : 'password'; this.querySelector('span').textContent = isPass ? 'visibility_off' : 'visibility';"
                                class="absolute right-3 text-slate-400 hover:text-slate-700 flex items-center justify-center cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                        </button>
                    </div>
                    <div class="grid grid-cols-4 gap-1.5 w-full mt-1.5" id="modal-strength-bars">
                        <div class="h-1 rounded-full bg-slate-200 transition-all"></div>
                        <div class="h-1 rounded-full bg-slate-200 transition-all"></div>
                        <div class="h-1 rounded-full bg-slate-200 transition-all"></div>
                        <div class="h-1 rounded-full bg-slate-200 transition-all"></div>
                    </div>
                </div>

                <div>
                    <label for="modal-reg-password-confirm" class="text-sm font-semibold text-slate-700 flex items-center gap-1.5 mb-1">
                        <span class="material-symbols-outlined text-[17px] text-slate-500">verified_user</span>Xác nhận mật khẩu
                    </label>
                    <input id="modal-reg-password-confirm" name="password_confirmation" type="password" required autocomplete="new-password"
                           placeholder="Nhập lại mật khẩu vừa đặt"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                </div>

                <div class="flex items-start gap-2 pt-0.5">
                    <input id="modal-agree-terms" name="terms" value="1" type="checkbox" required @checked(old('terms'))
                           class="w-4 h-4 mt-0.5 rounded text-blue-600 focus:ring-blue-600 cursor-pointer">
                    <label for="modal-agree-terms" class="text-xs text-slate-600 leading-snug cursor-pointer">
                        Tôi đồng ý với <span class="text-blue-600 font-semibold">Điều khoản dịch vụ</span> và <span class="text-blue-600 font-semibold">Chính sách bảo mật</span> của MyBlog.
                    </label>
                </div>

                <button type="submit" class="w-full h-11 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm hover:shadow transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                    <span>Đăng ký</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <div class="mt-4 pt-3 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-600">
                Đã có tài khoản?
                <button type="button" onclick="switchAuthModal('login')" class="text-blue-600 font-semibold hover:underline ml-1 cursor-pointer">Đăng nhập ngay</button>
            </div>
        </div>
    </div>
</div>

<script>
    window.openAuthModal = function (mode = 'login') {
        const backdrop = document.getElementById('auth-modal-backdrop');
        if (!backdrop) return;
        switchAuthModal(mode);
        backdrop.classList.remove('hidden');
        backdrop.classList.add('flex');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            const firstInput = mode === 'register'
                ? document.getElementById('modal-reg-name')
                : document.getElementById('modal-login-email');
            firstInput?.focus();
        }, 50);
    };

    window.closeAuthModal = function () {
        const backdrop = document.getElementById('auth-modal-backdrop');
        if (!backdrop) return;
        backdrop.classList.add('hidden');
        backdrop.classList.remove('flex');
        document.body.style.overflow = '';
    };

    window.switchAuthModal = function (mode) {
        const isReg = mode === 'register';
        document.getElementById('auth-panel-login')?.classList.toggle('hidden', isReg);
        document.getElementById('auth-panel-register')?.classList.toggle('hidden', !isReg);

        const tabLogin = document.getElementById('auth-tab-login');
        const tabReg = document.getElementById('auth-tab-register');
        if (tabLogin && tabReg) {
            tabLogin.className = 'py-1.5 px-4 rounded-lg text-sm font-semibold transition-all cursor-pointer '
                + (!isReg ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900');
            tabReg.className = 'py-1.5 px-4 rounded-lg text-sm font-semibold transition-all cursor-pointer '
                + (isReg ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900');
        }
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') window.closeAuthModal?.();
    });

    document.addEventListener('DOMContentLoaded', () => {
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;
            try {
                const url = new URL(link.href, window.location.origin);
                if (url.origin === window.location.origin) {
                    if (url.pathname === '/dang-nhap') {
                        e.preventDefault();
                        window.openAuthModal('login');
                    } else if (url.pathname === '/dang-ky') {
                        e.preventDefault();
                        window.openAuthModal('register');
                    }
                }
            } catch (_) {}
        });

        // Thanh đo độ mạnh mật khẩu trong modal đăng ký
        const pwInput = document.getElementById('modal-reg-password');
        const pwBars = document.querySelectorAll('#modal-strength-bars > div');
        const pwLabel = document.getElementById('modal-strength-label');
        const labels = ['', 'Yếu', 'Trung bình', 'Khá mạnh', 'Mạnh'];
        pwInput?.addEventListener('input', () => {
            const v = pwInput.value;
            const score = [v.length >= 8, /[a-zA-Z]/.test(v), /\d/.test(v), /[^a-zA-Z0-9]/.test(v)].filter(Boolean).length;
            pwBars.forEach((b, i) => {
                b.className = 'h-1 rounded-full transition-all ' + (i < score ? 'bg-emerald-500' : 'bg-slate-200');
            });
            if (pwLabel) pwLabel.textContent = v ? labels[score] : '';
        });
    });
</script>
@endguest
