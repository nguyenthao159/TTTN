<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller; // Import the base Controller
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User; // Ensure the User model is imported
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ThanhVienController extends Controller
{
    public function login()
    {
        return view("frontend.login");
    }

    public function dologin(Request $request)
    {
        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember');

        // Check if input is email
        $loginType = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Find the user
        $user = User::where($loginType, $credentials['username'])
            ->where('status', 1)
            ->first();

        if (!$user) {
            return redirect()->route('frontend.login')
                ->with('error', 'Tên đăng nhập hoặc email không tồn tại');
        }

        // Verify password
        if (!Hash::check($credentials['password'], $user->password)) {
            return redirect()->route('frontend.login')
                ->with('error', 'Mật khẩu không đúng');
        }

        // Login the user
        Auth::login($user, $remember);

        return redirect()->route('frontend.home')
            ->with('success', 'Đăng nhập thành công');
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('cart');
        return redirect()->route('frontend.login')
            ->with('success', 'Đăng xuất thành công');
    }

    public function register()
    {
        return view('frontend.register');
    }

    // Xử lý đăng ký người dùng
    public function doregister(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:user,username',
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $user = new User();
        $user->password = bcrypt($request->password);
        $user->username = $request->username;
        $user->fullname = $request->fullname;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->roles = 'customer';
        $user->created_by = 1;
        $user->created_at = now();
        $user->status = 1;

        // Handle thumbnail upload (same as before)
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = now()->format('YmdHis') . '.' . $extension;
            $file->move(public_path('images/user'), $filename);
            $user->thumbnail = $filename;
        }

        // Save the user
        $user->save();

        return redirect()->route('frontend.login')->with('success', 'Đăng ký tài khoản thành công!');
    }
    public function profile()
    {
        $user = Auth::user();
        return view('frontend.profile', compact('user'));
    }


    /**
     * Hiển thị form chỉnh sửa hồ sơ.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('frontend.edit-profile', compact('user'));
    }
    public function order()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'DESC')
            ->select('id', 'name', 'email', 'phone', 'address', 'created_at', 'status')
            ->with('orderdetails')
            ->paginate(5);

        return view('frontend.order', compact('user', 'orders'));
    }
    public function orderdetail($id)
    {
        $order = Order::select("id", "name", "email", "phone", "address", "status")
            ->with('orderdetails.product') // Lấy thêm thông tin sản phẩm
            ->findOrFail($id);

        return view('frontend.orderdetail', compact('order'));
    }
    public function doeditprofile(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        if ($user->id !== Auth::id()) {
            return redirect()->route('site.profile')->with('error', 'Bạn không có quyền chỉnh sửa thông tin này.');
        }

        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->gender = $request->gender;

        if ($request->hasFile('thumbnail')) {
            if ($user->thumbnail && File::exists(public_path('images/user/' . $user->thumbnail))) {
                File::delete(public_path('images/user/' . $user->thumbnail));
            }
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = now()->format('YmdHis') . '.' . $extension;
            $file->move(public_path('images/user'), $filename);
            $user->thumbnail = $filename;
        }
        $user->save();
        return redirect()->route('site.profile')->with('success', 'Thông tin của bạn đã được cập nhật thành công!');
    }
    /**
     * Cập nhật thông tin cá nhân.
     */
    // public function update(Request $request)
    // {
    //     $user = Auth::user();

    //     $request->validate([
    //         'fullname' => 'required|string|max:255',
    //         'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    //         'phone' => 'nullable|string|max:15',
    //         'address' => 'nullable|string|max:255',
    //     ]);

    //     $user->update([
    //         'fullname' => $request->fullname,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'address' => $request->address,
    //     ]);

    //     return redirect()->route('frontend.profile')->with('success', 'Cập nhật thông tin thành công.');
    // }

    // /**
    //  * Cập nhật mật khẩu.
    //  */
    // public function updatePassword(Request $request)
    // {
    //     $user = Auth::user();

    //     $request->validate([
    //         'current_password' => 'required',
    //         'new_password' => ['required', 'confirmed', Rules\Password::defaults()],
    //     ]);

    //     // Kiểm tra mật khẩu hiện tại
    //     if (!Hash::check($request->current_password, $user->password)) {
    //         return redirect()->back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
    //     }

    //     // Cập nhật mật khẩu mới
    //     $user->update([
    //         'password' => Hash::make($request->new_password),
    //     ]);

    //     return redirect()->route('frontend.profile')->with('success', 'Cập nhật mật khẩu thành công.');
    // }
}
