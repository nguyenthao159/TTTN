<x-layout-site>
    <x-slot:title>
        Thông tin chuyển khoản
    </x-slot:title>

    <div class="bg-gray-100 min-h-screen py-8">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-lg shadow-md p-8">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check text-green-500 text-2xl"></i>
                        </div>
                        <h1 class="text-2xl font-semibold text-gray-800">Đặt hàng thành công!</h1>
                        <p class="text-gray-600 mt-2">Mã đơn hàng: <strong>{{ $bankTransfer['order_id'] }}</strong></p>
                    </div>

                    <div class="border-t border-b border-gray-200 py-6 mb-6">
                        <h2 class="text-lg font-semibold mb-4 text-center">Thông tin chuyển khoản</h2>

                        <div class="bg-blue-50 rounded-lg p-6">
                            <div class="grid grid-cols-1 gap-4">
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Ngân hàng:</span>
                                    <span class="text-gray-900 font-semibold">{{ $bankTransfer['bank_info']['bank_name'] }}</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Số tài khoản:</span>
                                    <div class="flex items-center">
                                        <span id="account-number" class="text-gray-900 font-semibold mr-2">
                                            {{ $bankTransfer['bank_info']['account_number'] }}
                                        </span>
                                        <button onclick="copyToClipboard('account-number')"
                                                class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Tên tài khoản:</span>
                                    <span class="text-gray-900 font-semibold">{{ $bankTransfer['bank_info']['account_name'] }}</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Số tiền:</span>
                                    <span class="text-red-600 font-bold text-lg">
                                        {{ number_format($bankTransfer['amount']) }}₫
                                    </span>
                                </div>

                                <div class="flex justify-between items-start">
                                    <span class="font-medium text-gray-700">Nội dung:</span>
                                    <div class="flex items-center">
                                        <span id="transfer-content" class="text-gray-900 font-semibold mr-2 text-right">
                                            {{ $bankTransfer['bank_info']['transfer_content'] }}
                                        </span>
                                        <button onclick="copyToClipboard('transfer-content')"
                                                class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                            <div>
                                <h3 class="font-semibold text-yellow-800 mb-2">Lưu ý quan trọng:</h3>
                                <ul class="text-sm text-yellow-700 space-y-1">
                                    <li>• Vui lòng chuyển khoản đúng số tiền và nội dung như trên</li>
                                    <li>• Đơn hàng sẽ được xử lý sau khi chúng tôi xác nhận thanh toán</li>
                                    <li>• Thời gian xử lý: 1-2 giờ trong giờ hành chính</li>
                                    <li>• Liên hệ hotline nếu cần hỗ trợ: <strong>0123.456.789</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="text-center space-y-4">
                        <button onclick="window.print()"
                                class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                            <i class="fas fa-print mr-2"></i>In thông tin
                        </button>

                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('frontend.home') }}"
                               class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                                Tiếp tục mua sắm
                            </a>
                            <a href="{{ route('frontend.orders') }}"
                               class="px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition-colors">
                                Xem đơn hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            const text = element.textContent || element.innerText;

            navigator.clipboard.writeText(text.trim()).then(function() {
                // Show success message
                const button = element.nextElementSibling;
                const originalIcon = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check text-green-500"></i>';

                setTimeout(() => {
                    button.innerHTML = originalIcon;
                }, 2000);
            }).catch(function(err) {
                console.error('Could not copy text: ', err);
            });
        }
    </script>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .container, .container * {
                visibility: visible;
            }
            .container {
                position: absolute;
                left: 0;
                top: 0;
            }
        }
    </style>
</x-layout-site>
