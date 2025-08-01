@extends('layouts.admin')
@section('title', 'Quản lý bình luận')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Quản lý bình luận</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Quản lý bình luận</li>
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
                            <div class="btn-group">
                                <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Thùng rác</a>
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-success" id="approve-selected">
                                    <i class="fas fa-check"></i> Duyệt đã chọn
                                </button>
                            </div>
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
                                <th class="text-center" style="width:20px;">
                                    <input type="checkbox" id="selectall">
                                </th>
                                <th class="text-center" style="width:100px;">Người dùng</th>
                                <th class="text-center">Nội dung</th>
                                <th class="text-center">Đối tượng</th>
                                <th class="text-center" style="width:160px;">Ngày tạo</th>
                                <th class="text-center" style="width:200px;">Chức năng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comments as $comment)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="checkId[]" value="{{ $comment->id }}" class="checkbox">
                                    </td>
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
                                    <td class="text-center">{{ $comment->created_at }}</td>
                                    <td class="text-center">
                                        @if(!$comment->is_approved)
                                            <a href="{{ route('admin.comment.approve', $comment->id) }}"
                                                class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> Duyệt
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.comment.delete', $comment->id) }}"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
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

            // Select all checkboxes
            $('#selectall').click(function () {
                $('.checkbox').prop('checked', $(this).prop('checked'));
            });

            // Approve selected comments
            $('#approve-selected').click(function () {
                var selectedIds = $('.checkbox:checked').map(function () {
                    return this.value;
                }).get();

                if (selectedIds.length === 0) {
                    alert('Vui lòng chọn ít nhất một bình luận để duyệt');
                    return;
                }

                if (confirm('Bạn có chắc muốn duyệt các bình luận đã chọn?')) {
                    $.ajax({
                        url: '{{ route("admin.comment.approve-multiple") }}',
                        type: 'POST',
                        data: {
                            ids: selectedIds,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            location.reload();
                        }
                    });
                }
            });
        });
    </script>
@endsection
