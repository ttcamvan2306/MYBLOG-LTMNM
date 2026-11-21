<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'latest');

        // 3 bài nổi bật (xem nhiều nhất) cho Hero Carousel
        $featuredPosts = Post::published()
            ->with(['category', 'author'])
            ->orderByDesc('views')
            ->take(3)
            ->get();

        // Danh sách bài viết (sắp xếp theo Mới nhất / Xem nhiều nhất)
        $postsQuery = Post::published()
            ->with('category');

        if ($sort === 'popular') {
            $postsQuery->orderByDesc('views');
        } else {
            $postsQuery->latest('published_at');
        }

        $posts = $postsQuery->paginate(7)->withQueryString();

        // Sidebar: 5 bài xem nhiều nhất
        $popularPosts = Post::published()
            ->orderByDesc('views')
            ->take(5)
            ->get();

        return view('home', compact('featuredPosts', 'posts', 'popularPosts', 'sort'));
    }
}
