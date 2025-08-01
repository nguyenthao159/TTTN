<x-layout-site>
    <x-slot:title>
        Giỏ hàng
    </x-slot:title>

    <!-- Add Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Add jQuery and Toastr JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <div class="bg-gray-100 min-h-screen py-8">
        <div class="container mx-auto items-center">
            <nav class="flex mb-8" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <a href="{{ route('frontend.home') }}" class="text-gray-600 hover:text-pink-500 transition-colors">
                            Trang chủ
                        </a>
                    </li>
                    <li>
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                        </svg>
                    </li>
                    <li>
                        <span class="text-gray-800 font-medium">Giỏ hàng</span>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="container mx-auto px-4">
            <h1 class="text-2xl font-semibold mb-4 text-center">Giỏ hàng của bạn</h1>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('cart') && count(session('cart')) > 0)
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Product List -->
                    <div class="md:w-3/4">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <table class="w-full border-collapse">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="text-left font-semibold py-2">
                                            <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                                        </th>
                                        <th class="text-left font-semibold py-2">Sản phẩm</th>
                                        <th class="text-left font-semibold py-2">Giá</th>
                                        <th class="text-center font-semibold py-2">Số lượng</th>
                                        <th class="text-right font-semibold py-2">Tổng</th>
                                        <th class="text-center font-semibold py-2">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (session('cart') as $id => $item)
                                        <tr class="border-b">
                                                                                        <td class="py-4">
                                                <input type="checkbox" name="selected_items[]" value="{{ $id }}"
                                                    class="product-checkbox rounded border-gray-300"
                                                    data-price="{{ $item['price'] }}"
                                                    data-qty="{{ $item['qty'] }}"
                                                    checked>
                                            </td>
                                            <td class="py-4">
                                                <div class="flex items-center">
                                                    <img class="h-16 w-16 mr-4 object-cover rounded-md"
                                                        src="{{ asset('images/product/' . ($item['thumbnail'] ?? 'no-image.jpg')) }}"
                                                        alt="{{ $item['name'] }}">
                                                    <span class="font-semibold">{{ $item['name'] }}</span>
                                                </div>
                                            </td>
                                            <td class="py-4">{{ number_format($item['price']) }}₫</td>
                                            <td class="py-4">
                                                <form action="{{ route('frontend.updatecart') }}" method="POST"
                                                    class="flex items-center justify-center">
                                                    @csrf
                                                    <button type="submit" name="qty[{{ $id }}]"
                                                            value="{{ $item['qty'] - 1 }}"
                                                            class="border rounded-md py-2 px-4 hover:bg-gray-100"
                                                            {{ $item['qty'] <= 1 ? 'disabled' : '' }}>
                                                        -
                                                    </button>
                                                    <span class="text-center w-8">{{ $item['qty'] }}</span>
                                                    <button type="submit" name="qty[{{ $id }}]"
                                                            value="{{ $item['qty'] + 1 }}"
                                                            class="border rounded-md py-2 px-4 hover:bg-gray-100">
                                                        +
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="py-4 text-right">
                                                {{ number_format($item['price'] * $item['qty']) }}₫
                                            </td>
                                            <td class="py-4 text-center">
                                                <a href="{{ route('frontend.delcart', ['id' => $id]) }}"
                                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"
                                                    class="text-red-500 hover:text-red-700">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="md:w-1/4">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h2 class="text-lg font-semibold mb-4">Tóm tắt đơn hàng</h2>
                            <div class="flex justify-between mb-2">
                                <span>Tạm tính</span>
                                <span id="subtotal" class="summary-subtotal">0đ</span>
                            </div>
                            <hr class="my-2">
                            <div class="flex justify-between mb-2">
                                <span class="font-semibold">Tổng cộng</span>
                                <span id="total" class="summary-total font-semibold text-lg">0đ</span>
                            </div>

                            @auth
                                <button id="showCheckoutFormBtn"
                                    class="bg-pink-500 text-white py-2 px-4 rounded-lg mt-4 w-full text-center block disabled:opacity-50 disabled:cursor-not-allowed hover:bg-pink-600 transition-colors"
                                    disabled>
                                    Thanh toán
                                </button>

                                <!-- Checkout Form -->
                                <div id="checkoutForm" class="hidden mt-4">
                                    <form action="{{ route('frontend.checkout') }}" method="POST" id="checkoutFormElement">
                                        @csrf
                                        <div id="selectedItemsInput"></div>
                                        <div class="space-y-4">
                                            <div>
                                                <label for="name" class="block text-sm font-medium text-gray-700">Tên</label>
                                                <input type="text" name="name" id="name"
                                                    class="w-full p-2 border rounded mt-1" required
                                                    value="{{ Auth::user()->fullname }}">
                                            </div>
                                            <div>
                                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                                <input type="email" name="email" id="email"
                                                    class="w-full p-2 border rounded mt-1" required
                                                    value="{{ Auth::user()->email }}">
                                            </div>
                                            <div>
                                                <label for="phone" class="block text-sm font-medium text-gray-700">
                                                    Số điện thoại
                                                </label>
                                                <input type="text" name="phone" id="phone"
                                                    class="w-full p-2 border rounded mt-1" required
                                                    value="{{ Auth::user()->phone ?? '' }}">
                                            </div>
                                            <div>
                                                <label for="address" class="block text-sm font-medium text-gray-700">
                                                    Địa chỉ
                                                </label>
                                                <input type="text" name="address" id="address"
                                                    class="w-full p-2 border rounded mt-1" required
                                                    value="{{ Auth::user()->address ?? '' }}">
                                            </div>

                                            <!-- Payment Methods -->
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Phương thức thanh toán
                                                </label>
                                                <div class="space-y-2">
                                                    <label class="flex items-center space-x-2">
                                                        <input type="radio" name="payment_method" value="cod"
                                                            class="text-pink-500" checked>
                                                        <span class="text-sm">Thanh toán khi nhận hàng (COD)</span>
                                                    </label>
                                                    <label class="flex items-center space-x-2">
                                                        <input type="radio" name="payment_method" value="momo"
                                                            class="text-pink-500">
                                                        <span class="text-sm">Thanh toán qua Ví MoMo</span>
                                                    </label>
                                                    <label class="flex items-center space-x-2">
                                                        <input type="radio" name="payment_method" value="credit_card"
                                                            class="text-pink-500">
                                                        <span class="text-sm">Thanh toán bằng thẻ tín dụng/ghi nợ</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- Payment Details -->
                                            <div id="momo-details" class="hidden">
                                                <div class="p-4 bg-pink-50 rounded-lg">
                                                    <p class="text-sm text-gray-600 mb-2">Quét mã QR để thanh toán qua MoMo:</p>
                                                    <div class="w-full flex justify-center">
                                                        <img src="{{ asset('images/momo.jpg') }}" alt="MoMo QR Code"
                                                            class="w-32 h-32">
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="credit-card-details" class="hidden">
                                                <div class="space-y-3">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700">Số thẻ</label>
                                                        <input type="text" name="card_number"
                                                            class="w-full p-2 border rounded mt-1"
                                                            placeholder="1234 5678 9012 3456">
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700">
                                                                Ngày hết hạn
                                                            </label>
                                                            <input type="text" name="card_expiry"
                                                                class="w-full p-2 border rounded mt-1"
                                                                placeholder="MM/YY">
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700">CVV</label>
                                                            <input type="text" name="card_cvv"
                                                                class="w-full p-2 border rounded mt-1"
                                                                placeholder="123">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="submit" id="checkoutButton"
                                                class="bg-pink-500 text-white py-2 px-4 rounded-lg mt-4 w-full text-center block hover:bg-pink-600 transition-colors">
                                                Xác nhận đặt hàng
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @else
                                <div class="mt-4 text-center">
                                    <p class="text-gray-600 mb-2">Vui lòng đăng nhập để tiếp tục thanh toán</p>
                                    <a href="{{ route('login') }}"
                                        class="inline-block bg-pink-500 text-white py-2 px-4 rounded-lg hover:bg-pink-600 transition-colors">
                                        Đăng nhập
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('frontend.home') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">
                        Tiếp tục mua sắm
                    </a>
                    <a href="{{ route('frontend.delcart') }}"
                        onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')"
                        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
                        Xóa toàn bộ
                    </a>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-600 mb-4">Giỏ hàng của bạn hiện đang trống.</p>
                    <a href="{{ route('frontend.home') }}"
                        class="inline-block px-4 py-2 bg-pink-500 text-white rounded hover:bg-pink-600 transition-colors">
                        Tiếp tục mua sắm
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                const selectAllCheckbox = $('#selectAll');
                const productCheckboxes = $('.product-checkbox');
                const checkoutButton = $('#showCheckoutFormBtn');
                const checkoutForm = $('#checkoutForm');

                // Handle Select All functionality
                selectAllCheckbox.on('change', function() {
                    productCheckboxes.prop('checked', this.checked);
                    updateTotal();
                });

                // Handle individual checkbox changes
                productCheckboxes.on('change', function() {
                    updateTotal();
                    selectAllCheckbox.prop('checked', productCheckboxes.length === productCheckboxes.filter(':checked').length);
                });

                // Show checkout form
                checkoutButton.on('click', function() {
                    $(this).hide();
                    checkoutForm.removeClass('hidden');
                });

                // Handle payment method changes
                $('input[name="payment_method"]').on('change', function() {
                    const momoDetails = $('#momo-details');
                    const creditCardDetails = $('#credit-card-details');

                    // Hide all payment details first
                    momoDetails.addClass('hidden');
                    creditCardDetails.addClass('hidden');

                    // Show relevant details based on selection
                    if (this.value === 'momo') {
                        momoDetails.removeClass('hidden');
                    } else if (this.value === 'credit_card') {
                        creditCardDetails.removeClass('hidden');
                    }
                });

                // Update totals based on selected items
                function updateTotal() {
                    let total = 0;

                    $('.product-checkbox:checked').each(function() {
                        const price = parseInt($(this).data('price'));
                        const qty = parseInt($(this).data('qty'));
                        if (!isNaN(price) && !isNaN(qty)) {
                            total += price * qty;
                        }
                    });

                    console.log('Selected checkboxes:', $('.product-checkbox:checked').length);
                    console.log('Total calculated:', total);

                    // Format numbers with commas and đ symbol
                    const formattedTotal = new Intl.NumberFormat('vi-VN').format(total) + 'đ';

                    // Update displays
                    $('#subtotal, #total').text(formattedTotal);

                    // Enable/disable checkout button based on selection
                    checkoutButton.prop('disabled', $('.product-checkbox:checked').length === 0);

                    // Update hidden input for selected items
                    const selectedItems = $('.product-checkbox:checked').map(function() {
                        return '<input type="hidden" name="selected_items[]" value="' + $(this).val() + '">';
                    }).get().join('');

                    $('#selectedItemsInput').html(selectedItems);
                }

                // Handle quantity changes
                $('button[name^="qty["]').on('click', function() {
                    setTimeout(updateTotal, 100);
                });

                // Initial update
                updateTotal();

                // Handle form submission
                $('#checkoutFormElement').on('submit', function(e) {
                    e.preventDefault();
                    const submitButton = $('#checkoutButton');
                    submitButton.prop('disabled', true).text('Đang xử lý...');

                    const paymentMethod = $('input[name="payment_method"]:checked').val();

                    if (paymentMethod === 'credit_card') {
                        const cardNumber = $('input[name="card_number"]').val();
                        const cardExpiry = $('input[name="card_expiry"]').val();
                        const cardCvv = $('input[name="card_cvv"]').val();

                        if (!cardNumber || !cardExpiry || !cardCvv) {
                            alert('Vui lòng điền đầy đủ thông tin thẻ');
                            submitButton.prop('disabled', false).text('Xác nhận đặt hàng');
                            return;
                        }
                    }

                    this.submit();
                });
            });
        </script>
    @endpush
</x-layout-site>
