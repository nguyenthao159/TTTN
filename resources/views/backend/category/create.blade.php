<x-layout-admin>
    <x-slot:title>
        Tạo Danh Mục
    </x-slot:title>

    <div class="container mx-auto mt-4">
        <h1 class="text-xl font-bold mb-4">Tạo Danh Mục</h1>

        <!-- Form tạo danh mục -->
        <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf

            <!-- Tên danh mục -->
            <div class="mb-2">
                <label for="name" class="block font-medium">Tên Danh Mục</label>
                <input type="text" id="name" class="w-full border rounded p-2" name="name" value="{{ old('name') }}"
                    placeholder="Nhập tên danh mục">

                @if ($errors->has('name'))
                    <div class="text-red-500 text-sm mt-1">{{ $errors->first('name') }}</div>
                @endif
            </div>

            <!-- Danh mục cha -->
            <div class="mb-2">
                <label for="parent_id" class="block font-medium">Danh Mục Cha</label>
                <select id="parent_id" name="parent_id" class="w-full border rounded p-2">
                    <option value="">Chọn danh mục cha (nếu có)</option>
                    @foreach ($categorys as $category)
                        <option value="{{ $category->id }}" {{ old('parent_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @if ($errors->has('parent_id'))
                    <div class="text-red-500 text-sm mt-1">{{ $errors->first('parent_id') }}</div>
                @endif
            </div>

            <!-- Hình ảnh -->
            <div class="mb-2">
                <label for="thumbnail" class="block font-medium">Hình Ảnh</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="w-full border rounded p-2">

                @if ($errors->has('thumbnail'))
                    <div class="text-red-500 text-sm mt-1">{{ $errors->first('thumbnail') }}</div>
                @endif
            </div>

            <!-- Mô tả -->
            <div class="mb-2">
                <label for="description" class="block font-medium">Mô Tả</label>
                <textarea id="description" name="description" rows="4" class="w-full border rounded p-2"
                    placeholder="Nhập mô tả">{{ old('description') }}</textarea>
            </div>

            <!-- Thứ tự sắp xếp -->
            <div class="mb-2">
                <label for="sort_order" class="block font-medium">Thứ Tự Sắp Xếp</label>
                <input type="number" id="sort_order" name="sort_order" class="w-full border rounded p-2"
                    value="{{ old('sort_order', 1) }}" placeholder="Nhập thứ tự sắp xếp">
            </div>

            <!-- Trạng thái -->
            <div class="mb-2">
                <label for="status" class="block font-medium">Trạng Thái</label>
                <select id="status" name="status" class="w-full border rounded p-2">
                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Kích Hoạt</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Không Kích Hoạt</option>
                </select>
            </div>

            <!-- Nút gửi -->
            <div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Lưu
                </button>
            </div>
        </form>
        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</x-layout-admin>
