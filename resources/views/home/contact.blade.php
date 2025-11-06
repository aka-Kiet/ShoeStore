@extends('layouts.app')
@section('title', $viewData["title"])
@section('subtitle', "Hãy kết nối với chúng tôi")
@section('content')

<style>
    .contact-card {
        background: #fff;
        border-radius: 14px;
        padding: 30px 25px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
    }
    .contact-title {
        font-weight: 700;
        color: #111;
        margin-bottom: 20px;
    }
    .contact-icon {
        font-size: 2rem;
        margin-right: 10px;
        color: #ff8c00;
    }
    .contact-info {
        margin-bottom: 10px;
        font-size: 1rem;
    }
    .btn-contact {
        background-color: #ff8c00;
        border: none;
        font-weight: 600;
        padding: 10px 22px;
        border-radius: 25px;
        color: #fff;
        transition: 0.2s;
    }
    .btn-contact:hover {
        opacity: 0.85;
        color: #fff;
    }
</style>

<div class="container py-5">
    <div class="row g-4">
    
        <!-- Contact Form -->
        <div class="col-md-6">
            <div class="contact-card">
                <h3 class="contact-title">Gửi tin nhắn cho chúng tôi</h3>
                <form method="POST" action="#">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input type="text" name="name" required class="form-control" placeholder="Nhập họ tên...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" required class="form-control" placeholder="Nhập email...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nội dung</label>
                        <textarea name="message" rows="4" required class="form-control" placeholder="Nội dung liên hệ..."></textarea>
                    </div>
                    <button type="submit" class="btn-contact">Gửi ngay</button>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-md-6">
            <div class="contact-card">
                <h3 class="contact-title">Thông tin liên hệ</h3>

                <p class="contact-info">
                    <span class="contact-icon">📍</span>  
                    123 Sneaker Street, Quận 7, TP. Hồ Chí Minh
                </p>

                <p class="contact-info">
                    <span class="contact-icon">📞</span>  
                    0909 888 999
                </p>

                <p class="contact-info">
                    <span class="contact-icon">✉️</span>  
                    support@shoezone.vn
                </p>

                <p class="contact-info">
                    <span class="contact-icon">🕘</span>  
                    Thứ 2 - Chủ nhật: 8:00 - 22:00
                </p>

                <hr>

                <h5>Theo dõi chúng tôi:</h5>
                <p class="contact-info"> 
                    🌐 Facebook: facebook.com/ShoeZoneStore
                    <br>
                    📷 Instagram: @shoezone.vn
                </p>

            </div>
        </div>

    </div>
</div>

@endsection
