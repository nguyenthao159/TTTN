<x-layout-admin>
    <x-slot:title>
        Show Product
    </x-slot:title>

    <x-slot:header>
    </x-slot:header>

    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold mb-4">Chi tiết sản phẩm</h1>
            <div class="flex space-x-4">
                <a href="{{ route('admin.product.index') }}" class="btn btn-primary">Back to List</a>
                <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table-auto border-collapse border border-gray-300 w-full">
                <tbody>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">ID</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->id }}</td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Tên sản phẩm</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->name }}</td>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Slug</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->slug }}</td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Danh mục</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->category->name }}</td>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Thương hiệu</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->brand->name }}</td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Mô tả</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->description }}</td>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Giá</th>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ number_format($product->price_buy, 0, ',', '.') }}
                            VNĐ
                        </td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Trạng thái</th>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $product->status ? 'Hoạt động' : 'Không hoạt động' }}
                        </td>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Ảnh thu nhỏ</th>
                        <td class="border border-gray-300 px-4 py-2">
                            @if ($product->thumbnail)
                                <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}"
                                    class="w-48 h-auto">
                            @else
                                <span class="text-gray-500">Không có ảnh</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Ngày tạo</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $product->created_at->format('d/m/Y H:i:s') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.product.index') }}"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Quay lại danh sách</a>
        </div>
    </div>

    <x-slot:footer>
    </x-slot:footer>
</x-layout-admin>
