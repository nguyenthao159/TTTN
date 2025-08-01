<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use App\Models\Banner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('created_at', 'DESC')
            ->select("id", "name", "link", "thumbnail", "position", "status")
            ->paginate(8);
        return view('backend.banner.index', compact('banners'));
    }
    public function create()
    {
        $banners = Banner::orderBy('created_at', 'ASC')
            ->select("id", "name", "sort_order")
            ->get();
        return view('backend.banner.create', compact('banners'));
    }
    public function store(StoreBannerRequest $request)
    {
        try {
            // Create new banner instance
            $banner = new Banner();

            // Handle image upload
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;

                // Move the file to public directory
                $file->move(public_path('images/banner'), $filename);
                $banner->thumbnail = $filename;
            } else {
                return back()
                    ->withInput()
                    ->with('error', 'Vui lòng chọn hình ảnh cho banner');
            }

            // Fill banner data
            $banner->name = $request->name;
            $banner->position = $request->position;
            $banner->description = $request->description;
            $banner->sort_order = $request->sort_order ?? 0;
            $banner->status = $request->status;
            $banner->created_by = Auth::check() ? Auth::id() : 1;

            // Save the banner
            if ($banner->save()) {
                return redirect()
                    ->route('admin.banner.index')
                    ->with('success', 'Thêm banner thành công!');
            }

            // If save fails, delete the uploaded image
            if (isset($filename) && File::exists(public_path("images/banner/" . $filename))) {
                File::delete(public_path("images/banner/" . $filename));
            }

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi lưu banner');
        } catch (\Exception $e) {
            Log::error('Banner creation error: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }
    public function edit(string $id)
    {
        $banner = Banner::where('id', $id)->first();
        $banners = Banner::orderBy('sort_order', 'asc')
            ->select("id", "name", "sort_order", "status")
            ->get();
        return view('backend.banner.edit', compact('banner', 'banners'));
    }
    public function update(UpdateBannerRequest $request, string $id)
    {
        $banner = Banner::where('id', $id)->first();
        $banner->name = $request->name;
        $banner->link = $request->link;

        // upload file
        if ($request->hasFile('thumbnail')) {
            // Xóa hình
            if ($banner->thumbnail && File::exists(public_path("images/banner/" . $banner->thumbnail))) {
                File::delete(public_path("images/banner/" . $banner->thumbnail));
            }

            $file = $request->file('thumbnail');
            $extension = $file->extension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/banner'), $filename);
            $banner->thumbnail = $filename;
        }

        $banner->position = $request->position;
        $banner->description = $request->description;
        $banner->sort_order = $request->sort_order;
        $banner->updated_by = Auth::check() ? Auth::id() : 1;
        $banner->updated_at = date('Y-m-d H:i:s');
        $banner->status = $request->status;

        if ($banner->save()) {
            return redirect()->route('admin.banner.index')->with('success', 'Banner update successfully');
        }
        return redirect()->back()->with('error', 'Failed to update banner');
    }
    public function delete(string $id)
    {
        $banner = Banner::find($id);
        if ($banner != null) {
            $banner->delete();
            return redirect()->route('admin.banner.index')->with('success', 'Xóa vào thùng rác thành công!');
        }
        return redirect()->route("admin.banner.index")->with('error', 'Failed to delete');
    }
    public function restore(string $id)
    {
        $banner = Banner::withTrashed()->where('id', $id)->first();
        if ($banner != null) {
            $banner->restore();
            return redirect()->route('admin.banner.trash')->with('success', 'Khôi phục thành công!');
        }
        return redirect()->route("admin.banner.trash")->with('error', 'Failed to restore');
    }
    public function destroy(string $id)
    {
        $banner = Banner::withTrashed()->where('id', $id)->first();
        if ($banner != null) {
            if ($banner->thumbnail && File::exists(public_path("images/banner/" . $banner->thumbnail))) {
                File::delete(public_path("images/banner/" . $banner->thumbnail));
            }
            $banner->forceDelete();
            return redirect()->route('admin.banner.trash')->with('success', 'Xóa thành công!');
        }
        return redirect()->route("admin.banner.trash")->with('error', 'Failed to delete');
    }
    public function trash()
    {
        $banners = Banner::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->select('id', 'name', 'link', 'thumbnail', 'position', 'status', 'deleted_at')
            ->paginate(8);

        return view('backend.banner.trash', compact('banners'));
    }
    public function status(string $id)
    {
        $banner = Banner::find($id);

        if ($banner) {
            $banner->status = $banner->status ? 0 : 1;
            $banner->updated_by = Auth::check() ? Auth::id() : 1;
            $banner->updated_at = now();

            if ($banner->save()) {
                return redirect()->route('admin.banner.index')->with('success', 'Trạng thái đã được cập nhật thành công!');
            }
        }

        return redirect()->route('admin.banner.index')->with('error', 'Không tìm thấy banner để cập nhật trạng thái.');
    }
    public function show($id)
    {
        $banner = Banner::select("id", "name", "link", "thumbnail", "position", "status")
            ->findOrFail($id);
        if ($banner == null) {
            return redirect()->back()->with('error', 'Không tồn tại mẫu tin');
        }

        return view('backend.banner.show', compact('banner'));
    }
}
