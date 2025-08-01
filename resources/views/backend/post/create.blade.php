<x-layout-admin>
    <x-slot:title>
        Tạo Bài Viết
    </x-slot:title>

    @push('styles')
        <style>
            .ck-editor__editable {
                min-height: 300px;
            }
        </style>
    @endpush

    <div class="container mx-auto mt-4">
        <h1 class="text-xl font-bold mb-4">Tạo Bài Viết</h1>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Form tạo bài viết -->
        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Tiêu đề -->
            <div class="mb-2">
                <label for="title" class="block font-medium">Tiêu Đề <span class="text-red-500">*</span></label>
                <input type="text" id="title" class="w-full border rounded p-2 @error('title') border-red-500 @enderror"
                    name="title" value="{{ old('title') }}" required placeholder="Nhập tiêu đề bài viết">

                @error('title')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Chủ đề -->
            <div class="mb-2">
                <label for="topic_id" class="block font-medium">Chủ Đề <span class="text-red-500">*</span></label>
                <select id="topic_id" name="topic_id"
                    class="w-full border rounded p-2 @error('topic_id') border-red-500 @enderror" required>
                    <option value="">Chọn chủ đề</option>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic->id }}" {{ old('topic_id') == $topic->id ? 'selected' : '' }}>
                            {{ $topic->name }}
                        </option>
                    @endforeach
                </select>

                @error('topic_id')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Type -->
            <div class="mb-2">
                <label for="type" class="block font-medium">Loại Bài Viết <span class="text-red-500">*</span></label>
                <select id="type" name="type" class="w-full border rounded p-2 @error('type') border-red-500 @enderror"
                    required>
                    <option value="post" {{ old('type', 'post') == 'post' ? 'selected' : '' }}>Bài Viết</option>
                    <option value="page" {{ old('type', 'post') == 'page' ? 'selected' : '' }}>Trang</option>
                </select>
                @error('type')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nội dung -->
            <div class="mb-2">
                <label for="content" class="block font-medium">Nội Dung <span class="text-red-500">*</span></label>
                <textarea id="content" name="content"
                    class="w-full border rounded p-2 @error('content') border-red-500 @enderror"
                    required>{{ old('content') }}</textarea>

                @error('content')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mô tả -->
            <div class="mb-2">
                <label for="description" class="block font-medium">Mô Tả</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full border rounded p-2 @error('description') border-red-500 @enderror"
                    placeholder="Nhập mô tả ngắn cho bài viết">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Hình ảnh -->
            <div class="mb-2">
                <label for="thumbnail" class="block font-medium">Hình Ảnh <span class="text-red-500">*</span></label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" required
                    class="w-full border rounded p-2 @error('thumbnail') border-red-500 @enderror">

                @error('thumbnail')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Trạng thái -->
            <div class="mb-2">
                <label for="status" class="block font-medium">Trạng Thái</label>
                <select id="status" name="status"
                    class="w-full border rounded p-2 @error('status') border-red-500 @enderror">
                    <option value="1" {{ old('status', '1') == 1 ? 'selected' : '' }}>Kích Hoạt</option>
                    <option value="0" {{ old('status', '1') == 0 ? 'selected' : '' }}>Không Kích Hoạt</option>
                </select>
                @error('status')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nút gửi -->
            <div class="flex items-center justify-between">
                <button type="submit"
                    class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                    Lưu
                </button>
                <a href="{{ route('post.index') }}" class="text-gray-600 hover:text-gray-800">
                    Quay lại
                </a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
        <script>
            ClassicEditor
                .create(document.querySelector('#content'))
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush
</x-layout-admin>