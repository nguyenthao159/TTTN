@extends('layouts.admin')
@section('title', 'Thùng rác đánh giá')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Thùng rác đánh giá</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.rating.index') }}">Quản lý đánh giá</a></li>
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
                        <a href="{{ route('admin.rating.index') }}" class="btn btn-sm btn-info">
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
                            <th class="text-center">Sản phẩm</th>
                            <th class="text-center" style="width:100px;">Đánh giá</th>
                            <th class="text-center">Nhận xét</th>
                            <th class="text-center" style="width:160px;">Ngày xóa</th>
                            <th class="text-center" style="width:200px;">Chức năng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ratings as $rating)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $rating->user->name }}</td>
                            <td>
                                <a href="{{ route('admin.product.show', $rating->product_id) }}">
                                    {{ $rating->product->name }}
                                </a>
                            </td>
                            <td class="text-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                @endfor
                            </td>
                            <td>{{ $rating->review }}</td>
                            <td class="text-center">{{ $rating->deleted_at }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.rating.restore', $rating->id) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-undo"></i> Khôi phục
                                </a>
                                <form action="{{ route('admin.rating.destroy', $rating->id) }}"
                                      method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa vĩnh viễn đánh giá này?')">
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
    $(document).ready(function() {
        $('#myTable').DataTable();
    });
</script>
@endsection
