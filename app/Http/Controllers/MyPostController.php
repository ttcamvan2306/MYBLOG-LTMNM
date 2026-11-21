<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyPostController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));
        $sort = $request->query('sort', 'latest');

        $counts = [
            'all' => $user->posts()->count(),
            'published' => $user->posts()->where('status', Post::PUBLISHED)->count(),
            'pending' => $user->posts()->where('status', Post::PENDING)->count(),
            'draft' => $user->posts()->where('status', Post::DRAFT)->count(),
            'rejected' => $user->posts()->where('status', Post::REJECTED)->count(),
            'this_month' => $user->posts()->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $query = $user->posts()
            ->with('category')
            ->when(in_array($status, [Post::DRAFT, Post::PENDING, Post::PUBLISHED, Post::REJECTED], true), fn ($b) => $b->where('status', $status))
            ->when($q, fn ($b) => $b->search($q));

        match ($sort) {
            'views' => $query->orderByDesc('views'),
            'oldest' => $query->oldest(),
            default => $query->latest('updated_at'),
        };

        $posts = $query->paginate(8)->withQueryString();

        return view('account.my-posts', compact('posts', 'counts', 'status', 'q', 'sort'));
    }
}
