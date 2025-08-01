<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand'])
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        return view('backend.product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::where('status', 1)->orderBy('name', 'ASC')->get();
        return view('backend.product.create', compact('categories', 'brands'));
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $product = new Product();

            // Handle image upload
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = Str::slug($request->name) . '-' . time() . '.' . $extension;

                $path = public_path('images/product');
                if (!File::exists($path)) {
                    File::makeDirectory($path, 0777, true);
                }

                $file->move($path, $filename);
                $product->thumbnail = $filename;
            }

            $product->fill([
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'price_buy' => $request->price,
                'price_sale' => $request->price_sale,
                'description' => $request->description,
                'content' => $request->detail,
                'qty' => $request->qty ?? 0,
                'status' => $request->status,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
            ]);

            $product->save();

            return redirect()->route('admin.product.index')
                ->with('success', 'Thêm sản phẩm thành công!');
        } catch (\Exception $e) {
            Log::error('Error creating product: ' . $e->getMessage());
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id);
        return view('backend.product.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('status', 1)->orderBy('name', 'ASC')->get();
        $brands = Brand::where('status', 1)->orderBy('name', 'ASC')->get();
        return view('backend.product.edit', compact('product', 'categories', 'brands'));
    }

    public function update(UpdateProductRequest $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($request->hasFile('thumbnail')) {
                // Delete old image
                if ($product->thumbnail && File::exists(public_path("images/product/" . $product->thumbnail))) {
                    File::delete(public_path("images/product/" . $product->thumbnail));
                }

                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = Str::slug($request->name) . '-' . time() . '.' . $extension;
                $file->move(public_path('images/product'), $filename);
                $product->thumbnail = $filename;
            }

            $product->fill([
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'price_buy' => $request->price_buy,
                'price_sale' => $request->price_sale,
                'description' => $request->description,
                'content' => $request->content,
                'qty' => $request->qty ?? $product->qty,
                'status' => $request->status,
                'updated_by' => Auth::id()
            ]);

            $product->save();

            return redirect()->route('admin.product.index')
                ->with('success', 'Cập nhật sản phẩm thành công!');
        } catch (\Exception $e) {
            Log::error('Error updating product: ' . $e->getMessage());
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage())->withInput();
        }
    }

    public function delete($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            return redirect()->route('admin.product.index')
                ->with('success', 'Đã chuyển sản phẩm vào thùng rác!');
        } catch (\Exception $e) {
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);

            // Delete image if exists
            if ($product->thumbnail && File::exists(public_path("images/product/" . $product->thumbnail))) {
                File::delete(public_path("images/product/" . $product->thumbnail));
            }

            $product->forceDelete();

            return redirect()->route('admin.product.index')
                ->with('success', 'Xóa sản phẩm thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }

    public function trash()
    {
        $products = Product::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->paginate(10);

        return view('backend.product.trash', compact('products'));
    }

    public function restore($id)
    {
        try {
            $product = Product::onlyTrashed()->findOrFail($id);
            $product->restore();

            return redirect()->route('admin.product.trash')->with('success', 'Khôi phục sản phẩm thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }

    public function status($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->status = !$product->status;
            $product->updated_by = Auth::id();
            $product->save();

            return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không thể cập nhật trạng thái: ' . $e->getMessage());
        }
    }
}
