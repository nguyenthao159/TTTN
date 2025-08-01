<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categorys = Category::orderBy('created_at', 'DESC')
            ->select("id", "name", "slug", "thumbnail", "status")
            ->paginate(8);
        return view('backend.category.index', compact('categorys'));
    }
    public function create()
    {
        $categorys = Category::orderBy('created_at', 'ASC')
            ->select("id", "name", "sort_order")
            ->get();
        return view('backend.category.create', compact('categorys'));
    }
    public function store(StoreCategoryRequest $request)
    {
        try {
            $category = new Category();
            $filename = null;

            if ($request->hasFile('thumbnail')) {
                try {
                    $file = $request->file('thumbnail');
                    $extension = $file->getClientOriginalExtension();
                    $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;

                    // Ensure directory exists
                    $uploadPath = public_path('images/category');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0777, true);
                    }

                    // Move the file
                    if (!$file->move($uploadPath, $filename)) {
                        throw new \Exception('Không thể lưu file hình ảnh');
                    }

                    $category->thumbnail = $filename;
                } catch (\Exception $e) {
                    Log::error('Category image upload error: ' . $e->getMessage());
                    return back()
                        ->withInput()
                        ->with('error', 'Lỗi khi tải lên hình ảnh: ' . $e->getMessage());
                }
            }

            // Fill category data
            $category->fill([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'parent_id' => $request->parent_id ?: null,
                'description' => $request->description,
                'sort_order' => $request->sort_order,
                'status' => $request->status,
                'created_by' => Auth::check() ? Auth::id() : 1,
                'created_at' => now()
            ]);

            // Save the category
            if (!$category->save()) {
                // If save fails, delete the uploaded image
                if ($filename && File::exists(public_path("images/category/" . $filename))) {
                    File::delete(public_path("images/category/" . $filename));
                }
                throw new \Exception('Không thể lưu danh mục');
            }

            return redirect()
                ->route('admin.category.index')
                ->with('success', 'Danh mục được tạo thành công!');
        } catch (\Exception $e) {
            Log::error('Category creation error: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }
    public function edit(string $id)
    {
        $category = Category::where('id', $id)->first();
        $categorys = Category::orderBy('sort_order', 'asc')
            ->select("id", "name", "sort_order", "status")
            ->get();
        return view('backend.category.edit', compact('category', 'categorys'));
    }
    public function update(UpdateCategoryRequest $request, string $id)
    {
        try {
            // Lấy danh mục cần cập nhật
            $category = Category::findOrFail($id);

            // Xử lý upload ảnh mới nếu có
            if ($request->hasFile('thumbnail')) {
                try {
                    // Xóa ảnh cũ nếu có
                    if ($category->thumbnail && File::exists(public_path('images/category/' . $category->thumbnail))) {
                        File::delete(public_path('images/category/' . $category->thumbnail));
                    }

                    $file = $request->file('thumbnail');
                    $extension = $file->getClientOriginalExtension();
                    $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;

                    // Ensure directory exists
                    $uploadPath = public_path('images/category');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0777, true);
                    }

                    // Move the file
                    if (!$file->move($uploadPath, $filename)) {
                        throw new \Exception('Không thể lưu file hình ảnh');
                    }

                    $category->thumbnail = $filename;
                } catch (\Exception $e) {
                    Log::error('Category image upload error: ' . $e->getMessage());
                    return back()
                        ->withInput()
                        ->with('error', 'Lỗi khi tải lên hình ảnh: ' . $e->getMessage());
                }
            }

            // Cập nhật thông tin danh mục
            $category->fill([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'parent_id' => $request->parent_id ?: null,
                'description' => $request->description,
                'sort_order' => $request->sort_order,
                'status' => $request->status,
                'updated_by' => Auth::check() ? Auth::id() : 1,
                'updated_at' => now()
            ]);

            // Save the category
            if (!$category->save()) {
                throw new \Exception('Không thể lưu danh mục');
            }

            return redirect()
                ->route('admin.category.index')
                ->with('success', 'Danh mục cập nhật thành công!');
        } catch (\Exception $e) {
            Log::error('Category update error: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }

    public function delete(string $id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            return redirect()
                ->route('admin.category.index')
                ->with('success', 'Xóa vào thùng rác thành công!');
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.category.index")
                ->with('error', 'Lỗi khi xóa: ' . $e->getMessage());
        }
    }
    public function restore(string $id)
    {
        try {
            $category = Category::withTrashed()
                ->where('id', $id)
                ->firstOrFail();
            $category->restore();
            return redirect()
                ->route('admin.category.trash')
                ->with('success', 'Khôi phục thành công!');
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.category.trash")
                ->with('error', 'Lỗi khi khôi phục: ' . $e->getMessage());
        }
    }
    public function destroy(string $id)
    {
        try {
            $category = Category::withTrashed()
                ->where('id', $id)
                ->firstOrFail();

            if ($category->thumbnail && File::exists(public_path("images/category/" . $category->thumbnail))) {
                File::delete(public_path("images/category/" . $category->thumbnail));
            }

            $category->forceDelete();
            return redirect()
                ->route('admin.category.trash')
                ->with('success', 'Xóa thành công!');
        } catch (\Exception $e) {
            return redirect()
                ->route("admin.category.trash")
                ->with('error', 'Lỗi khi xóa: ' . $e->getMessage());
        }
    }
    public function trash()
    {
        $categorys = Category::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->select('id', 'name', 'status', 'deleted_at')
            ->paginate(8);

        return view('backend.category.trash', compact('categorys'));
    }
    public function status(string $id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->status = $category->status ? 0 : 1;
            $category->updated_by = Auth::check() ? Auth::id() : 1;
            $category->updated_at = now();

            if (!$category->save()) {
                throw new \Exception('Không thể cập nhật trạng thái');
            }

            return redirect()
                ->route('admin.category.index')
                ->with('success', 'Trạng thái đã được cập nhật thành công!');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.category.index')
                ->with('error', 'Lỗi khi cập nhật trạng thái: ' . $e->getMessage());
        }
    }
    public function show($id)
    {
        try {
            $category = Category::select(
                'category.id',
                'category.name',
                'category.slug',
                'category.sort_order',
                'category.thumbnail',
                'category.parent_id',
                'category.status',
                'category.description',
                'category.created_at',
                'parent.name as parent_name'
            )
                ->leftJoin('category as parent', 'category.parent_id', '=', 'parent.id')
                ->findOrFail($id);

            return view('backend.category.show', compact('category'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.category.index')
                ->with('error', 'Không tìm thấy danh mục');
        }
    }
}
