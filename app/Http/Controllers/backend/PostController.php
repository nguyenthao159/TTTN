<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'DESC')
            ->select('id', 'topic_id', 'title', 'slug', 'content', 'description', 'thumbnail', 'type', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by')
            ->with(['topic' => function ($query) {
                $query->select('id', 'name');
            }])
            ->paginate(10);

        return view('backend.post.index', compact('posts'));
    }
    public function create()
    {
        $topics = Topic::where('status', 1)
            ->orderBy('name', 'ASC')
            ->select('id', 'name')
            ->get();
        return view('backend.post.create', compact('topics'));
    }

    public function store(StorePostRequest $request)
    {
        try {
            $post = new Post();

            // Xử lý upload thumbnail
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = now()->format('YmdHis') . '.' . $extension;

                // Tạo thư mục nếu chưa tồn tại
                $path = public_path('images/post');
                if (!File::exists($path)) {
                    File::makeDirectory($path, 0777, true);
                }

                // Lưu ảnh
                $file->move($path, $filename);
                $post->thumbnail = $filename;
            }

            // Lưu thông tin bài viết
            $post->fill([
                'topic_id' => $request->topic_id,
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'content' => $request->content,
                'description' => $request->description,
                'type' => $request->type,
                'status' => $request->status,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
            ]);

            $post->save();

            return redirect()->route('post.index')->with('success', 'Thêm bài viết thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(string $id)
    {
        $post = Post::findOrFail($id);  // Lấy bài viết theo ID
        $topics = Topic::orderBy('name', 'ASC')->get(); // Lấy danh sách chủ đề
        return view('backend.post.edit', compact('post', 'topics'));
    }

    public function update(UpdatePostRequest $request, string $id)
    {
        try {
            $post = Post::findOrFail($id);  // Lấy bài viết cần cập nhật

            // Cập nhật thông tin bài viết
            $post->topic_id = $request->topic_id;
            $post->title = $request->title;
            $post->slug = Str::slug($request->title);
            $post->content = $request->content;
            $post->description = $request->description;
            $post->type = $request->type;

            // Upload lại hình ảnh thumbnail nếu có
            if ($request->hasFile('thumbnail')) {
                // Xóa ảnh cũ nếu có
                if ($post->thumbnail && File::exists(public_path("images/post/" . $post->thumbnail))) {
                    File::delete(public_path("images/post/" . $post->thumbnail));
                }

                $file = $request->file('thumbnail');
                $extension = $file->getClientOriginalExtension();
                $filename = now()->format('YmdHis') . '.' . $extension;
                $file->move(public_path('images/post'), $filename);
                $post->thumbnail = $filename;
            }

            // Cập nhật trạng thái và các thông tin khác
            $post->status = $request->status;
            $post->updated_by = Auth::id();

            $post->save();

            return redirect()->route('post.index')->with('success', 'Cập nhật bài viết thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }

    public function delete(string $id)
    {
        $post = Post::find($id);
        if ($post != null) {
            $post->delete();
            return redirect()->route('post.index')->with('success', 'Xóa vào thùng rác thành công!');
        }
        return redirect()->route("post.index")->with('error', 'Failed to delete');
    }
    public function restore(string $id)
    {
        $post = Post::withTrashed()->where('id', $id)->first();
        if ($post != null) {
            $post->restore();
            return redirect()->route('post.trash')->with('success', 'Khôi phục thành công!');
        }
        return redirect()->route("post.trash")->with('error', 'Failed to restore');
    }
    public function destroy(string $id)
    {
        $post = Post::withTrashed()->where('id', $id)->first();
        if ($post != null) {
            if ($post->image && File::exists(public_path("images/post/" . $post->image))) {
                File::delete(public_path("images/post/" . $post->image));
            }
            $post->forceDelete();
            return redirect()->route('post.trash')->with('success', 'Xóa thành công!');
        }
        return redirect()->route("post.trash")->with('error', 'Failed to delete');
    }

    public function trash()
    {
        $posts = Post::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->select('id', 'title', 'topic_id', 'status', 'deleted_at')
            ->with(['topic' => function ($query) {
                $query->select('id', 'name');
            }])
            ->paginate(10);

        return view('backend.post.trash', compact('posts'));
    }

    public function status(string $id)
    {
        try {
            $post = Post::findOrFail($id);
            $post->status = !$post->status;
            $post->updated_by = Auth::id();
            $post->save();

            return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Không thể cập nhật trạng thái: ' . $e->getMessage());
        }
    }
    public function show($id)
    {
        $post = Post::select("id", "topic_id", "title", "slug", "content", "description", "thumbnail", "type", "status")
            ->with('topic')
            ->findOrFail($id);

        return view('backend.post.show', compact('post'));
    }
}
