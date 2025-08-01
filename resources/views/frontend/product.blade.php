<x-layout-site>
    <x-slot:title>
        Sản phẩm
    </x-slot:title>

    <x-slot:header>
        <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
        <style>
            .grid-view .product-item {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .list-view .product-item {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }
        </style>
    </x-slot:header>

    <x-slot:footer>
        <script>
            var swiper = new Swiper(".mySwiper", {
                loop: true,
                autoplay: { delay: 3000 },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });

            document.addEventListener("DOMContentLoaded", function () {
                const gridButton = document.getElementById("toggle-grid");
                const listButton = document.getElementById("toggle-list");
                const productContainer = document.getElementById("product-container");

                gridButton.addEventListener("click", function () {
                    productContainer.classList.add("grid-view");
                    productContainer.classList.remove("list-view");
                });

                listButton.addEventListener("click", function () {
                    productContainer.classList.add("list-view");
                    productContainer.classList.remove("grid-view");
                });
            });
        </script>
    </x-slot:footer>

    <div class="container mx-auto px-6 mt-10">
        <!-- Filter Bar -->
        <form action="{{ route('frontend.product') }}" method="GET" class="flex flex-wrap gap-4 mb-6">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm"
                class="p-2 border rounded w-full md:w-auto flex-1" />
            <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Giá từ"
                class="p-2 border rounded w-full md:w-auto flex-1" />
            <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Giá đến"
                class="p-2 border rounded w-full md:w-auto flex-1" />
            <select name="brand" class="p-2 border rounded w-full md:w-auto flex-1">
                <option value="">Chọn thương hiệu</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
            <select name="category" class="p-2 border rounded w-full md:w-auto flex-1">
                <option value="">Chọn danh mục</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Lọc</button>
        </form>

        <!-- View Toggle Buttons -->
        <div class="flex justify-end mb-6">
            <button id="toggle-grid" class="bg-blue-500 text-white px-4 py-2 rounded-l">
                <i class="fas fa-th"></i> Lưới
            </button>
            <button id="toggle-list" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-r">
                <i class="fas fa-list"></i> Danh sách
            </button>
        </div>

        <div id="product-container" class="grid-view">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <x-product-card :productitem="$product" />
                @endforeach
            </div>
        </div>

        <!-- Pagination nằm ngoài grid -->
        <div class="mt-8 ">
            {{ $products->appends(request()->query())->links() }}
        </div>

    </div>
</x-layout-site>
