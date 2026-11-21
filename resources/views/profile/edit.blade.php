@extends('layouts.member')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="max-w-[1000px] mx-auto px-margin py-space-xl flex flex-col gap-space-xl">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md">
        <div>
            <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">Hồ sơ cá nhân</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">Cập nhật thông tin hiển thị trên trang tác giả và bảo mật tài khoản của bạn.</p>
        </div>
        <a href="{{ $user->profile_url }}" class="inline-flex items-center gap-1.5 px-space-md py-space-xs rounded-lg bg-surface-container-lowest hover:bg-surface-container text-primary font-label-md text-label-md font-semibold shadow-sm self-start">
            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            <span>Xem trang công khai</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-3">
            <span class="material-symbols-outlined text-error text-[20px] mt-0.5">error</span>
            <ul class="list-disc pl-4 font-body-sm text-body-sm">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        {{-- Thông tin cơ bản --}}
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
            @csrf
            @method('PUT')
            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">badge</span>Thông tin tài khoản
            </h2>

            <div class="flex items-center gap-space-md">
                <x-avatar :user="$user" size="w-16 h-16" text="text-xl" id="profile-avatar-box" />
                <div class="flex flex-col gap-1">
                    <label for="avatar-input" class="font-label-md text-label-md font-semibold text-on-surface">Ảnh đại diện</label>
                    <input id="avatar-input" name="avatar" type="file" accept="image/*" class="text-xs text-on-surface-variant file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-surface-container-low file:text-primary file:font-semibold hover:file:bg-surface-container cursor-pointer">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-label-md text-label-md font-semibold text-on-surface">Họ và tên</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                       class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label-md text-label-md font-semibold text-on-surface">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                       class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="bio" class="font-label-md text-label-md font-semibold text-on-surface">Giới thiệu bản thân</label>
                <textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="Chia sẻ đôi chút về chuyên môn và sở thích của bạn..."
                          class="w-full p-space-md rounded-lg bg-surface-container-low border-0 text-on-surface font-body-sm text-body-sm focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary resize-none">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-space-lg py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-semibold shadow-sm transition-colors">
                    Lưu thay đổi
                </button>
            </div>
        </form>

        {{-- Đổi mật khẩu --}}
        <form method="POST" action="{{ route('profile.password') }}" class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
            @csrf
            @method('PUT')
            <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">lock</span>Đổi mật khẩu
            </h2>

            <div class="flex flex-col gap-1.5">
                <label for="current_password" class="font-label-md text-label-md font-semibold text-on-surface">Mật khẩu hiện tại</label>
                <input id="current_password" name="current_password" type="password" required
                       class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="new_password" class="font-label-md text-label-md font-semibold text-on-surface">Mật khẩu mới</label>
                <input id="new_password" name="password" type="password" required placeholder="Tối thiểu 8 ký tự, gồm chữ và số"
                       class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="new_password_confirmation" class="font-label-md text-label-md font-semibold text-on-surface">Xác nhận mật khẩu mới</label>
                <input id="new_password_confirmation" name="password_confirmation" type="password" required
                       class="w-full px-space-md py-2.5 rounded-lg bg-surface-container-low border-0 text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-space-lg py-2.5 rounded-lg bg-surface-container-high hover:bg-primary-container hover:text-on-primary text-on-surface font-label-md text-label-md font-semibold transition-colors">
                    Cập nhật mật khẩu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
