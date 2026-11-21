<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role', 'all');
        $status = $request->query('status', 'all');
        $perPage = in_array((int) $request->query('per_page', 10), [5, 10, 25, 50], true) ? (int) $request->query('per_page', 10) : 10;

        $users = User::withCount('posts')
            ->when($q, function ($b) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $b->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when(in_array($role, [User::ROLE_ADMIN, User::ROLE_USER], true), fn ($b) => $b->where('role', $role))
            ->when(in_array($status, [User::STATUS_ACTIVE, User::STATUS_LOCKED], true), fn ($b) => $b->where('status', $status))
            ->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $total = User::count();
        $active = User::where('status', User::STATUS_ACTIVE)->count();
        $stats = [
            'total' => $total,
            'this_week' => User::where('created_at', '>=', now()->subWeek())->count(),
            'active' => $active,
            'active_percent' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'locked' => User::where('status', User::STATUS_LOCKED)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'q', 'role', 'status', 'perPage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:user,admin'],
            'password' => ['required', Password::min(8)],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.unique' => 'Email này đã tồn tại.',
            'password.min' => 'Mật khẩu tối thiểu 8 ký tự.',
        ]);

        User::create($data);

        return back()->with('success', 'Đã tạo tài khoản '.$data['name'].'.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
        }

        $next = $user->isLocked() ? User::STATUS_ACTIVE : User::STATUS_LOCKED;
        $user->update(['status' => $next]);

        return back()->with('success', $next === User::STATUS_LOCKED
            ? 'Đã khóa tài khoản '.$user->name.'.'
            : 'Đã mở khóa tài khoản '.$user->name.'.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== User::ROLE_ADMIN) {
            return back()->with('error', 'Bạn không thể tự hạ quyền quản trị của chính mình.');
        }

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Đã cập nhật vai trò cho '.$user->name.'.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', 'Đã xóa tài khoản '.$name.'.');
    }
}
