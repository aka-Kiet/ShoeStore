@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')
<style>
    .product-detail-card {
        padding: 25px;
        border: none;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .product-image {
        width: 100%;
        height: 350px;
        object-fit: contain;
        background: #f9f9f9;
        border-radius: 16px;
    }
    .product-title {
        font-weight: 700;
        font-size: 1.8rem;
        color: #111;
    }
    .product-price {
        font-size: 1.6rem;
        font-weight: 700;
        color: #ff8c00;
        margin: 10px 0;
    }
    .product-rating {
        font-size: 1.1rem;
        color: #ffc107;
        font-weight: bold;
    }
    .size-btn {
        border: 2px solid #ccc;
        border-radius: 12px;
        width: 50px;
        height: 45px;
        margin: 4px;
        cursor: pointer;
        background: white;
        font-weight: 600;
        transition: 0.2s;
    }
    .size-btn:hover {
        border-color: #ff8c00;
        color: #ff8c00;
    }
    .add-cart-btn {
        width: 100%;
        background: #ff8c00;
        color: white;
        padding: 14px 0;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 30px;
        border: none;
        margin-top: 20px;
        transition: 0.25s;
    }
    .add-cart-btn:hover {
        opacity: 0.85;
        color: #fff;
    }
</style>

<div class="product-detail-card">
    <div class="row align-items-center">
        
        <!-- Hình ảnh -->
        <div class="col-md-5 mb-3">
            <img src="{{ asset('/storage/'.$viewData['product']->getImage()) }}" class="product-image" alt="{{ $viewData['product']->getName() }}">
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-7">
            
            <h2 class="product-title">{{ $viewData["product"]->getName() }}</h2>

            <p class="product-rating">
                ⭐⭐⭐⭐⭐ (100 đánh giá)
            </p>

            <div class="product-price">
                {{ number_format($viewData["product"]->getPrice(), 0, ',', '.') }} VNĐ
            </div>

            <p>{{ $viewData["product"]->getDescription() }}</p>

            <h6 class="mt-3 mb-2">Chọn size</h6>
            <div>
                @for ($i = 36; $i <= 44; $i++)
                    <button class="size-btn">{{ $i }}</button>
                @endfor
            </div>

            {{-- <button class="add-cart-btn">Thêm vào giỏ hàng 🛒</button> --}}
            <p class="card-text">
                <form method="POST" action="{{ route('cart.add', ['id' => $viewData['product']->getId()])}}">
                    <div class="row">
                        @csrf
                        <div class="col-auto">
                            <div class="input-group col-auto">
                                <div class="input-group-text">Quantity</div>
                                <input type="number" min="1" max="10" class="form-control quanity-input" name="quantity" value="1"/>
                            </div>
                        </div>
                        <div class="col-auto">
                            <button class="btn bg-primary text-white" type="submit">Add to cart</button>
                        </div>
                    </div>
                </form>
            </p>

        </div>
    </div>
</div>
@endsection
