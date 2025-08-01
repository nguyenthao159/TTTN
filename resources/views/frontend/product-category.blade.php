@extends('layouts.frontend.site')
@section('title', $category->name)
@section('content')

    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold mb-6">{{ $category->name }}</h1>

        @if($products->isEmpty())
            <div class="text-center py-8">
                <p class="text-gray-500">Không có sản phẩm nào trong danh mục này.</p>
            </div>
        @else
            <div class="grid md:grid-cols-4 grid-cols-2 gap-6">
                @foreach($products as $product)
                    <x-product-card :productitem="$product" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>

@endsection
