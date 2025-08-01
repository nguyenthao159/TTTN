<?php

namespace App\View\Components;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductNew extends Component
{
    /**
     * Create a new component instance.
     */
    public $latestProducts;

    public function __construct()
    {
        $this->latestProducts = Product::where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->take(4)
            ->get();
    }

    public function render(): View|Closure|string
    {
        // Lấy sản phẩm mới nhất (giới hạn 8 sản phẩm)
        $products = Product::where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->limit(4)
            ->get();

        return view('components.product-new', compact('products'));
    }
}
