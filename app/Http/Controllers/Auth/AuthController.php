<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if ($user && $user->isLocked() && password_verify($credentials['password'], $user->password)) {
            return back()->withInput($request->only('email'))
                ->with('auth_modal', 'login')
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.']);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->with('auth_modal', 'login')
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác. Vui lòng kiểm tra lại.']);
        }

        $request->session()->regenerate();

        return redirect()->intended($request->user()->isAdmin() ? route('admin.dashboard') : route('home'))
            ->with('success', 'Chào mừng bạn quay trở lại, '.$request->user()->name.'!');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'password.min' => 'Mật khẩu phải có tối thiểu 8 ký tự.',
            'password.letters' => 'Mật khẩu phải chứa chữ cái.',
            'password.numbers' => 'Mật khẩu phải chứa chữ số.',
            'terms.accepted' => 'Bạn cần đồng ý với điều khoản dịch vụ.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Tạo tài khoản thành công. Chào mừng bạn đến với MyBlog!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất.');
    }

    /**
     * Bắt đầu luồng Đăng nhập / Đăng ký bằng tài khoản Google thật (Google OAuth 2.0).
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = trim((string) config('services.google.client_id'));
        $clientSecret = trim((string) config('services.google.client_secret'));

        if ($clientId === '' || $clientSecret === '') {
            return back()
                ->with('auth_modal', 'login')
                ->withErrors(['email' => 'Chưa cấu hình GOOGLE_CLIENT_ID và GOOGLE_CLIENT_SECRET trong file .env.']);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $redirectUri = url('/auth/google/callback');
        $request->session()->put('google_oauth_redirect', $redirectUri);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'online',
            'prompt' => 'select_account',
            'state' => $state,
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /**
     * Xử lý callback từ Google OAuth 2.0 sau khi người dùng chọn tài khoản Google thật trên trình duyệt.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('google_oauth_state');
        $redirectUri = $request->session()->pull('google_oauth_redirect') ?: url('/auth/google/callback');

        if (! $expectedState || $request->query('state') !== $expectedState || ! $request->filled('code')) {
            return redirect()->route('login')->withErrors(['email' => 'Phiên xác thực Google đã hết hạn hoặc bị hủy.']);
        }

        $tokenRes = Http::withoutVerifying()->asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
            'code' => $request->query('code'),
        ]);

        if (! $tokenRes->successful() || empty($tokenRes->json('access_token'))) {
            return redirect()->route('login')->withErrors(['email' => 'Không thể lấy mã truy cập từ Google OAuth. Vui lòng kiểm tra lại Client ID / Client Secret.']);
        }

        $userRes = Http::withoutVerifying()->withToken($tokenRes->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $userRes->successful() || empty($userRes->json('email'))) {
            return redirect()->route('login')->withErrors(['email' => 'Không thể lấy thông tin tài khoản Google của bạn.']);
        }

        $googleUser = $userRes->json();
        $email = strtolower(trim((string) $googleUser['email']));
        $name = trim((string) ($googleUser['name'] ?? Str::before($email, '@')));

        return $this->signInOrCreateGoogleUser($request, $email, $name);
    }

    private function signInOrCreateGoogleUser(Request $request, string $email, string $name): RedirectResponse
    {
        $user = User::where('email', $email)->first();

        if ($user && $user->isLocked()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.']);
        }

        $isNew = false;
        if (! $user) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Str::random(24),
                'role' => User::ROLE_USER,
                'status' => User::STATUS_ACTIVE,
            ]);
            $isNew = true;
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $msg = $isNew
            ? 'Đã tạo tài khoản và đăng nhập bằng Google thành công. Chào mừng '.$user->name.'!'
            : 'Đã đăng nhập bằng Google. Chào mừng '.$user->name.'!';

        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('home'))
            ->with('success', $msg);
    }
}
