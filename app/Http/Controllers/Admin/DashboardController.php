<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPosts = Post::count();
        $postsThisMonth = Post::where('created_at', '>=', now()->startOfMonth())->count();
        $pendingPostsCount = Post::where('status', Post::PENDING)->count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $usersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();
        $totalComments = Comment::count();
        $hiddenCommentsCount = Comment::where('status', Comment::HIDDEN)->count();
        $reportedCommentsCount = Comment::pendingReport()->count();
        $totalViews = (int) Post::sum('views');

        // Phân bố bài viết theo chuyên mục
        $categoryStats = Category::withCount('posts')
            ->orderByDesc('posts_count')
            ->get()
            ->map(function (Category $cat) use ($totalPosts) {
                $cat->percent = $totalPosts > 0 ? (int) round(($cat->posts_count / $totalPosts) * 100) : 0;

                return $cat;
            });

        // Thống kê bài viết tạo mới trong 7 ngày gần nhất (hiển thị biểu đồ SVG thật)
        $chartDays = collect(range(6, 0))->map(function (int $daysAgo) {
            $date = now()->subDays($daysAgo);
            $count = Post::whereDate('created_at', $date->toDateString())->count();
            $views = (int) Post::whereDate('created_at', $date->toDateString())->sum('views');

            return [
                'label' => $date->format('d/m'),
                'count' => $count,
                'views' => $views,
            ];
        });

        $recentPosts = Post::with(['category', 'author'])
            ->latest('created_at')
            ->take(5)
            ->get();

        $recentComments = Comment::with(['user', 'post'])
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'postsThisMonth',
            'pendingPostsCount',
            'totalCategories',
            'totalUsers',
            'usersThisMonth',
            'totalComments',
            'hiddenCommentsCount',
            'reportedCommentsCount',
            'totalViews',
            'categoryStats',
            'chartDays',
            'recentPosts',
            'recentComments'
        ));
    }
}
