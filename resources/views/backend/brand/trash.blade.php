<x-layout-admin>
    <x-slot:title>
        Thùng Rác brand
    </x-slot:title>

    <div class="container mx-auto mt-4">
        <h1 class="text-xl font-bold mb-4">Thùng Rác brand</h1>

        @if (session('success'))
            <div class="bg-green-500 text-white px-4 py-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($brands->isEmpty())
            <div class="text-gray-500">Không có brand nào trong thùng rác.</div>
        @else
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-300 px-4 py-2">ID</th>
                        <th class="border border-gray-300 px-4 py-2">Tên</th>
                        <th class="border border-gray-300 px-4 py-2">Hình Ảnh</th>
                        <th class="border border-gray-300 px-4 py-2">Trạng Thái</th>
                        <th class="border border-gray-300 px-4 py-2">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brands as $brand)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $brand->id }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $brand->name }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                @if ($brand->image)
                                    <img src="{{ asset('images/brand/' . $brand->image) }}" alt="brand Image" class="w-16 h-auto">
                                @else
                                    Không có hình
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                {{ $brand->status == 1 ? 'Kích Hoạt' : 'Không Kích Hoạt' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <a href="{{ route('admin.brand.restore', $brand->id) }}" class="btn btn-success">Restore</a>
                                <form action="{{ route('admin.brand.destroy', $brand->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $brands->links() }}
            </div>
        @endif
    </div>
</x-layout-admin>
