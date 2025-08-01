<x-layout-site>
    <x-slot:title>
        Bài viết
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

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-green-700">TIN TỨC</h1>
    </div>
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-6">
        <!-- Bài Viết 1 -->
        @foreach ($posts as $post)
        <a href="{{ route('frontend.post.detail', ['slug' =>$post->slug])}}" class="bg-white shadow-lg rounded-lg overflow-hidden">
            <img  src="{{ asset('images/post/'.$post->thumbnail) }}"
            alt="{{ $post->name }}" class="w-full">
            <div class="p-6">
                {{-- <p class="text-gray-600 text-sm mb-2">25-03-2022 | Đăng bởi Admin</p> --}}
                <h3 class="text-lg font-bold mb-2">{{ $post->title }}</h3>
                <p class="text-gray-700 text-sm">{{$post->content}}</p>
            </div>
        </a>
        @endforeach
    </div>

</x-layout-site>
