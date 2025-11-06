@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')
<style>
    .product-card {
        position: relative;
        border: none;
        background: #fff;
        border-radius: 20px;
        padding: 18px;
        transition: 0.35s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }
    .product-img-container {
        background: #f7f7f7;
        border-radius: 16px;
        padding: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 220px;
        overflow: hidden;
    }
    .product-card img {
        width: 90%;
        height: auto;
        transition: 0.3s ease-in-out;
    }
    .product-card:hover img {
        transform: scale(1.08);
    }
    .product-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #ff3b3b;
        color: #fff;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: .75rem;
        font-weight: 700;
    }
    .product-name {
        font-weight: 700;
        font-size: 1.1rem;
        margin-top: 10px;
        color: #111;
    }
    .product-rating {
        color: #ffc107;
        font-size: 1rem;
        margin-bottom: 2px;
    }
    .product-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #ff8c00;
        margin-bottom: 12px;
    }
    .product-btn {
        background-color: #ff8c00;
        border: none;
        font-weight: 700;
        padding: 9px 20px;
        border-radius: 30px;
        transition: 0.2s;
        text-decoration: none;
        color: #fff;
    }
    .product-btn:hover {
        opacity: 0.85;
        color: #fff;
    }
</style>

<div class="row">
    @foreach($viewData["products"] as $product)
    <div class="col-md-4 col-lg-3 mb-4 d-flex">
        <div class="product-card w-100 text-center">

            <!-- Badge giảm giá demo -->
            <span class="product-badge">-15%</span>

            <!-- Hình ảnh -->
            <div class="product-img-container">
                <img src="{{ asset('/storage/'.$product->getImage()) }}" alt="{{ $product['name'] }}">
            </div>

            <!-- Thông tin sản phẩm -->
            <p class="product-name">{{ $product->getName() }}</p>
            <p class="product-rating">⭐⭐⭐⭐⭐</p>
            <p class="product-price">{{ number_format($product->getPrice(), 0, ',', '.') }} VNĐ</p>

            <!-- Button -->
            <a href="{{ route('product.show', ['id' => $product->getId()]) }}" 
               class="product-btn">
                👟 Xem chi tiết
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection
