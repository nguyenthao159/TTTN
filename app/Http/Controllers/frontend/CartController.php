<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Orderdetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    // Hiển thị giỏ hàng
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('frontend.login')->with('warning', 'Bạn cần đăng nhập để truy cập giỏ hàng.');
        }
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return view('frontend.cart', compact('cart'))->with('warning', 'Giỏ hàng của bạn hiện tại đang rỗng.');
        }
        return view('frontend.cart', compact('cart'));
    }

    // Chức năng thêm sản phẩm vào giỏ hàng
    public function addcart($id)
    {
        if (!Auth::check()) {
            return redirect()->route('frontend.login')->with('warning', 'Bạn cần đăng nhập để thêm vào giỏ hàng');
        }
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['price'];
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'qty' => 1,
                'price' => $product->price_sale,
                'thumbnail' => $product->thumbnail ?? 'no-image.jpg',
                'subtotal' => $product->price_sale
            ];
        }
        session()->put('cart', $cart);

        return redirect()->route('frontend.cart')->with('success', 'Sản phẩm đã được thêm vào giỏ hàng');
    }

    // Chức năng cập nhật giỏ hàng
    public function updatecart(Request $request)
    {
        try {
            $cart = session()->get('cart', []);
            $qty = $request->qty;

            if (!is_array($qty)) {
                return redirect()->back()->with('error', 'Dữ liệu không hợp lệ');
            }

            foreach ($qty as $id => $n) {
                if (!isset($cart[$id])) {
                    continue;
                }

                $n = intval($n);
                if ($n <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['qty'] = $n;
                    $cart[$id]['subtotal'] = $n * intval($cart[$id]['price']);
                }
            }

            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công');
        } catch (\Exception $e) {
            Log::error('Cart update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Không thể cập nhật giỏ hàng');
        }
    }

    // Chức năng xóa sản phẩm khỏi giỏ hàng
    public function delcart($id = null)
    {
        if ($id == null) {
            session()->forget('cart');
        } else {
            $cart = session()->get('cart', []);
            if (array_key_exists($id, $cart)) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back()->with('success', 'Xóa thành công');
    }

    // Xử lý thanh toán
    public function checkout(Request $request)
    {
        try {
            if (!Auth::check()) {
                return redirect()->route('frontend.login')->with('warning', 'Vui lòng đăng nhập để thanh toán');
            }

            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return redirect()->route('frontend.cart')->with('warning', 'Giỏ hàng của bạn hiện tại đang rỗng.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:255',
                'payment_method' => 'required|in:cod,momo,credit_card',
                'selected_items' => 'required|array|min:1',
                'card_number' => 'required_if:payment_method,credit_card',
                'card_expiry' => 'required_if:payment_method,credit_card',
                'card_cvv' => 'required_if:payment_method,credit_card',
            ]);

            // Kiểm tra các sản phẩm được chọn có tồn tại trong giỏ hàng
            foreach ($validated['selected_items'] as $id) {
                if (!isset($cart[$id])) {
                    return redirect()->route('frontend.cart')->with('error', 'Một số sản phẩm không tồn tại trong giỏ hàng');
                }
            }

            $user = Auth::user();
            $userId = $user->id;

            DB::beginTransaction();

            try {
                // Kiểm tra tồn kho trước khi tạo đơn hàng
                foreach ($validated['selected_items'] as $id) {
                    if (isset($cart[$id])) {
                        $product = Product::find($id);
                        if (!$product) {
                            throw new \Exception("Sản phẩm ID {$id} không tồn tại");
                        }

                        // Kiểm tra số lượng tồn kho
                        if ($product->qty < $cart[$id]['qty']) {
                            throw new \Exception("Sản phẩm '{$product->name}' chỉ còn {$product->qty} sản phẩm trong kho, không đủ cho số lượng yêu cầu ({$cart[$id]['qty']})");
                        }
                    }
                }

                // Tính tổng tiền của đơn hàng
                $total = 0;
                foreach ($validated['selected_items'] as $id) {
                    if (isset($cart[$id])) {
                        $total += $cart[$id]['price'] * $cart[$id]['qty'];
                    }
                }

                // Tạo đơn hàng mới
                $order = new Order();
                $order->user_id = $userId;
                $order->name = $validated['name'];
                $order->email = $validated['email'];
                $order->phone = $validated['phone'];
                $order->address = $validated['address'];
                $order->payment_method = $validated['payment_method'];
                $order->payment_status = 'pending';
                $order->created_by = $userId;
                $order->status = 1;
                $order->total_amount = $total;
                $order->created_at = now();

                // Handle different payment methods
                switch ($validated['payment_method']) {
                    case 'momo':
                        $paymentResult = $this->initializeMoMoPayment($order, $cart);
                        if (!$paymentResult['success']) {
                            throw new \Exception($paymentResult['message']);
                        }
                        $order->payment_status = 'processing';
                        break;

                    case 'credit_card':
                        $paymentResult = $this->processCreditCardPayment($validated, $order);
                        if (!$paymentResult['success']) {
                            throw new \Exception($paymentResult['message']);
                        }
                        $order->payment_status = 'completed';
                        break;

                    case 'cod':
                    default:
                        $order->payment_status = 'pending';
                        break;
                }

                if (!$order->save()) {
                    throw new \Exception('Không thể lưu đơn hàng');
                }

                // Lưu chi tiết đơn hàng và cập nhật số lượng sản phẩm
                $orderDetails = [];
                foreach ($validated['selected_items'] as $id) {
                    if (isset($cart[$id])) {
                        $item = $cart[$id];
                        $product = Product::find($id);

                        if (!$product) {
                            throw new \Exception("Sản phẩm không tồn tại");
                        }

                        // Tạo chi tiết đơn hàng
                        $orderDetail = new Orderdetail();
                        $orderDetail->order_id = $order->id;
                        $orderDetail->product_id = $id;
                        $orderDetail->qty = $item['qty'];
                        $orderDetail->price = $item['price'];
                        $orderDetail->discount = 0;
                        $orderDetail->amount = $item['qty'] * $item['price'];

                        if (!$orderDetail->save()) {
                            throw new \Exception("Không thể lưu chi tiết đơn hàng");
                        }

                        // CẬP NHẬT SỐ LƯỢNG SẢN PHẨM TRONG KHO
                        $newQty = $product->qty - $item['qty'];

                        // Đảm bảo số lượng không âm
                        if ($newQty < 0) {
                            throw new \Exception("Số lượng sản phẩm '{$product->name}' không đủ trong kho");
                        }

                        $product->qty = $newQty;

                        if (!$product->save()) {
                            throw new \Exception("Không thể cập nhật số lượng sản phẩm '{$product->name}'");
                        }

                        Log::info("Đã giảm số lượng sản phẩm ID {$id} từ " . ($product->qty + $item['qty']) . " xuống {$product->qty}");

                        $orderDetails[] = $orderDetail;
                    }
                }

                // Xóa sản phẩm đã đặt khỏi giỏ hàng
                foreach ($validated['selected_items'] as $id) {
                    unset($cart[$id]);
                }
                session()->put('cart', $cart);

                DB::commit();

                Log::info("Đơn hàng ID {$order->id} đã được tạo thành công và số lượng sản phẩm đã được cập nhật");

                // Xử lý chuyển hướng sau khi thanh toán
                if ($validated['payment_method'] === 'momo' && isset($paymentResult['payment_url'])) {
                    return redirect()->away($paymentResult['payment_url']);
                }

                return redirect()->route('frontend.thanks')->with('success', 'Đặt hàng thành công');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Order processing failed: ' . $e->getMessage());
                return redirect()->route('frontend.cart')->with('error', $e->getMessage());
            }
        } catch (\Exception $e) {
            Log::error('Checkout failed: ' . $e->getMessage());
            return redirect()->route('frontend.cart')->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    protected function initializeMoMoPayment($order, $cart)
    {
        try {
            // Implement MoMo payment initialization here
            return [
                'success' => true,
                'payment_url' => 'https://test-payment.momo.vn',
                'message' => 'Payment initialized successfully'
            ];
        } catch (\Exception $e) {
            Log::error('MoMo payment initialization failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Không thể khởi tạo thanh toán MoMo'
            ];
        }
    }

    protected function processCreditCardPayment($validated, $order)
    {
        try {
            // Implement credit card payment processing here
            return [
                'success' => true,
                'message' => 'Payment processed successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Credit card payment failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Xử lý thanh toán thẻ không thành công'
            ];
        }
    }

    public function thanks()
    {
        return view('frontend.thanks');
    }
}
