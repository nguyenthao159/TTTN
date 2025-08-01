<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Product;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|min:3',
            'commentable_id' => 'required|integer',
            'commentable_type' => 'required|in:product,post'
        ]);

        $model = $request->commentable_type === 'product'
            ? Product::findOrFail($request->commentable_id)
            : Post::findOrFail($request->commentable_id);

        $comment = new Comment([
            'user_id' => Auth::id(),
            'content' => $request->content,
            'is_approved' => false
        ]);

        $model->comments()->save($comment);

        // Notify admin about new comment
        // TODO: Implement notification

        return back()->with('success', 'Bình luận của bạn đã được gửi và đang chờ duyệt');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $comment->delete();
        return back()->with('success', 'Đã xóa bình luận');
    }
}
