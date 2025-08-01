<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|min:10'
        ]);

        // Check if user already rated this product
        $existingRating = Rating::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingRating) {
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi');
        }

        $rating = Rating::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $request->rating,
            'review' => $request->review,
            'is_approved' => false
        ]);

        // Notify admin about new rating
        // TODO: Implement notification

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm');
    }

    public function update(Request $request, Rating $rating)
    {
        if ($rating->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|min:10'
        ]);

        $rating->update([
            'rating' => $request->rating,
            'review' => $request->review,
            'is_approved' => false
        ]);

        return back()->with('success', 'Đã cập nhật đánh giá của bạn');
    }

    public function destroy(Rating $rating)
    {
        if ($rating->user_id !== Auth::id()) {
            abort(403);
        }

        $rating->delete();
        return back()->with('success', 'Đã xóa đánh giá');
    }
}
