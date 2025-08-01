<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categorys = Category::where('status', 1)
            ->where('parent_id', 0) // Chỉ lấy danh mục cha
            ->orderBy('sort_order', 'asc')
            ->with(['children' => function ($query) {
                $query->where('status', 1)
                    ->orderBy('sort_order', 'asc');
            }])
            ->get();

        return view('frontend.home', compact('categorys'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Search logic: Adjust based on your data and model
        $results = Product::query()
            ->where('name', 'LIKE', "%$query%")
            ->orWhere('description', 'LIKE', "%$query%")
            ->get();

        return view('frontend.seach', compact('results', 'query'));
    }
}
