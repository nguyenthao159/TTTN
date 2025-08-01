<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <!-- Top Header -->
        <div class="flex items-center justify-between space-x-8">
            <!-- Logo -->
            <div class="w-40 ">
                <a href="{{ route('frontend.home') }}"
                    class="block transform transition-transform duration-200 hover:scale-105">
                    <img src="{{ asset('images/product/Logo_-removebg-preview.png') }}" alt="Nhanh Organic Logo"
                        class="w-full h-auto">
                </a>
            </div>

            <!-- Main Navigation -->
            <nav class="bg-pink-200 rounded-lg shadow-md flex-1 max-w-2xl">
                <div class="flex justify-center space-x-8 px-6 py-3">
                    <a href="{{ route('frontend.home') }}"
                        class="text-white hover:text-pink-400 transition-colors duration-200 font-medium text-lg flex items-center space-x-1 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Trang chủ</span>
                    </a>
                    <a href="{{ route('frontend.product') }}"
                        class="text-white hover:text-pink-400 transition-colors duration-200 font-medium text-lg flex items-center space-x-1 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span>Sản phẩm</span>
                    </a>
                    <a href="{{ route('frontend.post') }}"
                        class="text-white hover:text-pink-400 transition-colors duration-200 font-medium text-lg flex items-center space-x-1 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 002 2h9.5a2 2 0 002-2z" />
                        </svg>
                        <span>Tin tức</span>
                    </a>
                    <a href="{{ route('frontend.contact') }}"
                        class="text-white hover:text-pink-400 transition-colors duration-200 font-medium text-lg flex items-center space-x-1 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Liên hệ</span>
                    </a>
                </div>
            </nav>


            <!-- Search Bar -->
            <div class="w-72">
                <form action="{{ route('frontend.search') }}" method="GET" class="relative">
                    <input type="text" name="query" placeholder="Tìm kiếm sản phẩm..."
                        class="w-full px-4 py-2 pr-10 border-2 border-pink-200 rounded-lg focus:outline-none focus:border-pink-500 transition-colors duration-200">
                    <button type="submit"
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 text-pink-500 hover:text-pink-600 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            <!-- User Actions -->
            <div class="flex items-center space-x-6">
                @auth
                    <div class="flex items-center space-x-2 group">
                        <div class="relative">
                            <div
                                class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center text-pink-500 group-hover:bg-pink-200 transition-colors duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <a href="{{ route('frontend.profile') }}"
                                class="text-sm font-medium text-gray-700 group-hover:text-pink-600 transition-colors duration-200">
                                {{ Auth::user()->fullname }}
                            </a>
                            <form action="{{ route('frontend.logout') }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit"
                                    class="text-xs text-gray-500 hover:text-pink-600 transition-colors duration-200">
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('frontend.login') }}"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-pink-600 rounded-lg hover:bg-pink-700 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Đăng nhập
                    </a>
                @endauth

                <!-- Cart -->
                <a href="{{ route('frontend.cart') }}"
                    class="relative p-2 text-gray-600 hover:text-pink-600 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if (session()->has('cart') && is_array(session('cart')) && count(session('cart')) > 0)
                        <span
                            class="absolute -top-1 -right-1 flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-pink-500 rounded-full">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</header>
