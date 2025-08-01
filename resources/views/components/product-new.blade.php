@php
    $products = App\Models\Product::where('status', 1)
        ->orderBy('created_at', 'desc')
        ->take(8)
        ->get();
@endphp

<section class="bg-white py-10">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-pink-700 text-center mb-8">SẢN PHẨM MỚI</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <x-product-card :productitem="$product" />
            @endforeach
        </div>
    </div>
</section>
