<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tab = $request->query('tab', 'reported');
        if (! in_array($tab, ['reported', 'all', 'hidden', 'dismissed'], true)) {
            $tab = 'reported';
        }

        $query = Comment::with(['user', 'post.author', 'reporter', 'reviewer'])
            ->when($q, function ($b) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $b->where(fn ($w) => $w->where('content', 'like', $like)
                    ->orWhere('report_reason', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like))
                    ->orWhereHas('reporter', fn ($u) => $u->where('name', 'like', $like))
                    ->orWhereHas('post', fn ($p) => $p->where('title', 'like', $like)));
            });

        match ($tab) {
            'reported' => $query->pendingReport()->latest('reported_at'),
            'hidden' => $query->where('status', Comment::HIDDEN)->latest('updated_at'),
            'dismissed' => $query->where('report_status', Comment::REPORT_DISMISSED)->latest('reviewed_at'),
            default => $query->latest('created_at'),
        };

        $comments = $query->paginate(12)->withQueryString();

        $counts = [
            'reported' => Comment::pendingReport()->count(),
            'all' => Comment::count(),
            'hidden' => Comment::where('status', Comment::HIDDEN)->count(),
            'dismissed' => Comment::where('report_status', Comment::REPORT_DISMISSED)->count(),
        ];

        return view('admin.comments.index', compact('comments', 'counts', 'q', 'tab'));
    }

    /** Chấp nhận báo cáo -> ẩn bình luận */
    public function acceptHide(Request $request, Comment $comment): RedirectResponse
    {
        $comment->update([
            'status' => Comment::HIDDEN,
            'report_status' => $comment->is_reported ? Comment::REPORT_RESOLVED : $comment->report_status,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Đã chấp nhận báo cáo và ẩn bình luận khỏi bài viết.');
    }

    /** Từ chối báo cáo -> giữ bình luận hiển thị bình thường */
    public function dismiss(Request $request, Comment $comment): RedirectResponse
    {
        $comment->update([
            'status' => Comment::VISIBLE,
            'report_status' => Comment::REPORT_DISMISSED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối báo cáo và giữ lại bình luận.');
    }

    public function toggle(Request $request, Comment $comment): RedirectResponse
    {
        $next = $comment->status === Comment::VISIBLE ? Comment::HIDDEN : Comment::VISIBLE;
        $comment->update([
            'status' => $next,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', $next === Comment::VISIBLE ? 'Đã hiển thị lại bình luận.' : 'Đã ẩn bình luận.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $wasReported = $comment->isPendingReport();
        $comment->delete();

        return back()->with('success', $wasReported
            ? 'Đã chấp nhận báo cáo và xóa vĩnh viễn bình luận.'
            : 'Đã xóa bình luận.');
    }
}
