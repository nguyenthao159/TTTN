<x-layout-admin>
    <x-slot:title>
        Create Banner
    </x-slot:title>

    <div class="container mx-auto mt-4">
        <h1 class="text-xl font-bold mb-4">Tạo Banner</h1>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Form tạo banner -->
        <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="mb-2">
                <label for="name" class="block font-medium">Tên Banner</label>
                <input type="text" id="name" class="w-full border rounded p-2" name="name" value="{{ old('name') }}"
                    placeholder="Nhập tên banner">

                @error('name')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Hình ảnh -->
            <div class="mb-2">
                <label for="thumbnail" class="block font-medium">Hình Ảnh</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                    class="w-full border rounded p-2 {{ $errors->has('thumbnail') ? 'border-red-500' : '' }}">

                @error('thumbnail')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Vị trí -->
            <div class="mb-2">
                <label for="position" class="block font-medium">Vị Trí</label>
                <select id="position" name="position" class="w-full border rounded p-2">
                    <option value="">Chọn vị trí</option>
                    <option value="slideshow" {{ old('position') == 'slideshow' ? 'selected' : '' }}>Slideshow</option>
                    <option value="ads" {{ old('position') == 'ads' ? 'selected' : '' }}>Ads</option>
                </select>

                @error('position')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mô tả -->
            <div class="mb-2">
                <label for="description" class="block font-medium">Mô Tả</label>
                <textarea id="description" name="description" rows="4" class="w-full border rounded p-2"
                    placeholder="Nhập mô tả">{{ old('description') }}</textarea>

                @error('description')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Thứ tự sắp xếp -->
            <div class="mb-2">
                <label for="sort_order" class="block font-medium">Thứ Tự Sắp Xếp</label>
                <input type="number" id="sort_order" name="sort_order" class="w-full border rounded p-2"
                    value="{{ old('sort_order', 1) }}" placeholder="Nhập thứ tự sắp xếp">

                @error('sort_order')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Trạng thái -->
            <div class="mb-2">
                <label for="status" class="block font-medium">Trạng Thái</label>
                <select id="status" name="status" class="w-full border rounded p-2">
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Kích Hoạt</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Không Kích Hoạt</option>
                </select>

                @error('status')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nút gửi -->
            <div class="flex space-x-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                    Lưu Banner
                </button>
                <a href="{{ route('admin.banner.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
                    Quay Lại
                </a>
            </div>
        </form>
    </div>
</x-layout-admin>
