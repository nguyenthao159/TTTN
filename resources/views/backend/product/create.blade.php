<x-layout-admin>
    <x-slot:title>
        Thêm sản phẩm mới
    </x-slot:title>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">
    @endpush

    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Thêm sản phẩm mới</h1>
            <a href="{{ route('admin.product.index') }}"
                class="px-4 py-2 font-medium text-white bg-blue-600 rounded-md hover:bg-blue-500 focus:outline-none focus:shadow-outline-blue active:bg-blue-600 transition duration-150 ease-in-out">
                <i class="fas fa-arrow-left"></i> Quay về danh sách
            </a>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-md">
            <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2 space-y-4">
                        <!-- Tên sản phẩm -->
                        <div>
                            <label for="name" class="block font-medium">Tên sản phẩm <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name"
                                class="w-full border rounded p-2 @error('name') border-red-500 @enderror"
                                value="{{ old('name') }}" placeholder="Nhập tên sản phẩm">
                            @error('name')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Chi tiết -->
                        <div>
                            <label for="detail" class="block font-medium">Chi tiết sản phẩm <span
                                    class="text-red-500">*</span></label>
                            <textarea id="detail" name="detail" rows="5"
                                class="w-full border rounded p-2 @error('detail') border-red-500 @enderror">{{ old('detail') }}</textarea>
                            @error('detail')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mô tả -->
                        <div>
                            <label for="description" class="block font-medium">Mô tả ngắn</label>
                            <textarea id="description" name="description" rows="3"
                                class="w-full border rounded p-2 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Danh mục -->
                        <div>
                            <label for="category_id" class="block font-medium">Danh mục <span
                                    class="text-red-500">*</span></label>
                            <select id="category_id" name="category_id"
                                class="w-full border rounded p-2 @error('category_id') border-red-500 @enderror">
                                <option value="">Chọn danh mục</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Thương hiệu -->
                        <div>
                            <label for="brand_id" class="block font-medium">Thương hiệu <span
                                    class="text-red-500">*</span></label>
                            <select id="brand_id" name="brand_id"
                                class="w-full border rounded p-2 @error('brand_id') border-red-500 @enderror">
                                <option value="">Chọn thương hiệu</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Giá -->
                        <div>
                            <label for="price" class="block font-medium">Giá <span class="text-red-500">*</span></label>
                            <input type="number" id="price" name="price"
                                class="w-full border rounded p-2 @error('price') border-red-500 @enderror"
                                value="{{ old('price') }}" min="0" step="1000">
                            @error('price')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Giá khuyến mãi -->
                        <div>
                            <label for="price_sale" class="block font-medium">Giá khuyến mãi</label>
                            <input type="number" id="price_sale" name="price_sale"
                                class="w-full border rounded p-2 @error('price_sale') border-red-500 @enderror"
                                value="{{ old('price_sale') }}" min="0" step="1000">
                            @error('price_sale')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Số lượng -->
                        <div>
                            <label for="qty" class="block font-medium">Số lượng <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="qty" name="qty"
                                class="w-full border rounded p-2 @error('qty') border-red-500 @enderror"
                                value="{{ old('qty', 0) }}" min="0">
                            @error('qty')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Hình ảnh -->
                        <div>
                            <label for="thumbnail" class="block font-medium">Hình ảnh <span
                                    class="text-red-500">*</span></label>
                            <input type="file" id="thumbnail" name="thumbnail"
                                class="w-full border rounded p-2 @error('thumbnail') border-red-500 @enderror">
                            @error('thumbnail')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Trạng thái -->
                        <div>
                            <label for="status" class="block font-medium">Trạng thái</label>
                            <select id="status" name="status" class="w-full border rounded p-2">
                                <option value="1" {{ old('status', '1') == 1 ? 'selected' : '' }}>Xuất bản</option>
                                <option value="0" {{ old('status', '1') == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Nút submit -->
                <div class="mt-6">
                    <button type="submit"
                        class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        <i class="fas fa-save"></i> Lưu
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
        <script>
            $(function () {
                $('#detail').summernote({
                    height: 300,
                    placeholder: 'Nhập chi tiết sản phẩm...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            });
        </script>
    @endpush
</x-layout-admin>