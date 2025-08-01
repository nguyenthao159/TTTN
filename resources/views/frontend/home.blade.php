<x-layout-site>
    <x-slot:title>
        Trang Chu
    </x-slot:title>
    <x-slot:header>
        <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    </x-slot:header>
    <x-slot:footer>
        <script>
            // Initialize SwiperJS Slider
            var swiper = new Swiper(".mySwiper", {
                loop: true, // Infinite loop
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
    <div>
        <section class="relative bg-gray-50">
            <div class="container mx-auto px-6 py-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <!-- Left Content Section -->
                    <div>
                        <h2 class="text-3xl font-bold text-pink-300 mb-4"><i>ThaoWendy</i></h2>
                        <p class="text-gray-600 mb-6">
                            Khám phá bộ sưu tập váy cưới thanh lịch và tinh tế, được thiết kế để làm nổi bật vẻ đẹp của
                            bạn trong ngày trọng đại.
                        </p>
                        <a href="/nguyenthithuthao_2122110543_tttn/public/"
                            class="inline-block px-6 py-3 bg-gray-300 text-white font-semibold rounded-lg shadow hover:bg-pink-200">
                            Xem Bộ Sưu Tập
                        </a>
                    </div>
                    <!-- Right Slider Section -->
                    <x-slide-show />
                </div>
            </div>
        </section>
        <section class="py-12 overflow-hidden bg-gray-100 shadow-sm p-4">
            <div
                class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 px-6 marquee-content items-center animate-marquee">
                <div class="text-center rounded-lg p-6 px-4 py-2 bg-white text-white w-full"
                    style="background-image: url('{{ asset('images/product/vay10.webp') }}'); background-size: cover; background-position: center;">
                    <h3 class="text-xl font-bold text-pink-400 mb-4">Váy cưới cổ điển</h3>
                    <p class="text-gray-300 text-sm mb-4">Tôn vinh vẻ đẹp dịu dàng và thanh lịch trong ngày trọng đại.
                    </p>
                    <button class="bg-pink-700 text-white px-4 py-2 rounded">Xem ngay</button>
                </div>
                <div class="text-center rounded-lg p-6 px-4 py-2 bg-white text-white w-full"
                    style="background-image: url('{{ asset('images/product/vay9.webp') }}'); background-size: cover; background-position: center;">
                    <h3 class="text-xl font-bold text-pink-400 mb-4">Váy cưới hiện đại</h3>
                    <p class="text-gray-300 text-sm mb-4">Phong cách tối giản, sang trọng và tinh tế theo xu hướng mới.
                    </p>
                    <button class="bg-pink-700 text-white px-4 py-2 rounded">Xem ngay</button>
                </div>
                <div class="text-center rounded-lg p-6 px-4 py-2 bg-white text-white w-full"
                    style="background-image: url('{{ asset('images/product/vay11.webp') }}'); background-size: cover; background-position: center;">
                    <h3 class="text-xl font-bold text-pink-400 mb-4">Váy cưới công chúa</h3>
                    <p class="text-gray-300 text-sm mb-4">Bồng bềnh, lộng lẫy, khiến bạn tỏa sáng như nàng thơ.</p>
                    <button class="bg-pink-700 text-white px-4 py-2 rounded">Xem ngay</button>
                </div>
                <div class="text-center rounded-lg p-6 px-4 py-2 bg-white text-white w-full"
                    style="background-image: url('{{ asset('images/product/vuongmien.png') }}'); background-size: cover; background-position: center;">
                    <h3 class="text-xl font-bold text-pink-400 mb-4">Phụ kiện cô dâu</h3>
                    <p class="text-gray-300 text-sm mb-4">Hoàn thiện vẻ ngoài với khăn voan, vương miện và giày cưới đẹp
                        tinh tế.</p>
                    <button class="bg-pink-700 text-white px-4 py-2 rounded">Xem ngay</button>
                </div>
            </div>
        </section>


        <section class="bg-pink-50 py-12">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-pink-700">VỀ CHÚNG TÔI</h2>
                <p class="text-gray-700">Chúng tôi là thương hiệu váy cưới uy tín, đồng hành cùng hàng ngàn cô dâu trong
                    hành trình tìm kiếm vẻ đẹp hoàn hảo cho ngày trọng đại.</p>
            </div>
            <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 px-6">
                <!-- Thiết Kế Độc Quyền -->
                <div class="text-center p-4">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/quality.png') }}" alt="Thiết kế váy cưới"
                            class="w-20 h-20 bg-pink-100 p-4 rounded-full shadow">
                    </div>
                    <h3 class="text-lg font-bold text-pink-700 mb-2">Thiết kế độc quyền</h3>
                    <p class="text-gray-700 text-sm">Bộ sưu tập váy cưới thiết kế riêng, mang đậm dấu ấn cá nhân.</p>
                </div>
                <!-- May Đo Cao Cấp -->
                <div class="text-center p-4">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/doll.png') }}" alt="May đo cao cấp"
                            class="w-20 h-20 bg-pink-100 p-4 rounded-full shadow">
                    </div>
                    <h3 class="text-lg font-bold text-pink-700 mb-2">May đo cao cấp</h3>
                    <p class="text-gray-700 text-sm">Vừa vặn hoàn hảo, tinh tế trong từng đường may bởi đội ngũ thợ lành
                        nghề.</p>
                </div>
                <!-- Tư Vấn Phong Cách -->
                <div class="text-center p-4">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/chat-group.png') }}" alt="Stylist tư vấn"
                            class="w-20 h-20 bg-pink-100 p-4 rounded-full shadow">
                    </div>
                    <h3 class="text-lg font-bold text-pink-700 mb-2">Tư vấn phong cách</h3>
                    <p class="text-gray-700 text-sm">Stylist chuyên nghiệp giúp bạn lựa chọn kiểu váy phù hợp nhất.</p>
                </div>
                <!-- Phụ Kiện Cô Dâu -->
                <div class="text-center p-4">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/necklace.png') }}" alt="Phụ kiện cô dâu"
                            class="w-20 h-20 bg-pink-100 p-4 rounded-full shadow">
                    </div>
                    <h3 class="text-lg font-bold text-pink-700 mb-2">Phụ kiện cô dâu</h3>
                    <p class="text-gray-700 text-sm">Voan cưới, giày, trang sức – mọi chi tiết đều được chăm chút hoàn
                        hảo.</p>
                </div>
            </div>
        </section>

<x-chat-widget />

        <x-home-list-category/>
        <x-product-new />



        <div class="bg-black  py-5"
            style="background-image: url('{{ asset('images/avt1.avif') }}');">
            <div class="container mx-auto text-center">
                <div class="text-white">
                    <h2 class="text-3xl font-bold mb-4">Hotline</h2>
                    <a href="tel:1900.2812" class="text-2xl font-semibold underline hover:no-underline">1900.2812</a>
                   <p class="mt-4 text-lg">Chúng tôi cam kết mang đến những thiết kế váy thoi trang tinh tế, chất lượng cao và rõ ràng về nguồn gốc – để cô dâu luôn an tâm và tỏa sáng trong ngày trọng đại.</p>
                </div>
            </div>
        </div>

        <!-- Tin Tức Mới Nhất -->
        <x-post-new />

    </div>
</x-layout-site>
