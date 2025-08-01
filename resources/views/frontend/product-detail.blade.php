<x-layout-site>
    <x-slot:title>
        Chi tiết váy cưới
    </x-slot:title>
    <x-slot:header>
        <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    </x-slot:header>

    <x-slot:footer>
        <script>
            var swiper = new Swiper(".mySwiper", {
                loop: true,
                autoplay: {
                    delay: 3000,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });
        </script>
    </x-slot:footer>

    <div class="bread-crumb text-center bg-cover bg-center py-10" style="background-image: url('https://pos.nvncdn.com/16a837-71503/bn/20220325_5UxI8S76E0NIJxh0znPFxEOw.png');">
        <h3 class="text-3xl text-white font-semibold">{{ $product->name }}</h3>
    </div>

    <div class="container mx-auto py-10">
        <div class="flex flex-wrap -mx-4">
            <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
                <div class="rounded overflow-hidden shadow-md">
                    <img class="w-full object-cover" src="{{ asset('images/product/' . $product->thumbnail) }}" alt="{{ $product->name }}" />
                </div>
            </div>

            <div class="w-full lg:w-1/2 px-4">
                <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                <div class="mb-4">
                    <p class="mb-1">Thương hiệu: <span class="text-gray-700">{{ $product->brand_id }}</span></p>
                    <p>Tình trạng: <span class="text-green-600 font-medium">Còn hàng</span></p>
                </div>
                <div class="text-yellow-500 mb-4">
                    <span class="text-lg">★★★★☆</span>
                </div>
                <p class="text-3xl font-bold text-red-500 mb-2">
                    {{ number_format($product->price_sale, 0, ',', '.') }} ₫
                    <span class="line-through text-gray-500 text-xl ml-4">
                        {{ number_format($product->price_buy, 0, ',', '.') }} ₫
                    </span>
                </p>

                <form class="variants">
                    <div class="flex items-center mb-6">
                        <button type="button" class="decrease w-10 h-10 rounded-full bg-gray-200 text-xl">-</button>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="5000" class="w-16 mx-3 text-center border rounded" />
                        <button type="button" class="increase w-10 h-10 rounded-full bg-gray-200 text-xl">+</button>
                    </div>

                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            const quantityInput = document.getElementById("quantity");
                            const increaseBtn = document.querySelector(".increase");
                            const decreaseBtn = document.querySelector(".decrease");

                            increaseBtn.addEventListener("click", () => {
                                let current = parseInt(quantityInput.value);
                                if (current < parseInt(quantityInput.max)) quantityInput.value = current + 1;
                            });

                            decreaseBtn.addEventListener("click", () => {
                                let current = parseInt(quantityInput.value);
                                if (current > parseInt(quantityInput.min)) quantityInput.value = current - 1;
                            });
                        });
                    </script>

                    <a href="{{ route('frontend.addcart', ['id' => $product->id]) }}" class="inline-block bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-full transition">Thêm vào giỏ hàng</a>
                </form>

                <div class="mt-4">
                    <span>Tư vấn ngay: <a href="tel:19002812" class="text-pink-600 font-semibold">1900.2812</a></span>
                </div>
            </div>
        </div>

        <div class="mt-12">
            <div class="bg-white rounded shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Mô tả sản phẩm</h2>
                <ul class="space-y-2">
                    <li><strong>Phong cách:</strong> {{ $product->description }}</li>
                    <li><strong>Chất liệu:</strong> Vải cao cấp, mềm mại, thoáng mát</li>
                    <li><strong>Thiết kế:</strong> Tinh tế, tôn dáng, phù hợp nhiều phong cách tiệc cưới</li>
                    <li><strong>Chính sách:</strong> Hỗ trợ điều chỉnh theo số đo, giao hàng toàn quốc</li>
                </ul>
            </div>
        </div>


    </div>
</x-layout-site>
