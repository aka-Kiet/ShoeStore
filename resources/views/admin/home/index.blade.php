@extends('layouts.admin')
@section('title', $viewData['title'])

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-dark">Dashboard</h3>
    <p class="text-muted">Tổng quan nhanh Sneaker Store 👟</p>
</div>

<div class="row g-4">

    <!-- Sản phẩm -->
    <div class="col-xl-4 col-md-6">
        <div class="p-4 rounded shadow-sm border bg-white d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-semibold mb-1">Sản phẩm</h5>
                <h3 class="fw-bold text-primary">{{ count($viewData['products']) }}</h3>
            </div>
            <div class="display-5 text-primary">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>

    <!-- Đơn hàng -->
    <div class="col-xl-4 col-md-6">
        <div class="p-4 rounded shadow-sm border bg-white d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-semibold mb-1">Đơn hàng</h5>
                <h3 class="fw-bold text-success">12</h3>
            </div>
            <div class="display-5 text-success">
                <i class="bi bi-cart-check"></i>
            </div>
        </div>
    </div>

    <!-- Doanh thu -->
    <div class="col-xl-4 col-md-6">
        <div class="p-4 rounded shadow-sm border bg-white d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-semibold mb-1">Doanh thu</h5>
                <h3 class="fw-bold text-danger">$1,250</h3>
            </div>
            <div class="display-5 text-danger">
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Section -->
<div class="mt-5">
    <h5 class="fw-bold">📈 Tình hình gần đây</h5>
    <p class="text-muted">Đây là thông tin mô phỏng — bạn có thể bổ sung dữ liệu thật sau.</p>
    <div class="border rounded p-4 bg-white shadow-sm text-center text-muted">
        Chưa có nhiều dữ liệu để hiển thị 📉  
        Hãy thêm sản phẩm hoặc đơn hàng để theo dõi thống kê!
    </div>
</div>

@endsection
