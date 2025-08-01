@extends('layouts.admin')
@section('title', 'Quản lý đánh giá')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Quản lý đánh giá</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Quản lý đánh giá</li>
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
                                <th class="text-center">Sản phẩm</th>
                                <th class="text-center" style="width:100px;">Đánh giá</th>
                                <th class="text-center">Nhận xét</th>
                                <th class="text-center" style="width:160px;">Ngày tạo</th>
                                <th class="text-center" style="width:200px;">Chức năng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ratings as $rating)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="checkId[]" value="{{ $rating->id }}" class="checkbox">
                                    </td>
                                    <td>{{ $rating->user->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.product.show', $rating->product_id) }}">
                                            {{ $rating->product->name }}
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                        @endfor
                                    </td>
                                    <td>{{ $rating->review }}</td>
                                    <td class="text-center">{{ $rating->created_at }}</td>
                                    <td class="text-center">
                                        @if(!$rating->is_approved)
                                            <a href="{{ route('admin.rating.approve', $rating->id) }}"
                                                class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> Duyệt
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.rating.delete', $rating->id) }}" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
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

            // Approve selected ratings
            $('#approve-selected').click(function () {
                var selectedIds = $('.checkbox:checked').map(function () {
                    return this.value;
                }).get();

                if (selectedIds.length === 0) {
                    alert('Vui lòng chọn ít nhất một đánh giá để duyệt');
                    return;
                }

                if (confirm('Bạn có chắc muốn duyệt các đánh giá đã chọn?')) {
                    $.ajax({
                        url: '{{ route("admin.rating.approve-multiple") }}',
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
