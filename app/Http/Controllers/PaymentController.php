<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Orderdetail;

class PaymentController extends Controller
{
    // MoMo Payment Configuration
    private $momoConfig = [
        'partnerCode' => 'MOMO',
        'accessKey' => 'F8BBA842ECF85',
        'secretKey' => 'K951B6PE1waDMi640xX08PD3vg6EkVlz',
        'endpoint' => 'https://test-payment.momo.vn/v2/gateway/api/create',
        'returnUrl' => '',
        'notifyUrl' => '',
    ];

    // VNPay Configuration
    private $vnpayConfig = [
        'vnp_TmnCode' => 'VNPAY_TMN_CODE',
        'vnp_HashSecret' => 'VNPAY_HASH_SECRET',
        'vnp_Url' => 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html',
        'vnp_ReturnUrl' => '',
    ];

    public function __construct()
    {
        $this->momoConfig['returnUrl'] = route('payment.momo.return');
        $this->momoConfig['notifyUrl'] = route('payment.momo.notify');
        $this->vnpayConfig['vnp_ReturnUrl'] = route('payment.vnpay.return');
    }

    /**
     * Process MoMo Payment
     */
    public function processMomoPayment(Request $request)
    {
        try {
            $orderId = 'ORDER_' . time();
            $amount = $request->input('amount');
            $orderInfo = 'Thanh toán đơn hàng ' . $orderId;

            $requestId = time() . "";
            $extraData = json_encode([
                'user_id' => Auth::id(), // Fixed: Use Auth::id() instead of User::id()
                'cart_items' => $request->input('selected_items', [])
            ]);

            // Create signature
            $rawHash = "accessKey=" . $this->momoConfig['accessKey'] .
                      "&amount=" . $amount .
                      "&extraData=" . $extraData .
                      "&ipnUrl=" . $this->momoConfig['notifyUrl'] .
                      "&orderId=" . $orderId .
                      "&orderInfo=" . $orderInfo .
                      "&partnerCode=" . $this->momoConfig['partnerCode'] .
                      "&redirectUrl=" . $this->momoConfig['returnUrl'] .
                      "&requestId=" . $requestId .
                      "&requestType=captureWallet";

            $signature = hash_hmac("sha256", $rawHash, $this->momoConfig['secretKey']);

            $data = [
                'partnerCode' => $this->momoConfig['partnerCode'],
                'partnerName' => "Test",
                'storeId' => "MomoTestStore",
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $this->momoConfig['returnUrl'],
                'ipnUrl' => $this->momoConfig['notifyUrl'],
                'lang' => 'vi',
                'extraData' => $extraData,
                'requestType' => 'captureWallet',
                'signature' => $signature
            ];

            $response = Http::post($this->momoConfig['endpoint'], $data);
            $result = $response->json();

            if (isset($result['payUrl'])) {
                // Store order information temporarily
                session(['pending_order' => [
                    'order_id' => $orderId,
                    'amount' => $amount,
                    'user_data' => $request->only(['name', 'email', 'phone', 'address']),
                    'selected_items' => $request->input('selected_items', [])
                ]]);

                return redirect($result['payUrl']);
            }

            return back()->with('error', 'Có lỗi xảy ra khi tạo thanh toán MoMo');

        } catch (\Exception $e) {
            Log::error('MoMo Payment Error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi xử lý thanh toán');
        }
    }

    /**
     * Process VNPay Payment
     */
    public function processVnpayPayment(Request $request)
    {
        try {
            $orderId = 'ORDER_' . time();
            $amount = $request->input('amount') * 100; // VNPay requires amount in VND cents

            $inputData = [
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $this->vnpayConfig['vnp_TmnCode'],
                "vnp_Amount" => $amount,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date('YmdHis'),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $request->ip(),
                "vnp_Locale" => "vn",
                "vnp_OrderInfo" => "Thanh toan don hang " . $orderId,
                "vnp_OrderType" => "other",
                "vnp_ReturnUrl" => $this->vnpayConfig['vnp_ReturnUrl'],
                "vnp_TxnRef" => $orderId,
            ];

            ksort($inputData);
            $query = "";
            $hashdata = "";
            foreach ($inputData as $key => $value) {
                $hashdata .= ($key . "=" . $value . "&");
                $query .= urlencode($key) . "=" . urlencode($value) . '&';
            }

            $hashdata = rtrim($hashdata, "&");
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $this->vnpayConfig['vnp_HashSecret']);
            $vnp_Url = $this->vnpayConfig['vnp_Url'] . "?" . $query . 'vnp_SecureHash=' . $vnpSecureHash;

            // Store order information temporarily
            session(['pending_order' => [
                'order_id' => $orderId,
                'amount' => $request->input('amount'),
                'user_data' => $request->only(['name', 'email', 'phone', 'address']),
                'selected_items' => $request->input('selected_items', [])
            ]]);

            return redirect($vnp_Url);

        } catch (\Exception $e) {
            Log::error('VNPay Payment Error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi xử lý thanh toán');
        }
    }

    /**
     * Process Bank Transfer Payment
     */
    public function processBankPayment(Request $request)
    {
        try {
            $orderId = 'ORDER_' . time();

            // Create order in database with pending status
            $order = $this->createOrder($request, $orderId, 'bank_transfer', 'pending');

            // Store bank transfer information
            session(['bank_transfer_order' => [
                'order_id' => $orderId,
                'amount' => $request->input('amount'),
                'bank_info' => [
                    'bank_name' => 'Vietcombank',
                    'account_number' => '1234567890',
                    'account_name' => 'CONG TY ABC',
                    'transfer_content' => 'Thanh toan don hang ' . $orderId
                ]
            ]]);

            return redirect()->route('payment.bank.info')->with('success', 'Đơn hàng đã được tạo. Vui lòng chuyển khoản theo thông tin bên dưới.');

        } catch (\Exception $e) {
            Log::error('Bank Payment Error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi tạo đơn hàng');
        }
    }

    /**
     * MoMo Return Handler
     */
    public function momoReturn(Request $request)
    {
        $resultCode = $request->input('resultCode');
        $orderId = $request->input('orderId');

        if ($resultCode == 0) {
            // Payment successful
            $pendingOrder = session('pending_order');
            if ($pendingOrder) {
                $this->createOrder($pendingOrder, $orderId, 'momo', 'paid');
                session()->forget('pending_order');
                return redirect()->route('frontend.cart')->with('success', 'Thanh toán thành công!');
            }
        }

        return redirect()->route('frontend.cart')->with('error', 'Thanh toán thất bại!');
    }

    /**
     * MoMo Notify Handler
     */
    public function momoNotify(Request $request)
    {
        // Handle MoMo IPN notification
        Log::info('MoMo IPN: ', $request->all());
        return response()->json(['status' => 'success']);
    }

    /**
     * VNPay Return Handler
     */
    public function vnpayReturn(Request $request)
    {
        $vnp_SecureHash = $request->input('vnp_SecureHash');
        $inputData = $request->except('vnp_SecureHash');

        ksort($inputData);
        $hashData = "";
        foreach ($inputData as $key => $value) {
            $hashData .= ($key . "=" . $value . "&");
        }
        $hashData = rtrim($hashData, "&");

        $secureHash = hash_hmac('sha512', $hashData, $this->vnpayConfig['vnp_HashSecret']);

        if ($secureHash === $vnp_SecureHash) {
            if ($request->input('vnp_ResponseCode') == '00') {
                // Payment successful
                $pendingOrder = session('pending_order');
                if ($pendingOrder) {
                    $this->createOrder($pendingOrder, $request->input('vnp_TxnRef'), 'vnpay', 'paid');
                    session()->forget('pending_order');
                    return redirect()->route('frontend.cart')->with('success', 'Thanh toán thành công!');
                }
            }
        }

        return redirect()->route('frontend.cart')->with('error', 'Thanh toán thất bại!');
    }

    /**
     * Show Bank Transfer Information
     */
    public function showBankInfo()
    {
        $bankTransfer = session('bank_transfer_order');
        if (!$bankTransfer) {
            return redirect()->route('frontend.cart');
        }

        return view('frontend.payment.bank-info', compact('bankTransfer'));
    }

    /**
     * Create Order in Database
     */
    private function createOrder($orderData, $orderId, $paymentMethod, $paymentStatus)
    {
        // If orderData is from request
        if ($orderData instanceof Request) {
            $userData = $orderData->only(['name', 'email', 'phone', 'address']);
            $selectedItems = $orderData->input('selected_items', []);
            $amount = $orderData->input('amount');
        } else {
            // If orderData is from session
            $userData = $orderData['user_data'];
            $selectedItems = $orderData['selected_items'];
            $amount = $orderData['amount'];
        }

        $order = Order::create([
            'order_id' => $orderId,
            'user_id' => Auth::id(), // Fixed: Use Auth::id() instead of User::id()
            'name' => $userData['name'],
            'email' => $userData['email'],
            'phone' => $userData['phone'],
            'address' => $userData['address'],
            'total_amount' => $amount,
            'total' => $amount, // Added for compatibility with your migration
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ]);

        // Create order items
        $cart = session('cart', []);
        foreach ($selectedItems as $itemId) {
            if (isset($cart[$itemId])) {
                $item = $cart[$itemId];
                Orderdetail::create([
                    'order_id' => $order->id,
                    'product_id' => $itemId,
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'total' => $item['price'] * $item['qty'],
                ]);
            }
        }

        // Remove purchased items from cart
        foreach ($selectedItems as $itemId) {
            unset($cart[$itemId]);
        }
        session(['cart' => $cart]);

        return $order;
    }
}
