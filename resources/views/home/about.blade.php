@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')
<style>
    .about-section {
        background: #ffffff;
        border-radius: 14px;
        padding: 40px 25px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        line-height: 1.8;
        color: #333;
    }
    .about-title {
        font-weight: 700;
        font-size: 2rem;
        color: #111;
        margin-bottom: 20px;
        text-align: center;
    }
    .highlight-text {
        font-weight: 600;
        color: #ff8c00;
    }
    .about-icon {
        font-size: 3rem;
        color: #ff8c00;
        margin-bottom: 15px;
    }
    .feature-box {
        text-align: center;
        padding: 20px;
    }
</style>

<div class="container py-5">
    <div class="about-section mb-5">
        <h2 class="about-title">Về ShoeZone Store</h2>
        <p>
            Tại <span class="highlight-text">ShoeZone</span>, chúng tôi tin rằng đôi giày không đơn giản 
            chỉ là phụ kiện – mà là thứ giúp bạn tự tin bước đi và thể hiện cá tính riêng của mình.
        </p>
        <p>
            Bắt đầu từ niềm đam mê với sneaker và thời trang đường phố, chúng tôi xây dựng cửa hàng với 
            mục tiêu mang đến những đôi giày chất lượng, chính hãng, giá tốt nhất dành cho các bạn trẻ Việt Nam.
        </p>
        <p>
            Chúng tôi liên tục cập nhật xu hướng mới nhất từ Nike, Adidas, Puma, Converse,… 
            giúp bạn luôn nổi bật ở mọi nơi!
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4 feature-box">
            <div class="about-icon">👟</div>
            <h5>Sản phẩm đa dạng</h5>
            <p>Hàng trăm mẫu giày mới nhất, từ thể thao đến thời trang.</p>
        </div>
        <div class="col-md-4 feature-box">
            <div class="about-icon">✅</div>
            <h5>Cam kết chính hãng</h5>
            <p>100% sản phẩm có nguồn gốc rõ ràng và bảo hành đầy đủ.</p>
        </div>
        <div class="col-md-4 feature-box">
            <div class="about-icon">🚚</div>
            <h5>Giao hàng nhanh chóng</h5>
            <p>Giao hàng toàn quốc, kiểm tra hàng trước khi thanh toán.</p>
        </div>
    </div>

    <div class="text-center mt-5">
        <h4>Hãy đến với chúng tôi và chọn đôi giày phù hợp nhất cho bạn!</h4>
        <a href="{{ route('home.index') }}" class="btn btn-warning mt-3 px-4 py-2">
            Bắt đầu mua sắm ngay
        </a>
    </div>
</div>
@endsection
