<x-layout-admin>
    <x-slot:title>
        Order
    </x-slot:title>
    <x-slot:header>
    </x-slot:header>
    <div class="container mx-auto my-5">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold mb-4">Order List</h1>
            <div class="flex space-x-4">
                <a href="{{ route('admin.order.trash') }}"
                    class="px-4 py-2 font-medium text-red-500 bg-red-600 rounded-md hover:bg-red-500 focus:outline-none focus:shadow-outline-gray active:bg-gray-600 transition duration-150 ease-in-out">
                    Trash Bin
                </a>
            </div>
        </div>

        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tên
                            Người
                            Mua</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Số
                            Điện
                            Thoại</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Địa
                            Chỉ
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Hành Động</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->phone }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $order->address }}</td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.order.show', $order->id) }}"
                                    class="px-4 py-2 font-medium text-blue-500 bg-gray-600 rounded-md hover:bg-gray-500 focus:outline-none focus:shadow-outline-gray active:bg-gray-600 transition duration-150 ease-in-out">
                                    Show
                                </a>
                                <!-- Nút Delete -->
                                <form action="{{ route('admin.order.destroy', $order->id) }}" method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 ml-2 font-medium text-red-500 bg-red-600 rounded-md hover:bg-red-500 focus:outline-none focus:shadow-outline-red active:bg-red-600 transition duration-150 ease-in-out">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

       
    </div>

    <x-slot:footer>
    </x-slot:footer>
</x-layout-admin>
