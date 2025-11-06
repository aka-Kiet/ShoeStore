@extends('layouts.app')
@section('title', $viewData["title"])

@section('content')

{{-- ✅ Hero Banner --}}
<section class="hero text-white text-center d-flex justify-content-center align-items-center mb-5"
style="background: linear-gradient(135deg, #292929, #111);
height: 280px; border-radius: 14px;">
    <div>
        <h1 class="fw-bold display-5">Bùng Nổ Phong Cách Cùng Sneaker</h1>
        <p class="opacity-75 mt-2">Khám phá ngay những mẫu giày mới nhất 🔥</p>
        <a href="{{ route('product.index') }}" class="btn btn-outline-light px-4 mt-3 fw-semibold rounded-pill">
            Mua Ngay
        </a>
    </div>
</section>

{{-- ✅ Categories --}}
<h3 class="fw-bold mb-3">Danh mục nổi bật</h3>
<div class="row mb-5">
    <div class="col-md-4 mb-3">
        <div class="p-3 bg-white rounded shadow-sm text-center">
            <img src="{{ asset('/img/shoe01.jpg') }}" class="img-fluid rounded" />
            <p class="mt-2 fw-semibold">Thể Thao</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="p-3 bg-white rounded shadow-sm text-center">
            <img src="{{ asset('/img/shoe02.jpg') }}" class="img-fluid rounded" />
            <p class="mt-2 fw-semibold">Chạy Bộ</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="p-3 bg-white rounded shadow-sm text-center">
            <img src="{{ asset('/img/shoe05.jpg') }}" class="img-fluid rounded" />
            <p class="mt-2 fw-semibold">Casual</p>
        </div>
    </div>
</div>

{{-- ✅ New arrivals / Featured products (tự động lấy từ DB nếu đã có) --}}
@if(isset($viewData["products"]) && count($viewData["products"]) > 0)
<h3 class="fw-bold mb-3">Sản phẩm mới về</h3>
<div class="row">
    @foreach($viewData["products"] as $product)
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded">
            <img src="{{ asset('/img/' . $product->getImage()) }}"
                 class="card-img-top p-3" style="height: 180px; object-fit: contain;">
            <div class="card-body text-center">
                <p class="fw-bold m-0">{{ $product->getName() }}</p>
                <p class="text-danger fw-bold">{{ number_format($product->getPrice(), 0, ',', '.') }} VNĐ</p>
                <a href="{{ route('product.show', $product->getId()) }}"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Xem chi tiết
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
