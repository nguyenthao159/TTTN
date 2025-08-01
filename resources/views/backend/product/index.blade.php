<x-layout-admin>
    <x-slot:title>
        Tất cả sản phẩm
    </x-slot:title>

    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Tất cả sản phẩm</h1>
            <div class="flex space-x-4">
                <a href="{{ route('admin.product.create') }}"
                    class="px-4 py-2 font-medium text-white bg-blue-600 rounded-md hover:bg-blue-500 focus:outline-none focus:shadow-outline-blue active:bg-blue-600 transition duration-150 ease-in-out">
                    <i class="fas fa-plus"></i> Thêm mới
                </a>
                <a href="{{ route('admin.product.trash') }}"
                    class="px-4 py-2 font-medium text-white bg-red-600 rounded-md hover:bg-red-500 focus:outline-none focus:shadow-outline-red active:bg-red-600 transition duration-150 ease-in-out">
                    <i class="fas fa-trash"></i> Thùng rác
                </a>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-4">
                <div class="mb-4">
                    <form action="" method="GET" class="flex justify-end">
                        <div class="relative">
                            <input type="text" name="search"
                                class="w-64 rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                placeholder="Tìm kiếm...">
                            <button type="submit" class="absolute right-0 top-0 mt-2 mr-2">
                                <i class="fas fa-search text-gray-400"></i>
                            </button>
                        </div>
                    </form>
                </div>

                @includeIf('backend.message_alert')

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox"
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Hình ảnh</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tên sản phẩm</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Danh mục</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Thương hiệu</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Giá</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ngày tạo</th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Thao tác</th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ID</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <input type="checkbox"
                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($product->thumbnail)
                                            <img src="{{ asset('images/product/' . $product->thumbnail) }}"
                                                class="w-16 h-16 object-cover rounded" alt="{{$product->name}}">
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $product->category->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $product->brand->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        @if($product->price_sale > 0)
                                            <del class="text-gray-500">{{ number_format($product->price_buy) }}đ</del>
                                            <div class="text-red-600">{{ number_format($product->price_sale) }}đ</div>
                                        @else
                                            <div class="text-gray-900">{{ number_format($product->price_buy) }}đ</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $product->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="{{ route('admin.product.show', $product->id) }}"
                                                class="text-blue-600 hover:text-blue-900" title="Chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.product.edit', $product->id) }}"
                                                class="text-green-600 hover:text-green-900" title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.product.status', $product->id) }}"
                                                class="text-{{ $product->status == 1 ? 'green' : 'red' }}-600 hover:text-{{ $product->status == 1 ? 'green' : 'red' }}-900"
                                                title="{{ $product->status == 1 ? 'Đang kích hoạt' : 'Đã vô hiệu' }}">
                                                <i class="fas fa-toggle-{{ $product->status == 1 ? 'on' : 'off' }}"></i>
                                            </a>
                                            <a href="{{ route('admin.product.delete', $product->id) }}"
                                                class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')"
                                                title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                        {{ $product->id }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-layout-admin>
