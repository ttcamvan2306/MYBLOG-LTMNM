<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function show(Request $request, User $user): View
    {
        abort_if($user->isLocked(), 404);

        $categorySlug = $request->query('category');

        $user->loadCount([
            'posts' => fn ($q) => $q->published(),
            'followers',
            'following',
        ]);

        $totalViews = (int) $user->posts()->published()->sum('views');

        $posts = $user->posts()
            ->published()
            ->with('category')
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::whereHas('posts', fn ($q) => $q->published()->where('user_id', $user->id))
            ->orderBy('id')
            ->get();

        $viewer = $request->user();
        $isFollowing = ($viewer && $viewer->id !== $user->id) ? $viewer->isFollowing($user) : false;

        return view('authors.show', [
            'author' => $user,
            'totalViews' => $totalViews,
            'posts' => $posts,
            'categories' => $categories,
            'categorySlug' => $categorySlug,
            'isFollowing' => $isFollowing,
        ]);
    }

    public function follow(Request $request, User $user): JsonResponse|RedirectResponse
    {
        abort_if($user->isLocked(), 404);
        $viewer = $request->user();

        if ($viewer->id === $user->id) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn không thể tự theo dõi chính mình.'], 422);
            }

            return back()->with('error', 'Bạn không thể tự theo dõi chính mình.');
        }

        $result = $viewer->following()->toggle($user->id);
        $following = count($result['attached']) > 0;
        $followersCount = $user->followers()->count();

        if ($request->expectsJson()) {
            return response()->json(['following' => $following, 'followers_count' => $followersCount]);
        }

        return back()->with('success', $following ? 'Đã theo dõi tác giả '.$user->name : 'Đã hủy theo dõi '.$user->name);
    }
}
