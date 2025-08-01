<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();


        // Apply filters
        $query->when(
            $request->input('search'),
            fn($q, $search) =>
            $q->where('name', 'LIKE', "%$search%")
        );

        $query->when(
            $request->input('price_min'),
            fn($q, $priceMin) =>
            $q->where('price_buy', '>=', $priceMin)
        );

        $query->when(
            $request->input('price_max'),
            fn($q, $priceMax) =>
            $q->where('price_buy', '<=', $priceMax)
        );

        $query->when(
            $request->input('brand'),
            fn($q, $brandId) =>
            $q->where('brand_id', $brandId)
        );

        $query->when(
            $request->input('category'),
            fn($q, $categoryId) =>
            $q->where('category_id', $categoryId)
        );

        // Paginate with query string to keep filters
        $products = $query->simplePaginate(12);

        // Load all brands and categories
        $brands = Brand::all();
        $categories = Category::all();

        return view('frontend.product', compact('products', 'brands', 'categories'));
    }

    public function detail($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('frontend.product-detail', compact('product'));
    }

    public function category($slug)
    {
        // Find the category by slug
        $category = Category::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        // Get all child category IDs
        $categoryIds = [$category->id];
        $children = Category::where('parent_id', $category->id)
            ->where('status', 1)
            ->pluck('id')
            ->toArray();
        $categoryIds = array_merge($categoryIds, $children);

        // Get products from the category and its children
        $products = Product::whereIn('category_id', $categoryIds)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.product-category', compact('category', 'products'));
    }
}
