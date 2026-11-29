<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categorySlug = $request->query('category');
        $tag = trim((string) $request->query('tag', ''));
        $time = $request->query('time');
        $sort = $request->query('sort', 'latest');

        $query = Post::published()
            ->with(['category', 'author'])
            ->search($q)
            ->when($categorySlug, fn ($b) => $b->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($tag, fn ($b) => $b->where('tags', 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $tag).'%'))
            ->when($time === '30days', fn ($b) => $b->where('published_at', '>=', now()->subDays(30)))
            ->when($time === 'year', fn ($b) => $b->whereYear('published_at', now()->year));

        if ($sort === 'popular') {
            $query->orderByDesc('views');
        } else {
            $query->latest('published_at');
        }

        $posts = $query->paginate(8)->withQueryString();

        $categories = Category::withCount(['posts' => fn ($b) => $b->published()])->orderBy('id')->get();

        // Lấy tối đa 6 thẻ phổ biến từ các bài đã đăng
        $popularTags = Post::published()
            ->whereNotNull('tags')
            ->pluck('tags')
            ->flatMap(fn ($t) => array_filter(array_map('trim', explode(',', $t))))
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(6)
            ->values();

        return view('posts.search', compact('posts', 'categories', 'popularTags', 'q', 'categorySlug', 'tag', 'time', 'sort'));
    }

    public function show(Request $request, Post $post): View
    {
        $user = $request->user();
        $isPublished = $post->status === Post::PUBLISHED && $post->published_at && $post->published_at->lte(now());

        if (! $isPublished && ! ($user && ($user->id === $post->user_id || $user->isAdmin()))) {
            abort(404);
        }

        // Tăng lượt xem tối đa 1 lần / session cho mỗi bài đã xuất bản
        if ($isPublished) {
            $viewed = $request->session()->get('viewed_posts', []);
            if (! in_array($post->id, $viewed, true)) {
                $post->increment('views');
                $request->session()->push('viewed_posts', $post->id);
            }
        }

        $post->load([
            'category',
            'author' => fn ($q) => $q->withCount([
                'posts' => fn ($p) => $p->published(),
                'followers',
            ]),
        ])->loadCount(['likes', 'bookmarks']);

        $commentSort = $request->query('comment_sort', 'latest');
        $comments = $post->comments()
            ->visible()
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->when($commentSort === 'oldest', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
            ->get();

        $totalComments = $post->comments()->visible()->count();

        $relatedPosts = Post::published()
            ->with('category')
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        $topInCategory = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
            ->orderByDesc('views')
            ->take(4)
            ->get();

        $rendered = HtmlSanitizer::withTableOfContents((string) $post->content);

        $isLiked = $user ? $post->likes()->where('users.id', $user->id)->exists() : false;
        $isBookmarked = $user ? $post->bookmarks()->where('users.id', $user->id)->exists() : false;
        $isFollowing = ($user && $post->author && $user->id !== $post->author->id)
            ? $user->isFollowing($post->author)
            : false;

        return view('posts.show', [
            'post' => $post,
            'isPublished' => $isPublished,
            'renderedHtml' => $rendered['html'],
            'toc' => $rendered['toc'],
            'comments' => $comments,
            'totalComments' => $totalComments,
            'commentSort' => $commentSort,
            'relatedPosts' => $relatedPosts,
            'topInCategory' => $topInCategory,
            'isLiked' => $isLiked,
            'isBookmarked' => $isBookmarked,
            'isFollowing' => $isFollowing,
        ]);
    }

    public function create(): View
    {
        $categories = Category::orderBy('id')->get();

        return view('posts.create', compact('categories'));
    }

    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => [
                'required',
                'file',
                'max:10240',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Post::isAcceptableImage($value)) {
                        $fail('Tệp tải lên phải là hình ảnh hợp lệ (JPG, PNG, WEBP, AVIF, GIF...).');
                    }
                },
            ],
        ], [
            'image.required' => 'Vui lòng chọn một tệp hình ảnh.',
            'image.max' => 'Kích thước ảnh tối đa 10MB.',
        ]);

        $file = $request->file('image');
        $origName = pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME);
        $path = Post::storePublicFile($file, 'posts', $origName ?: 'anh-bai-viet');

        return response()->json([
            'url' => asset('storage/'.ltrim($path, '/')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $action = $request->input('action', 'draft');
        $isAdmin = $request->user()->isAdmin();
        $status = $action === 'submit'
            ? ($isAdmin ? Post::PUBLISHED : Post::PENDING)
            : Post::DRAFT;

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = Post::storeCoverFile($request->file('cover_image'), $data['title']);
        }

        $post = Post::create([
            'user_id' => $request->user()->id,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Post::uniqueSlug($data['title']),
            'excerpt' => ($data['excerpt'] ?? null) ?: null,
            'content' => HtmlSanitizer::clean($data['content']),
            'cover_image' => $coverPath,
            'tags' => Post::normalizeTags($data['tags'] ?? ''),
            'status' => $status,
            'published_at' => $status === Post::PUBLISHED ? now() : null,
        ]);

        $msg = match ($status) {
            Post::PUBLISHED => 'Đã đăng bài viết công khai.',
            Post::PENDING => 'Đã gửi bài viết để quản trị viên xét duyệt.',
            default => 'Đã lưu bản nháp thành công.',
        };

        return redirect()->route('my.posts')->with('success', $msg);
    }

    public function edit(Request $request, Post $post): View
    {
        $this->authorizeOwner($request, $post);
        $categories = Category::orderBy('id')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->authorizeOwner($request, $post);
        $data = $this->validatePost($request);

        if ($request->boolean('remove_cover')) {
            Post::deleteStoredCover($post->cover_image);
            $post->cover_image = null;
        }
        if ($request->hasFile('cover_image')) {
            Post::deleteStoredCover($post->cover_image);
            $post->cover_image = Post::storeCoverFile($request->file('cover_image'), $data['title']);
        }

        $action = $request->input('action', 'draft');
        $isAdmin = $request->user()->isAdmin();
        if ($action === 'submit') {
            $post->status = $isAdmin ? Post::PUBLISHED : Post::PENDING;
            if ($isAdmin && ! $post->published_at) {
                $post->published_at = now();
            }
            $post->reject_reason = null;
        } elseif ($action === 'draft') {
            $post->status = Post::DRAFT;
        } elseif ($post->status === Post::PUBLISHED && ! $isAdmin) {
            // Sửa bài đã đăng bởi thành viên thường -> đưa lại hàng chờ duyệt
            $post->status = Post::PENDING;
        }

        $post->fill([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'excerpt' => ($data['excerpt'] ?? null) ?: null,
            'content' => HtmlSanitizer::clean($data['content']),
            'tags' => Post::normalizeTags($data['tags'] ?? ''),
        ])->save();

        $msg = $action === 'submit'
            ? ($isAdmin ? 'Đã cập nhật và xuất bản bài viết.' : 'Đã cập nhật và gửi bài viết để duyệt lại.')
            : 'Đã lưu thay đổi bài viết.';

        return redirect()->route('my.posts')->with('success', $msg);
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->authorizeOwner($request, $post);
        Post::deleteStoredCover($post->cover_image);
        $post->delete();

        return redirect()->route('my.posts')->with('success', 'Đã xóa bài viết.');
    }

    public function submit(Request $request, Post $post): RedirectResponse
    {
        $this->authorizeOwner($request, $post);
        $isAdmin = $request->user()->isAdmin();
        $post->update([
            'status' => $isAdmin ? Post::PUBLISHED : Post::PENDING,
            'published_at' => $isAdmin ? ($post->published_at ?? now()) : $post->published_at,
            'reject_reason' => null,
        ]);

        return back()->with('success', $isAdmin ? 'Đã xuất bản bài viết công khai.' : 'Đã gửi bài viết chờ quản trị viên duyệt.');
    }

    public function like(Request $request, Post $post): JsonResponse|RedirectResponse
    {
        abort_unless($post->status === Post::PUBLISHED, 404);
        $user = $request->user();
        $result = $post->likes()->toggle($user->id);
        $liked = count($result['attached']) > 0;
        $count = $post->likes()->count();

        if ($request->expectsJson()) {
            return response()->json(['liked' => $liked, 'count' => $count]);
        }

        return back()->with('success', $liked ? 'Đã thích bài viết.' : 'Đã bỏ thích bài viết.');
    }

    public function bookmark(Request $request, Post $post): JsonResponse|RedirectResponse
    {
        abort_unless($post->status === Post::PUBLISHED, 404);
        $user = $request->user();
        $result = $post->bookmarks()->toggle($user->id);
        $bookmarked = count($result['attached']) > 0;

        if ($request->expectsJson()) {
            return response()->json(['bookmarked' => $bookmarked]);
        }

        return back()->with('success', $bookmarked ? 'Đã lưu bài viết.' : 'Đã bỏ lưu bài viết.');
    }

    private function authorizeOwner(Request $request, Post $post): void
    {
        $user = $request->user();
        abort_unless($user && $user->id === $post->user_id, 403, 'Bạn không có quyền chỉnh sửa bài viết của người khác.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:250'],
            'content' => ['required', 'string', 'min:20'],
            'tags' => ['nullable', 'string', 'max:255'],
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
            'title.max' => 'Tiêu đề tối đa 120 ký tự.',
            'category_id.required' => 'Vui lòng chọn chuyên mục.',
            'category_id.exists' => 'Chuyên mục không hợp lệ.',
            'excerpt.max' => 'Mô tả ngắn tối đa 250 ký tự.',
            'content.required' => 'Vui lòng nhập nội dung bài viết.',
            'content.min' => 'Nội dung bài viết tối thiểu 20 ký tự.',
            'cover_image.file' => 'Tệp ảnh bìa tải lên không hợp lệ.',
            'cover_image.max' => 'Ảnh bìa tối đa 10MB.',
            'cover_image.uploaded' => 'Không thể tải ảnh lên (kích thước tệp vượt giới hạn).',
        ]);
    }
}
