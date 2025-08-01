@extends('layouts.admin')
@section('title', 'Thùng rác bình luận')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Thùng rác bình luận</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.comment.index') }}">Quản lý bình luận</a>
                            </li>
                            <li class="breadcrumb-item active">Thùng rác</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('admin.comment.index') }}" class="btn btn-sm btn-info">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
                    <table class="table table-bordered" id="myTable">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:20px;">#</th>
                                <th class="text-center" style="width:100px;">Người dùng</th>
                                <th class="text-center">Nội dung</th>
                                <th class="text-center">Đối tượng</th>
                                <th class="text-center" style="width:160px;">Ngày xóa</th>
                                <th class="text-center" style="width:200px;">Chức năng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comments as $comment)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $comment->user->name }}</td>
                                    <td>{{ $comment->content }}</td>
                                    <td>
                                        @if($comment->commentable_type === 'product')
                                            <a href="{{ route('admin.product.show', $comment->commentable_id) }}">
                                                Sản phẩm: {{ $comment->commentable->name }}
                                            </a>
                                        @else
                                            <a href="{{ route('admin.post.show', $comment->commentable_id) }}">
                                                Bài viết: {{ $comment->commentable->title }}
                                            </a>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $comment->deleted_at }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.comment.restore', $comment->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="fas fa-undo"></i> Khôi phục
                                        </a>
                                        <form action="{{ route('admin.comment.destroy', $comment->id) }}" method="POST"
                                            style="display: inline;"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa vĩnh viễn bình luận này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Xóa vĩnh viễn
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $('#myTable').DataTable();
        });
    </script>
@endsection
