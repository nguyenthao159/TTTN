<div class="bg-white py-8">
    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-6">
      <!-- Contact Information -->
      <div class="text-center md:text-left">
        <img src="{{ asset('images/product/Logo_-removebg-preview.png') }}" alt="Nhanh Organic Logo" class="h-20 mx-auto md:mx-0">
        <ul class="mt-4 space-y-2 text-gray-600">
          <li>
            <span class="font-semibold">📍</span> Thủ Đức, Thành Phố Hồ Chí Minh
          </li>
          <li>
            <span class="font-semibold">📞</span> 1900.2812
          </li>
          <li>
            <span class="font-semibold">📧</span> nguyenthaoken159@gmail.com
          </li>
        </ul>
      </div>

      <!-- Quick Links Columns -->
      <div class="text-center md:text-left">
        <h3 class="text-lg font-semibold text-gray-800">Cẩm Nang Sử Dụng</h3>
        <ul class="mt-4 space-y-2 text-gray-600">
            @foreach ($menus as $item)
            <li class="group">
                <a
                    class="text-white block px-3 py-3"
                    href="{{ url($item->link) }}"
                >
                    {{ $item->name }}
                </a>
            </li>
        @endforeach
        </ul>
      </div>

      <div class="text-center md:text-left">
        <h3 class="text-lg font-semibold text-gray-800">Chính Sách</h3>
        <ul class="mt-4 space-y-2 text-gray-600">
            @foreach ($menus as $item)
            <li class="group">
                <a
                    class="text-white block px-3 py-3"
                    href="{{ url($item->link) }}"
                >
                    {{ $item->name }}
                </a>
            </li>
        @endforeach
        </ul>
      </div>

      <div class="text-center md:text-left">
        <h3 class="text-lg font-semibold text-gray-800">Dịch Vụ</h3>
        <ul class="mt-4 space-y-2 text-gray-600">
            @foreach ($menus as $item)
            <li class="group">
                <a
                    class="text-white block px-3 py-3"
                    href="{{ url($item->link) }}"
                >
                    {{ $item->name }}
                </a>
            </li>
        @endforeach
        </ul>
      </div>
    </div>
  </div>
