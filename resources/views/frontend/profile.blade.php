<x-layout-site>
    <x-slot:title>
        Hồ Sơ Cá Nhân
    </x-slot:title>

    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-white to-purple-50">
        <!-- Hero Section -->
        <div class="relative bg-gradient-to-r from-pink-400 via-pink-300 to-pink-200 text-white py-16">
            <div class="absolute inset-0 bg-black opacity-20"></div>
            <div class="container mx-auto px-6 relative z-10">
                <nav class="flex mb-8" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-pink-100">
                        <li>
                            <a href="{{ route('frontend.home') }}" class="hover:text-white transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                </svg>
                                Trang chủ
                            </a>
                        </li>
                        <li>
                            <svg class="w-4 h-4 text-pink-300" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </li>
                        <li>
                            <span class="font-medium">Hồ sơ cá nhân</span>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Hồ Sơ Cá Nhân</h1>
                <p class="text-xl text-pink-100">Quản lý thông tin và phong cách của bạn</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container mx-auto px-6 py-12">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Profile Image Section -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-xl p-8 text-center sticky top-8">
                            <div class="relative inline-block mb-6">
                                @if ($user->thumbnail)
                                    <img src="{{ asset('images/user/' . $user->thumbnail) }}"
                                         alt="Profile Picture"
                                         class="w-48 h-48 rounded-full object-cover border-4 border-gradient-to-r from-pink-400 to-pink-300 shadow-lg">
                                @else
                                    <div class="w-48 h-48 rounded-full bg-gradient-to-r from-pink-400 to-pink-300 flex items-center justify-center text-white text-4xl font-bold shadow-lg">
                                        {{ strtoupper(substr($user->fullname, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="absolute bottom-2 right-2 bg-green-500 w-6 h-6 rounded-full border-2 border-white"></div>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $user->fullname }}</h2>
                            <p class="text-gray-600 mb-6">Fashion Enthusiast</p>

                            <!-- Social Stats -->
                            <div class="grid grid-cols-3 gap-4 mb-6">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-pink-600">25</div>
                                    <div class="text-sm text-gray-600">Đơn hàng</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-purple-600">12</div>
                                    <div class="text-sm text-gray-600">Yêu thích</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-indigo-600">8</div>
                                    <div class="text-sm text-gray-600">Đánh giá</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Information -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                            <!-- Header -->
                            <div class="bg-gradient-to-r from-pink-400 to-pink-300 p-6">
                                <h3 class="text-2xl font-bold text-white flex items-center">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Thông Tin Cá Nhân
                                </h3>
                            </div>

                            <!-- Content -->
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                    <!-- Full Name -->
                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            Họ và Tên
                                        </label>
                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-pink-400 group-hover:bg-pink-50 transition-colors">
                                            <span class="text-gray-800 font-medium">{{ $user->fullname }}</span>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            Email
                                        </label>
                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-purple-400 group-hover:bg-purple-50 transition-colors">
                                            <span class="text-gray-800 font-medium">{{ $user->email }}</span>
                                        </div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                            </svg>
                                            Giới Tính
                                        </label>
                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-indigo-400 group-hover:bg-indigo-50 transition-colors">
                                            <span class="text-gray-800 font-medium">{{ ucfirst($user->gender) }}</span>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="group">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            Số Điện Thoại
                                        </label>
                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-green-400 group-hover:bg-green-50 transition-colors">
                                            <span class="text-gray-800 font-medium">{{ $user->phone ?? 'Chưa cập nhật số điện thoại' }}</span>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="group md:col-span-2">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            Địa Chỉ
                                        </label>
                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-red-400 group-hover:bg-red-50 transition-colors">
                                            <span class="text-gray-800 font-medium">{{ $user->address ?? 'Chưa cập nhật địa chỉ' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-8 border-t border-gray-200">
                                    <a href="{{ route('frontend.profile.edit') }}"
                                        class="flex-1 flex items-center justify-center gap-3 px-6 py-4 bg-gradient-to-r from-pink-400 to-pink-300 text-white font-semibold rounded-xl shadow-lg hover:from-pink-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Chỉnh Sửa Hồ Sơ
                                    </a>
                                    <a href="{{ route('site.order') }}"
                                        class="flex-1 flex items-center justify-center gap-3 px-6 py-4 bg-white border-2 border-pink-500 text-pink-600 font-semibold rounded-xl shadow-lg hover:bg-pink-50 transform hover:scale-105 transition-all duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        Đơn Hàng Của Tôi
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Fashion Preferences Section -->
                        <div class="bg-white rounded-2xl shadow-xl mt-8 overflow-hidden">
                            <div class="bg-gradient-to-r from-pink-500 to-pink-400 p-6">
                                <h3 class="text-2xl font-bold text-white flex items-center">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    Sở Thích Thời Trang
                                </h3>
                            </div>
                            <div class="p-8">
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div class="text-center p-4 bg-pink-50 rounded-lg">
                                        <div class="text-2xl mb-2">👗</div>
                                        <div class="text-sm font-semibold text-gray-700">Váy đầm</div>
                                    </div>
                                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                                        <div class="text-2xl mb-2">👚</div>
                                        <div class="text-sm font-semibold text-gray-700">Áo sơ mi</div>
                                    </div>
                                    <div class="text-center p-4 bg-indigo-50 rounded-lg">
                                        <div class="text-2xl mb-2">👖</div>
                                        <div class="text-sm font-semibold text-gray-700">Quần jeans</div>
                                    </div>
                                    <div class="text-center p-4 bg-pink-50 rounded-lg">
                                        <div class="text-2xl mb-2">👠</div>
                                        <div class="text-sm font-semibold text-gray-700">Giày cao gót</div>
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
