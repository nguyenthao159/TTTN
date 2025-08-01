<x-layout-admin>
    <x-slot:title>
        Menu
    </x-slot:title>
    <div>
        <div class="content p-4 bg-gray-50">
            <!-- Header Section -->
            <section class="content-header my-4 flex justify-between items-center">
                <h1 class="text-xl font-bold">Thêm menu</h1>
                <a href="{{ route('admin.menu.index') }}"
                    class="btn btn-sm bg-green-500 text-white px-3 py-2 rounded hover:bg-green-600">
                    <i class="fa fa-arrow-left"></i> Về danh sách
                </a>
            </section>
            <!-- Form Section -->
            <section class="content-body my-4">
                <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="flex flex-wrap gap-6">
                        <!-- Left Column -->
                        <div class="w-full md:w-2/3">
                            <!-- Tên menu -->
                            <div class="mb-4">
                                <label for="name">Tên menu</label>
                                <input type="text" id="name" class="w-full" name="name" value="{{ old('name') }}"
                                    required>
                                @if ($errors->has('name'))
                                    <div class="text-red-500">
                                        {{ $errors->first('name') }}
                                    </div>
                                @endif
                            </div>

                            <!-- Liên Kết -->
                            <div class="mb-4">
                                <label class="font-bold">Liên kết</label>
                                <input type="text" name="link" class="form-input w-full border-gray-300 rounded-md"
                                    placeholder="Nhập liên kết" />
                            </div>

                            <!-- Sắp xếp -->
                            <div class="mb-4">
                                <label class="font-bold">Sắp xếp</label>
                                <select name="sort_order" class="form-select w-full border-gray-300 rounded-md">
                                    <option value="0">Chọn vị trí</option>
                                    <?=$sort_order?>
                                </select>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="w-full md:w-1/3">
                            <!-- Đăng -->
                            <div class="mb-4 p-4 bg-white border rounded-md shadow">
                                <div class="mb-2 font-bold border-b pb-2">Đăng</div>
                                <p>Chọn trạng thái đăng</p>
                                <select name="status" class="form-select w-full border-gray-300 rounded-md">
                                    <option value="1">Xuất bản</option>
                                    <option value="2">Chưa xuất bản</option>
                                </select>
                                <div class="mt-4 text-right">
                                    <button type="submit"
                                        class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600"
                                        name="THEM">
                                        <i class="fa fa-save"></i> Lưu[Thêm]
                                    </button>
                                </div>
                            </div>

                            <!-- Vị trí -->
                            <div class="mb-4 p-4 bg-white border rounded-md shadow">
                                <div class="mb-2 font-bold border-b pb-2">Vị trí (*)</div>
                                <select name="position" class="form-select w-full border-gray-300 rounded-md">
                                    <option>Chọn vị trí</option>
                                    <option value="slideshow">Slide Show</option>
                                    <option value="ads">Quảng cáo</option>
                                </select>
                                <p class="pt-2 text-sm text-gray-500">Vị trí hiển thị menu</p>
                            </div>

                            <!-- Hình -->
                            <div class="mb-4 p-4 bg-white border rounded-md shadow">
                                <div class="mb-2 font-bold border-b pb-2">Hình (*)</div>
                                <input type="file" name="image" class="form-input w-full border-gray-300 rounded-md" />
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>

    </div>
</x-layout-admin>
