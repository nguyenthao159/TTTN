<x-layout-site>
    <x-slot:title>
        Đặt hàng thành công
    </x-slot:title>

    <div class="min-h-screen bg-gray-100 py-12">
        <div class="container mx-auto px-4 md:px-6">
            <!-- Breadcrumb -->
            <nav class="flex mb-8" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <a href="{{ route('frontend.home') }}"
                            class="text-gray-600 hover:text-pink-500 transition-colors">
                            Trang chủ
                        </a>
                    </li>
                    <li>
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                        </svg>
                    </li>
                    <li>
                        <span class="text-gray-800 font-medium">Đặt hàng thành công</span>
                    </li>
                </ol>
            </nav>

            <!-- Thank You Card -->
            <div class="max-w-2xl mx-auto">
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center transform transition-all duration-500 hover:shadow-xl">
                    <!-- Success Icon with Animation -->
                    <div class="mb-8 relative">
                        <div class="absolute inset-0 animate-ping bg-pink-100 rounded-full opacity-25"></div>
                        <div class="relative">
                            <svg class="w-24 h-24 mx-auto text-pink-500 animate-bounce" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Success Message -->
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">
                        Cảm ơn bạn đã đặt hàng!
                    </h2>
                    <div class="space-y-4 mb-8">
                        <p class="text-lg text-gray-600">
                            Đơn hàng của bạn đã được xác nhận thành công.
                        </p>
                        <p class="text-gray-500">
                            Chúng tôi sẽ xử lý đơn hàng và giao hàng trong thời gian sớm nhất.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('frontend.home') }}"
                            class="inline-flex items-center justify-center px-6 py-3 bg-pink-500 text-white font-semibold rounded-lg hover:bg-pink-600 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            Tiếp tục mua sắm
                        </a>
                        <a href="{{ route('site.order') }}"
                            class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Xem đơn hàng
                        </a>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Thông tin hữu ích</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-800">Thời gian giao hàng</h4>
                                <p class="text-sm text-gray-500">2-3 ngày làm việc trong khu vực nội thành</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-800">Hỗ trợ khách hàng</h4>
                                <p class="text-sm text-gray-500">Hotline: 1800-1234 (8:00 - 22:00)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-site>