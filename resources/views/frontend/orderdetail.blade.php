<x-layout-site>
    <x-slot:title>Chi Tiết Đơn Hàng #{{ $order->id }}</x-slot:title>

    <div class="min-h-screen bg-gradient-to-b from-pink-50 to-white py-8">
        <!-- Main Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('frontend.home') }}"
                            class="text-gray-600 hover:text-pink-600 transition-colors duration-200 inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                            </svg>
                            Trang chủ
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-gray-800 ml-1 md:ml-2 font-medium">Chi tiết đơn hàng</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Order Status Banner -->
            <div class="bg-white rounded-xl shadow-sm mb-8 p-6 transform transition-all duration-300 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="{{ $order->status == 1 ? 'bg-green-100' : 'bg-yellow-100' }} rounded-full p-3">
                            <svg class="h-8 w-8 {{ $order->status == 1 ? 'text-green-600' : 'text-yellow-600' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($order->status == 1)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                @endif
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Đơn hàng #{{ $order->id }}</h1>
                            <p class="text-sm text-gray-500 mt-1">Trạng thái:
                                <span
                                    class="font-medium {{ $order->status == 1 ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $order->status == 1 ? 'Đã giao hàng' : 'Đang xử lý' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('site.order') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:border-pink-300 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <svg class="h-5 w-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Quay lại
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Customer Information -->
                <div class="lg:col-span-1">
                    <div
                        class="bg-white rounded-xl shadow-sm overflow-hidden transform transition-all duration-300 hover:shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-white">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="h-5 w-5 mr-2 text-pink-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Thông tin khách hàng
                            </h3>
                        </div>
                        <div class="px-6 py-4">
                            <dl class="space-y-4">
                                <div class="flex items-center">
                                    <dt class="text-sm font-medium text-gray-500 w-1/3">Họ tên:</dt>
                                    <dd class="text-sm text-gray-900 font-medium">{{ $order->name }}</dd>
                                </div>
                                <div class="flex items-center">
                                    <dt class="text-sm font-medium text-gray-500 w-1/3">Email:</dt>
                                    <dd class="text-sm text-gray-900">{{ $order->email }}</dd>
                                </div>
                                <div class="flex items-center">
                                    <dt class="text-sm font-medium text-gray-500 w-1/3">Điện thoại:</dt>
                                    <dd class="text-sm text-gray-900">{{ $order->phone }}</dd>
                                </div>
                                <div class="flex items-start">
                                    <dt class="text-sm font-medium text-gray-500 w-1/3">Địa chỉ:</dt>
                                    <dd class="text-sm text-gray-900">{{ $order->address }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="lg:col-span-2">
                    <div
                        class="bg-white rounded-xl shadow-sm overflow-hidden transform transition-all duration-300 hover:shadow-md">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-pink-50 to-white">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="h-5 w-5 mr-2 text-pink-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Chi tiết sản phẩm
                            </h3>
                        </div>
                        <div class="px-6 py-4">
                            <div class="space-y-4">
                                @foreach ($order->orderDetails as $detail)
                                    <div
                                        class="bg-gray-50 rounded-xl p-4 transform transition-all duration-200 hover:shadow-sm">
                                        <div class="sm:flex sm:items-center sm:justify-between">
                                            <div class="sm:flex sm:items-center">
                                                <div class="flex-shrink-0">
                                                    <img class="h-24 w-24 object-cover rounded-lg shadow-sm transform transition-transform duration-200 hover:scale-105"
                                                        src="{{ asset('images/product/' . $detail->product->thumbnail) }}"
                                                        alt="{{ $detail->product->name }}">
                                                </div>
                                                <div class="mt-4 sm:mt-0 sm:ml-6">
                                                    <h4
                                                        class="text-base font-medium text-gray-900 hover:text-pink-600 transition-colors duration-200">
                                                        {{ $detail->product->name }}
                                                    </h4>
                                                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                                                        <span class="flex items-center">
                                                            <svg class="h-4 w-4 mr-1 text-gray-400" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                                            </svg>
                                                            Số lượng: {{ $detail->qty }}
                                                        </span>
                                                        <span>•</span>
                                                        <span>Đơn giá: {{ number_format($detail->price, 0, ',', '.') }}
                                                            VNĐ</span>
                                                    </div>
                                                    @if ($detail->discount > 0)
                                                        <div class="mt-2 flex items-center text-sm text-pink-600">
                                                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Giảm giá: -{{ number_format($detail->discount, 0, ',', '.') }} VNĐ
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="mt-4 sm:mt-0">
                                                <p class="text-base font-bold text-pink-600">
                                                    {{ number_format($detail->amount, 0, ',', '.') }} VNĐ
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Order Summary -->
                            <div class="mt-8 border-t border-gray-200 pt-8">
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <dt class="text-base font-medium text-gray-900">Tổng tiền hàng</dt>
                                        <dd class="text-base font-medium text-gray-900">
                                            {{ number_format($order->orderDetails->sum('amount'), 0, ',', '.') }} VNĐ
                                        </dd>
                                    </div>
                                    <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                                        <dt class="text-lg font-bold text-gray-900">Tổng thanh toán</dt>
                                        <dd class="text-lg font-bold text-pink-600">
                                            {{ number_format($order->orderDetails->sum('amount'), 0, ',', '.') }} VNĐ
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-site>