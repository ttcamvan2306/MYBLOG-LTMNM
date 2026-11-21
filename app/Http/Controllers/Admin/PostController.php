<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category');
        $status = $request->query('status');
        $sort = $request->query('sort', 'latest');

        $query = Post::with(['category', 'author'])
            ->when($q, function ($b) use ($q) {
                $b->where(function ($w) use ($q) {
                    $w->search($q)->orWhereHas('author', fn ($a) => $a->where('name', 'like', '%'.$q.'%'));
                });
            })
            ->when($categoryId, fn ($b) => $b->where('category_id', $categoryId))
            ->when(in_array($status, [Post::PUBLISHED, Post::DRAFT, Post::PENDING, Post::REJECTED], true), fn ($b) => $b->where('status', $status));

        match ($sort) {
            'views' => $query->orderByDesc('views'),
            'oldest' => $query->oldest(),
            default => $query->latest('updated_at'),
        };

        $posts = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('id')->get();

        $counts = [
            'all' => Post::count(),
            'published' => Post::where('status', Post::PUBLISHED)->count(),
            'pending' => Post::where('status', Post::PENDING)->count(),
            'rejected' => Post::where('status', Post::REJECTED)->count(),
        ];

        return view('admin.posts.index', compact('posts', 'categories', 'counts', 'q', 'categoryId', 'status', 'sort'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('id')->get();

        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = Post::storeCoverFile($request->file('cover_image'), $data['title']);
        }

        $status = $data['status'];
        $publishedAt = null;
        if ($status === Post::PUBLISHED) {
            $publishedAt = ! empty($data['published_at']) ? $data['published_at'] : now();
        }

        Post::create([
            'user_id' => $request->user()->id,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Post::uniqueSlug($data['title']),
            'excerpt' => ($data['excerpt'] ?? null) ?: null,
            'content' => HtmlSanitizer::clean($data['content']),
            'cover_image' => $coverPath,
            'tags' => Post::normalizeTags($data['tags'] ?? ''),
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Đã tạo bài viết mới.');
    }

    public function edit(Request $request, Post $post): View
    {
        abort_unless($post->user_id === $request->user()->id, 403, 'Quản trị viên chỉ có quyền xem và duyệt bài, không được chỉnh sửa bài viết của người dùng khác.');
        $categories = Category::orderBy('id')->get();

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->user_id === $request->user()->id, 403, 'Quản trị viên chỉ có quyền xem và duyệt bài, không được chỉnh sửa bài viết của người dùng khác.');
        $data = $this->validatePost($request);

        if ($request->boolean('remove_cover')) {
            Post::deleteStoredCover($post->cover_image);
            $post->cover_image = null;
        }
        if ($request->hasFile('cover_image')) {
            Post::deleteStoredCover($post->cover_image);
            $post->cover_image = Post::storeCoverFile($request->file('cover_image'), $data['title']);
        }

        $status = $data['status'];
        $publishedAt = $post->published_at;
        if ($status === Post::PUBLISHED) {
            $publishedAt = ! empty($data['published_at']) ? $data['published_at'] : ($post->published_at ?? now());
        }

        $post->fill([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'excerpt' => ($data['excerpt'] ?? null) ?: null,
            'content' => HtmlSanitizer::clean($data['content']),
            'tags' => Post::normalizeTags($data['tags'] ?? ''),
            'status' => $status,
            'published_at' => $publishedAt,
            'reject_reason' => null,
        ])->save();

        return redirect()->route('admin.posts.index')->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Post::deleteStoredCover($post->cover_image);
        $post->delete();

        return back()->with('success', 'Đã xóa bài viết.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:posts,id'],
            'bulk_action' => ['required', 'in:delete,publish,draft'],
        ], [
            'ids.required' => 'Vui lòng chọn ít nhất một bài viết.',
        ]);

        $posts = Post::whereIn('id', $data['ids'])->get();
        if ($data['bulk_action'] === 'delete') {
            foreach ($posts as $p) {
                Post::deleteStoredCover($p->cover_image);
                $p->delete();
            }

            return back()->with('success', 'Đã xóa '.count($posts).' bài viết.');
        }

        if ($data['bulk_action'] === 'publish') {
            Post::whereIn('id', $data['ids'])->update([
                'status' => Post::PUBLISHED,
                'published_at' => now(),
                'reject_reason' => null,
            ]);

            return back()->with('success', 'Đã xuất bản '.count($posts).' bài viết.');
        }

        Post::whereIn('id', $data['ids'])->update(['status' => Post::DRAFT]);

        return back()->with('success', 'Đã chuyển '.count($posts).' bài viết sang bản nháp.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:250'],
            'content' => ['required', 'string', 'min:20'],
            'tags' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'cover_image' => [
                'nullable',
                'file',
                'max:10240',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Post::isAcceptableImage($value)) {
                        $fail('Ảnh bìa phải là tệp hình ảnh hợp lệ (JPG, PNG, WEBP, AVIF, GIF...).');
                    }
                },
            ],
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề bài viết.',
            'category_id.required' => 'Vui lòng chọn chuyên mục.',
            'content.required' => 'Vui lòng nhập nội dung bài viết.',
            'content.min' => 'Nội dung bài viết tối thiểu 20 ký tự.',
            'cover_image.max' => 'Ảnh bìa tối đa 10MB.',
        ]);
    }
}
