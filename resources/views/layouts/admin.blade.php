<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>@yield('title', 'Admin - Sneaker Store')</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
rel="stylesheet" crossorigin="anonymous" />

<style>
    body {
        font-family: "Inter", sans-serif;
        background-color: #f1f1f1;
    }

    /* Sidebar White-Grey */
    .sidebar {
        min-height: 100vh;
        width: 240px;
        background: #ffffff;
        border-right: 1px solid #e0e0e0;
        padding: 25px 20px;
    }

    .sidebar .brand {
        font-size: 1.4rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        display: block;
    }

    .sidebar .nav-link {
        font-size: 1rem;
        font-weight: 500;
        color: #555;
        margin: 6px 0;
        padding: 8px 10px;
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: #e9e9e9;
        color: #000 !important;
    }

    /* Content Layout */
    .content-wrapper {
        margin-left: 240px;
        padding: 20px 30px;
    }

    nav {
        background: white;
        border-radius: 12px;
        padding: 12px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }

    .admin-name {
        font-size: 1rem;
        font-weight: 600;
        margin-right: 10px;
        color: #444;
    }

    .img-profile {
        width: 42px;
        height: 42px;
        object-fit: cover;
    }

    .content-box {
        background: white;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        min-height: 80vh;
    }

    /* Footer */
    footer {
        text-align: center;
        padding: 14px 0;
        background: #ffffff;
        border-top: 1px solid #ddd;
        color: #777;
    }
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar position-fixed">
    <a href="{{ route('admin.home.index') }}" class="brand text-decoration-none">
        Admin Panel 🛠️
    </a>
    <hr>

    <ul class="nav flex-column">
        <li><a href="{{ route('admin.home.index') }}" class="nav-link {{ request()->routeIs('admin.home.index') ? 'active' : '' }}">Dashboard</a></li>
        <li><a href="{{ route('admin.product.index') }}" class="nav-link {{ request()->routeIs('admin.product.index') ? 'active' : '' }}">Products</a></li>
        <a href="{{ route('home.index') }}" class="btn btn-dark fw-bold w-100 mt-4">
            ↩ Về Trang chủ
        </a>
    </ul>

</div>

<!-- Content -->
<div class="content-wrapper">

    <nav class="d-flex justify-content-between align-items-center">
        <div>
            @if (request()->routeIs('admin.product.edit'))
                <a href="{{ route('admin.product.index') }}" class="btn btn-outline-dark btn-sm fw-semibold">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>
            @endif
        </div>

        <div class="d-flex align-items-center">
            <span class="admin-name">Admin</span>
            <img class="rounded-circle img-profile" src="{{ asset('/img/logo.png') }}">
        </div>
    </nav>

    <div class="content-box">
        @yield('content')
    </div>
</div>

<footer>
    © {{ date('Y') }} ShoeZone Admin — akaTTK ✅
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
crossorigin="anonymous"></script>
</body>
</html>
