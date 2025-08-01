<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index()
    {
        $ratings = Rating::with(['user', 'product'])
            ->latest()
            ->get();
        return view('backend.rating.index', compact('ratings'));
    }

    public function approve($id)
    {
        $rating = Rating::findOrFail($id);
        $rating->update(['is_approved' => true]);
        return back()->with('message', 'Đã duyệt đánh giá thành công');
    }

    public function approveMultiple(Request $request)
    {
        $ids = $request->ids;
        Rating::whereIn('id', $ids)->update(['is_approved' => true]);
        return response()->json(['message' => 'Đã duyệt các đánh giá đã chọn']);
    }

    public function delete($id)
    {
        $rating = Rating::findOrFail($id);
        $rating->delete();
        return back()->with('message', 'Đã xóa đánh giá thành công');
    }

    public function trash()
    {
        $ratings = Rating::onlyTrashed()
            ->with(['user', 'product'])
            ->latest()
            ->get();
        return view('backend.rating.trash', compact('ratings'));
    }

    public function restore($id)
    {
        $rating = Rating::onlyTrashed()->findOrFail($id);
        $rating->restore();
        return back()->with('message', 'Đã khôi phục đánh giá thành công');
    }
}
