<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => [
                'nullable',
                'file',
                'max:5120',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Post::isAcceptableImage($value)) {
                        $fail('Ảnh đại diện phải là tệp hình ảnh hợp lệ.');
                    }
                },
            ],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.unique' => 'Email này đã được sử dụng.',
            'avatar.max' => 'Ảnh đại diện tối đa 5MB.',
        ]);

        if ($request->hasFile('avatar')) {
            Post::deleteStoredCover($user->avatar);
            $data['avatar'] = Post::storePublicFile($request->file('avatar'), 'avatars', $data['name'].'-'.$user->id);
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return back()->with('success', 'Đã cập nhật hồ sơ cá nhân.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Đã đổi mật khẩu.');
    }
}
