<x-layout-admin>
    <x-slot:title>
        Chỉnh sửa sản phẩm
    </x-slot:title>

    <div class="container mx-auto mt-4">
        <h1 class="text-xl font-bold mb-4">Chỉnh sửa sản phẩm</h1>

        <!-- Form chỉnh sửa sản phẩm -->
        <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Danh mục -->
            <div>
                <label for="category_id" class="block font-medium">Danh Mục</label>
                <select id="category_id" name="category_id" class="w-full border rounded p-2" required>
                    <option value="">Chọn danh mục</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                <label for="brand_id" class="block font-medium">Thương Hiệu</label>
                <select id="brand_id" name="brand_id" class="w-full border rounded p-2" required>
                    <option value="">Chọn thương hiệu</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
                @error('brand_id')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tên sản phẩm -->
            <div>
                <label for="name" class="block font-medium">Tên Sản Phẩm</label>
                <input type="text" id="name" name="name" class="w-full border rounded p-2"
                    value="{{ old('name', $product->name) }}" placeholder="Nhập tên sản phẩm" required>
                @error('name')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nội dung -->
            <div>
                <label for="content" class="block font-medium">Nội Dung</label>
                <textarea id="content" name="content" rows="4" class="w-full border rounded p-2"
                    placeholder="Nhập mô tả chi tiết sản phẩm">{{ old('content', $product->content) }}</textarea>
                @error('content')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mô tả ngắn -->
            <div>
                <label for="description" class="block font-medium">Mô Tả Ngắn</label>
                <textarea id="description" name="description" rows="4" class="w-full border rounded p-2"
                    placeholder="Nhập mô tả ngắn cho sản phẩm">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Giá bán -->
            <div>
                <label for="price_buy" class="block font-medium">Giá bán</label>
                <input type="number" id="price_buy" name="price_buy" class="w-full border rounded p-2"
                    value="{{ old('price_buy', $product->price_buy) }}" placeholder="Nhập giá bán sản phẩm" required>
                @error('price_buy')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Giá khuyến mãi -->
            <div>
                <label for="price_sale" class="block font-medium">Giá khuyến mãi</label>
                <input type="number" id="price_sale" name="price_sale" class="w-full border rounded p-2"
                    value="{{ old('price_sale', $product->price_sale) }}" placeholder="Nhập giá khuyến mãi">
                @error('price_sale')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Số lượng -->
            <div>
                <label for="qty" class="block font-medium">Số Lượng</label>
                <input type="number" id="qty" name="qty" class="w-full border rounded p-2"
                    value="{{ old('qty', $product->qty) }}" placeholder="Nhập số lượng sản phẩm" required>
                @error('qty')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Hình ảnh -->
            <div class="mb-2">
                <label for="thumbnail" class="block font-medium">Hình Ảnh</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                    class="w-full border rounded p-2 {{ $errors->has('thumbnail') ? 'border-red-500' : '' }}">

                @if ($errors->has('thumbnail'))
                    <div class="text-red-500 text-sm mt-1">{{ $errors->first('thumbnail') }}</div>
                @endif

                <!-- Hiển thị hình ảnh hiện tại nếu có -->
                @if ($product->thumbnail)
                    <div class="mt-2">
                        <img src="{{ asset('images/product/' . $product->thumbnail) }}" alt="Thumbnail"
                            class="w-32 h-32 object-cover border rounded">
                        <p class="text-sm mt-2">Hình ảnh hiện tại</p>
                    </div>
                @endif
            </div>

            <!-- Trạng thái -->
            <div>
                <label for="status" class="block font-medium">Trạng Thái</label>
                <select id="status" name="status" class="w-full border rounded p-2" required>
                    <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Kích Hoạt
                    </option>
                    <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Không Kích Hoạt
                    </option>
                </select>
                @error('status')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nút gửi -->
            <div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Cập nhật sản phẩm
                </button>
            </div>
        </form>
        <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</x-layout-admin>
