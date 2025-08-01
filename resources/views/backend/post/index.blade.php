<x-layout-admin>
    <x-slot:title>
        Quản lý bài viết
    </x-slot:title>
    <div class="container mx-auto my-5">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold mb-4">Danh sách bài viết</h1>
            <div class="flex space-x-4">
                <a href="{{ route('admin.post.create') }}"
                    class="px-4 py-2 font-medium text-white bg-blue-600 rounded-md hover:bg-blue-500 focus:outline-none focus:shadow-outline-green active:bg-green-600 transition duration-150 ease-in-out">
                    <i class="fas fa-plus"></i> Thêm mới
                </a>
                <a href="{{ route('admin.post.trash') }}"
                    class="px-4 py-2 font-medium text-white bg-red-600 rounded-md hover:bg-red-500 focus:outline-none focus:shadow-outline-gray active:bg-gray-600 transition duration-150 ease-in-out">
                    <i class="fas fa-trash"></i> Thùng rác
                </a>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hình ảnh</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tiêu đề</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Chủ đề</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($posts as $post)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $post->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($post->thumbnail)
                                    <img src="{{ asset('images/post/' . $post->thumbnail) }}"
                                        alt="{{ $post->title }}" class="w-16 h-16 object-cover rounded">
                                @else
                                    <span class="text-gray-400">No image</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $post->title }}</div>
                                <div class="text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($post->description, 50) }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                {{ $post->topic->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex items-center">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer"
                                                onchange="window.location.href='{{ route('admin.post.status', ['post' => $post->id, 'id' => $post->id]) }}'"
                                                {{ $post->status == 1 ? 'checked' : '' }}>
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                            <span class="ml-3 text-sm font-medium text-gray-700">
                                                {{ $post->status == 1 ? 'Kích hoạt' : 'Vô hiệu' }}
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.post.show', $post->id) }}"
                                        class="text-blue-600 hover:text-blue-900" title="Chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.post.edit', $post->id) }}"
                                        class="text-green-600 hover:text-green-900" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.post.status', $post->id) }}" class="btn btn-sm {{ $post->status == 1 ? 'btn-success' : 'btn-danger' }}">
                                        {{ $post->status == 1 ? 'Active' : 'Inactive' }}
                                    </a>
                                    <a href="{{ route('admin.post.delete', $post->id) }}" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</x-layout-admin>
