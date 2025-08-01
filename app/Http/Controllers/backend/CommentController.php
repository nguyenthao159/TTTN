<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'commentable'])
            ->latest()
            ->get();
        return view('backend.comment.index', compact('comments'));
    }

    public function approve($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['is_approved' => true]);
        return back()->with('message', 'Đã duyệt bình luận thành công');
    }

    public function approveMultiple(Request $request)
    {
        $ids = $request->ids;
        Comment::whereIn('id', $ids)->update(['is_approved' => true]);
        return response()->json(['message' => 'Đã duyệt các bình luận đã chọn']);
    }

    public function delete($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return back()->with('message', 'Đã xóa bình luận thành công');
    }

    public function trash()
    {
        $comments = Comment::onlyTrashed()
            ->with(['user', 'commentable'])
            ->latest()
            ->get();
        return view('backend.comment.trash', compact('comments'));
    }

    public function restore($id)
    {
        $comment = Comment::onlyTrashed()->findOrFail($id);
        $comment->restore();
        return back()->with('message', 'Đã khôi phục bình luận thành công');
    }
}
