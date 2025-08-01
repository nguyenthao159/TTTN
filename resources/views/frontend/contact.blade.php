<x-layout-site>
    <x-slot:title>
        Lien he
    </x-slot:title>
    <x-slot:header>
        <link
        rel="stylesheet"
        href="https://unpkg.com/swiper/swiper-bundle.min.css"
      />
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
    <section class="bg-gray-100 py-12">
        <div class="container mx-auto px-6">
          <h2 class="text-4xl font-bold text-center text-gray-800 mb-8">Liên Hệ Chúng Tôi</h2>
        </div>
      </section>

      <!-- Contact Section -->
      <section class="py-8 bg-white">
        <div class="container mx-auto px-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Map Embed -->
            <div class="overflow-hidden rounded-lg shadow-lg">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.746776096385!2d106.77242407468411!3d10.830680489321376!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317526ffdc466379%3A0x89b09531e82960d!2zMjAgVMSDbmcgTmjGoW4gUGjDuiwgUGjGsOG7m2MgTG9uZyBCLCBRdeG6rW4gOSwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oIDcwMDAwMCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1692683712719!5m2!1svi!2s"
                width="100%"
                height="450"
                style="border: 0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="w-full h-full"
              ></iframe>
            </div>

            <!-- Contact Form -->
            <div class="bg-gray-50 p-8 rounded-lg shadow-lg">
              <div class="mb-4">
                <label for="name" class="text-gray-700 font-semibold text-lg">Họ tên</label>
                <input
                  type="text"
                  id="name"
                  class="mt-2 w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Nhập họ tên"
                />
              </div>
              <div class="mb-4">
                <label for="phone" class="text-gray-700 font-semibold text-lg">Điện thoại</label>
                <input
                  type="text"
                  id="phone"
                  class="mt-2 w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Nhập điện thoại"
                />
              </div>
              <div class="mb-4">
                <label for="email" class="text-gray-700 font-semibold text-lg">Email</label>
                <input
                  type="text"
                  id="email"
                  class="mt-2 w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Nhập email"
                />
              </div>
              <div class="mb-4">
                <label for="title" class="text-gray-700 font-semibold text-lg">Tiêu đề</label>
                <input
                  type="text"
                  id="title"
                  class="mt-2 w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Nhập tiêu đề"
                />
              </div>
              <div class="mb-4">
                <label for="detail" class="text-gray-700 font-semibold text-lg">Nội dung</label>
                <textarea
                  id="detail"
                  class="mt-2 w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Nhập nội dung liên hệ"
                  rows="5"
                ></textarea>
              </div>
              <div class="mt-4">
                <button
                  class="bg-blue-600 text-white p-3 w-full rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-300"
                >
                  Gửi liên hệ
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>
</x-layout-site>
