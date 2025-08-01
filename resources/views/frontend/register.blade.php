<x-layout-site>
    <x-slot:title>
        Đăng Ký
    </x-slot:title>

    <div class="container mx-auto items-center p-5">
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('frontend.home') }}" class="text-gray-600 hover:text-pink-600 transition-colors">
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
                    <span class="text-gray-800 font-medium">Đăng ký</span>
                </li>
            </ol>
        </nav>
    </div>

    <div class="container mx-auto bg-pink-50 text-gray-900 flex justify-center">
        <div class="container mx-auto sm:m-10 bg-white shadow sm:rounded-lg flex justify-center flex-1">
            <div class="lg:w-1/2 xl:w-5/12 p-6 sm:p-12">
                <div class="mt-12 flex flex-col items-center">
                    <h1 class="text-2xl font-bold text-center mb-6 text-pink-600">Đăng Ký Tài Khoản</h1>

                    <form action="{{ route('frontend.doRegister') }}" method="POST" enctype="multipart/form-data"
                          class="w-full space-y-6">
                        @csrf

                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700">Tên Đăng Nhập</label>
                            <input type="text" id="username" name="username"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   value="{{ old('username') }}">
                            @error('username')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fullname -->
                        <div>
                            <label for="fullname" class="block text-sm font-medium text-gray-700">Họ và Tên</label>
                            <input type="text" id="fullname" name="fullname"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   value="{{ old('fullname') }}">
                            @error('fullname')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700">Giới Tính</label>
                            <select id="gender" name="gender"
                                    class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                            @error('gender')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   value="{{ old('email') }}">
                            @error('email')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Số Điện Thoại</label>
                            <input type="text" id="phone" name="phone"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   value="{{ old('phone') }}">
                            @error('phone')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Địa Chỉ</label>
                            <input type="text" id="address" name="address"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                                   value="{{ old('address') }}">
                            @error('address')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Thumbnail -->
                        <div>
                            <label for="thumbnail" class="block text-sm font-medium text-gray-700">Ảnh Đại Diện</label>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
                            @error('thumbnail')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Mật Khẩu</label>
                            <input type="password" id="password" name="password"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
                            @error('password')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Xác Nhận Mật Khẩu</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
                        </div>

                        <!-- Submit -->
                        <div>
                            <button type="submit"
                                    class="w-full bg-pink-500 text-white py-2 rounded-lg hover:bg-pink-600 transition-all duration-300 ease-in-out font-semibold text-lg">
                                Đăng Ký
                            </button>
                        </div>
                    </form>

                    <a href="{{ route('frontend.login') }}"
                       class="inline-block mt-6 text-pink-700 hover:underline text-sm font-medium">
                        Đã có tài khoản? Đăng nhập
                    </a>
                </div>
            </div>

            <div class="flex-1 bg-white-100 text-center hidden lg:flex justify-center items-center">
                <div class="m-12 xl:m-16 w-full bg-contain bg-center bg-no-repeat">
                    <img src="{{ asset('images/product/Logo_-removebg-preview.png') }}" alt="logo" class="mx-auto">
                </div>
            </div>
        </div>
    </div>
</x-layout-site>
