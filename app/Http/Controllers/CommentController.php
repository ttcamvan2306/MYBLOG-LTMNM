<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === Post::PUBLISHED, 404);

        $data = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ], [
            'content.required' => 'Vui lòng nhập nội dung bình luận.',
            'content.min' => 'Bình luận quá ngắn.',
            'content.max' => 'Bình luận tối đa 2000 ký tự.',
        ]);

        // Đảm bảo parent_id thuộc cùng bài viết và chỉ lồng 1 cấp
        $parentId = null;
        if (! empty($data['parent_id'])) {
            $parent = Comment::where('id', $data['parent_id'])->where('post_id', $post->id)->first();
            if ($parent) {
                $parentId = $parent->parent_id ?? $parent->id;
            }
        }

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'content' => trim($data['content']),
            'status' => Comment::VISIBLE,
        ]);

        return redirect($post->url.'#binh-luan')->with('success', 'Đã gửi bình luận.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $user->id === $comment->user_id, 403, 'Bạn chỉ có thể chỉnh sửa bình luận của chính mình.');

        $data = $request->validate([
            'content' => ['required', 'string', 'min:2', 'max:2000'],
        ], [
            'content.required' => 'Nội dung bình luận không được để trống.',
        ]);

        $comment->update(['content' => trim($data['content'])]);

        return back()->with('success', 'Đã cập nhật bình luận.');
    }

    public function report(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();
        $post = $comment->post;

        // Chỉ tác giả của bài viết mới có quyền báo cáo bình luận của người khác trong bài viết đó
        abort_unless($user && $post && $user->id === $post->user_id, 403, 'Chỉ tác giả bài viết mới có quyền báo cáo bình luận này.');

        if ($comment->user_id === $user->id) {
            return back()->with('error', 'Bạn không thể tự báo cáo bình luận của chính mình.');
        }

        if ($comment->isPendingReport()) {
            return back()->with('status', 'Bình luận này đã được báo cáo và đang chờ quản trị viên kiểm tra.');
        }

        $data = $request->validate([
            'report_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'report_reason.required' => 'Vui lòng nhập lý do báo cáo.',
            'report_reason.min' => 'Lý do báo cáo cần tối thiểu 5 ký tự.',
            'report_reason.max' => 'Lý do báo cáo tối đa 500 ký tự.',
        ]);

        $comment->update([
            'is_reported' => true,
            'report_status' => Comment::REPORT_PENDING,
            'report_reason' => trim($data['report_reason']),
            'reported_by' => $user->id,
            'reported_at' => now(),
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        return back()->with('success', 'Đã gửi báo cáo bình luận đến quản trị viên để kiểm tra.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ($user->id === $comment->user_id || $user->isAdmin()), 403);

        $comment->delete();

        return back()->with('success', 'Đã xóa bình luận.');
    }
}
