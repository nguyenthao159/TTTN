<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'DESC')
            ->select('id', 'username', 'fullname', 'gender', 'email', 'phone', 'address', 'roles', 'status', 'thumbnail')
            ->paginate(10);

        return view('backend.user.index', compact('users'));
    }

    public function create()
    {
        return view('backend.user.create');
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $user = new User();
            $user->password = bcrypt($request->password);
            $user->username = $request->username;
            $user->fullname = $request->fullname;
            $user->gender = $request->gender;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->roles = $request->roles;
            $user->created_by = Auth::check() ? Auth::id() : 1;
            $user->status = $request->status;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = now()->format('YmdHis') . '_' . uniqid() . '.' . $extension;
                $file->move(public_path('images/user'), $filename);
                $user->thumbnail = $filename;
            }

            if ($user->save()) {
                return redirect()->route('user.index')->with('success', 'Thêm người dùng thành công!');
            }

            return redirect()->back()->with('error', 'Có lỗi xảy ra khi thêm người dùng!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('backend.user.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->username = $request->username;
            $user->fullname = $request->fullname;
            $user->gender = $request->gender;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->roles = $request->roles;
            $user->status = $request->status;
            $user->updated_by = Auth::check() ? Auth::id() : 1;

            if ($request->filled('password')) {
                $user->password = bcrypt($request->password);
            }

            if ($request->hasFile('thumbnail')) {
                if ($user->thumbnail && File::exists(public_path('images/user/' . $user->thumbnail))) {
                    File::delete(public_path('images/user/' . $user->thumbnail));
                }

                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = now()->format('YmdHis') . '_' . uniqid() . '.' . $extension;
                $file->move(public_path('images/user'), $filename);
                $user->thumbnail = $filename;
            }

            if ($user->save()) {
                return redirect()->route('user.index')->with('success', 'Cập nhật người dùng thành công!');
            }

            return redirect()->back()->with('error', 'Có lỗi xảy ra khi cập nhật người dùng!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function delete(string $id)
    {
        try {
            $user = User::findOrFail($id);
            if ($user->delete()) {
                return redirect()->route('user.index')->with('success', 'Đã chuyển người dùng vào thùng rác!');
            }
            return redirect()->route('user.index')->with('error', 'Không thể xóa người dùng!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function restore(string $id)
    {
        try {
            $user = User::withTrashed()->findOrFail($id);
            if ($user->restore()) {
                return redirect()->route('user.trash')->with('success', 'Khôi phục người dùng thành công!');
            }
            return redirect()->route('user.trash')->with('error', 'Không thể khôi phục người dùng!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        try {
            $user = User::withTrashed()->findOrFail($id);

            if ($user->thumbnail && File::exists(public_path('images/user/' . $user->thumbnail))) {
                File::delete(public_path('images/user/' . $user->thumbnail));
            }

            if ($user->forceDelete()) {
                return redirect()->route('user.trash')->with('success', 'Xóa người dùng vĩnh viễn thành công!');
            }

            return redirect()->route('user.trash')->with('error', 'Không thể xóa người dùng!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function trash()
    {
        $users = User::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->select('id', 'fullname', 'username', 'thumbnail', 'status', 'deleted_at')
            ->paginate(10);

        return view('backend.user.trash', compact('users'));
    }

    public function status(string $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->status = $user->status ? 0 : 1;
            $user->updated_by = Auth::check() ? Auth::id() : 1;
            $user->updated_at = now();

            if ($user->save()) {
                return redirect()->route('user.index')
                    ->with('success', 'Cập nhật trạng thái thành công!');
            }

            return redirect()->route('user.index')
                ->with('error', 'Không thể cập nhật trạng thái!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $user = User::select(
                'id',
                'username',
                'fullname',
                'gender',
                'thumbnail',
                'email',
                'phone',
                'address',
                'roles',
                'status',
                'created_at'
            )
                ->findOrFail($id);

            return view('backend.user.show', compact('user'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không tìm thấy người dùng!');
        }
    }
}
