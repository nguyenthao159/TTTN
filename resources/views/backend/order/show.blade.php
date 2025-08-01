<x-layout-admin>
    <x-slot:title>
        Show Order
    </x-slot:title>

    <x-slot:header>
    </x-slot:header>

    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold mb-4">Chi tiết đơn hàng</h1>
            <div class="flex space-x-4">
                <a href="{{ route('admin.order.index') }}"
                    class="px-4 py-2 font-medium text-white bg-blue-600 rounded-md hover:bg-blue-500 focus:outline-none focus:shadow-outline-green active:bg-green-600 transition duration-150 ease-in-out">
                    Quay lại danh sách
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table-auto border-collapse border border-gray-300 w-full">
                <tbody>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">ID</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $order->id }}</td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Tên</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $order->name }}</td>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Email</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $order->email }}</td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Số điện thoại</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $order->phone }}</td>
                    </tr>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Địa chỉ</th>
                        <td class="border border-gray-300 px-4 py-2">{{ $order->address }}</td>
                    </tr>
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Trạng thái</th>
                        <td class="border border-gray-300 px-4 py-2">
                            {{ $order->status ? 'Hoàn thành' : 'Chưa hoàn thành' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <h2 class="text-xl font-semibold">Chi tiết đơn hàng</h2>
            <table class="table-auto border-collapse border border-gray-300 w-full mt-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">Sản phẩm</th>
                        <th class="border border-gray-300 px-4 py-2">Số lượng</th>
                        <th class="border border-gray-300 px-4 py-2">Giá</th>
                        <th class="border border-gray-300 px-4 py-2">Tổng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderdetails as $detail)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $detail->product_name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $detail->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                {{ number_format($detail->price, 0, ',', '.') }} VNĐ</td>
                            <td class="border border-gray-300 px-4 py-2">
                                {{ number_format($detail->total, 0, ',', '.') }} VNĐ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <x-slot:footer>
    </x-slot:footer>
</x-layout-admin>
