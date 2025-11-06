{{-- @extends('layouts.admin');
@section('title', $viewData["title"]);
@section('content')

<div class="card mb-4">
    <div class="card-header">Create Products</div>
    <div class="card-body">
        @if($errors->any())
            <ul class="alert alert-danger list-unstyled">
                @foreach($errors->all() as $errors)
                    <li>- {{ $errors }}</li>
                @endforeach
            </ul>
        @endif
        <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data"   >
            @csrf
                <div class="row">
                    <div class="col">
                        <div class="mb-3 row">
                            <label class="col-lg-2 col-md-6 col-sm-12 col-form-label">Name:</label>
                            <div class="col-lg-10 col-md-6 col-sm-12">
                                <input name="name" value="{{ old('name') }}" type="text" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3 row">
                            <label class="col-lg-2 col-md-6 col-sm-12 col-form-label">Price:</label>
                            <div class="col-lg-10 col-md-6 col-sm-12">
                                <input name="price" value="{{ old('price') }}" type="number" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3 row">
                            <label class="col-lg-2 col-md-6 col-sm-12 col-form-label">Image:</label>
                            <div class="col-lg-10 col-md-6 col-sm-12">
                                <input class="form-control" type="file" name="image">
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        &nbsp;
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Quản lý sản phẩm
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($viewData['products'] as $product)
                <tr>
                    <td>{{ $product->getId() }}</td>
                    <td>{{ $product->getName() }}</td>
                    <td>
                        <button class="btn btn-primary">
                            <i class="bi-pencil"></i>
                        </button>
                    </td>
                    <td>
                        <form action="{{ route('admin.product.delete', $product->getId()) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">
                                <i class="bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection --}}

@extends('layouts.admin')
@section('title', $viewData["title"])
@section('content')

<style>
    .table-hover tbody tr:hover {
        background-color: #f1f3f5;
    }
    .badge-price {
        background: #00B4D8 !important;
        font-size: 0.9rem;
        padding: 6px 10px;
        border-radius: 10px;
    }
    .img-thumbnail-admin {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
</style>

<div class="card mb-4 shadow-sm border-0 rounded-3">
    <div class="card-header bg-dark text-white fw-semibold">
        Thêm Sản Phẩm
    </div>
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="list-unstyled mb-0">
                    @foreach($errors->all() as $errors)
                        <li>• {{ $errors }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
        @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tên sản phẩm</label>
                    <input name="name" value="{{ old('name') }}" type="text" class="form-control rounded-pill" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Giá</label>
                    <input name="price" value="{{ old('price') }}" type="number" class="form-control rounded-pill">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hình ảnh</label>
                    <input class="form-control rounded-pill" type="file" name="image">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Mô tả sản phẩm</label>
                <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success px-4 py-2 fw-semibold rounded-pill">
                ➕ Thêm sản phẩm
            </button>
        </form>
    </div>
</div>


<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-secondary text-white fw-semibold">
        Danh sách sản phẩm
    </div>
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Sửa</th>
                    <th>Xoá</th>
                </tr>
            </thead>

            <tbody>
                @foreach($viewData['products'] as $product)
                <tr>
                    <td>
                        <img src="{{ asset('/storage/'.$product->getImage()) }}" class="img-thumbnail-admin" />
                    </td>
                    <td class="fw-medium">{{ $product->getName() }}</td>
                    <td>
                        <span class="badge-price text-white">
                            {{ number_format($product->getPrice(), 0, ',', '.') }} VNĐ
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.product.edit', ['id' => $product->getId() ])}}" class="btn btn-outline-dark rounded-pill px-3">
                             ✏️ Edit
                         </a>
                    </td>
                    <td>
                        <form action="{{ route('admin.product.delete', $product->getId()) }}" method="POST"
                              onsubmit="return confirm('Bạn có chắc muốn xoá sản phẩm này?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger rounded-pill px-3">
                                🗑️ Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection
