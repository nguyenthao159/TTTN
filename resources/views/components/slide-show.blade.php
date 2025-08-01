<div class="relative">
    <div class="rounded-lg shadow-lg overflow-hidden">
      <!-- Swiper Slider -->
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            @foreach ($banners as $banner)
          <!-- Slide 1 -->
          <div class="swiper-slide">
            <img  src="{{ asset('images/banner/'.$banner->thumbnail) }}"
            alt="{{ $banner->name }}" class="w-full">
          </div>
          <!-- Slide 2 -->

          @endforeach
        </div>
        <!-- Navigation Buttons -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </div>
