<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category');
        $authorId = $request->query('author');
        $sort = $request->query('sort', 'newest');

        $query = Post::where('status', Post::PENDING)
            ->with([
                'category',
                'author' => fn ($b) => $b->withCount(['posts' => fn ($p) => $p->published()]),
            ])
            ->when($q, fn ($b) => $b->search($q))
            ->when($categoryId, fn ($b) => $b->where('category_id', $categoryId))
            ->when($authorId, fn ($b) => $b->where('user_id', $authorId));

        if ($sort === 'oldest') {
            $query->oldest('updated_at');
        } else {
            $query->latest('updated_at');
        }

        $posts = $query->paginate(10)->withQueryString();

        $stats = [
            'pending' => Post::where('status', Post::PENDING)->count(),
            'approved_today' => Post::where('status', Post::PUBLISHED)->whereDate('published_at', today())->count(),
            'rejected_today' => Post::where('status', Post::REJECTED)->whereDate('updated_at', today())->count(),
        ];

        $categories = Category::orderBy('id')->get();
        $authors = User::whereHas('posts', fn ($b) => $b->where('status', Post::PENDING))->orderBy('name')->get();

        return view('admin.review', compact('posts', 'stats', 'categories', 'authors', 'q', 'categoryId', 'authorId', 'sort'));
    }

    public function approve(Post $post): RedirectResponse
    {
        $post->update([
            'status' => Post::PUBLISHED,
            'published_at' => $post->published_at ?? now(),
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Đã phê duyệt và xuất bản bài viết "'.$post->title.'".');
    }

    public function approveAll(): RedirectResponse
    {
        $count = Post::where('status', Post::PENDING)->update([
            'status' => Post::PUBLISHED,
            'published_at' => now(),
            'reject_reason' => null,
        ]);

        return back()->with('success', $count > 0 ? "Đã phê duyệt {$count} bài viết chờ duyệt." : 'Không có bài viết nào đang chờ duyệt.');
    }

    public function reject(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'reject_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'reject_reason.required' => 'Vui lòng nhập lý do từ chối.',
            'reject_reason.min' => 'Lý do từ chối cần tối thiểu 5 ký tự.',
        ]);

        $post->update([
            'status' => Post::REJECTED,
            'reject_reason' => trim($data['reject_reason']),
        ]);

        return back()->with('success', 'Đã từ chối bài viết "'.$post->title.'" và gửi phản hồi cho tác giả.');
    }
}
