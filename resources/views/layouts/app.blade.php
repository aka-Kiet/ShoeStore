{{-- <!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>@yield('title', 'Online Store')</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
rel="stylesheet" crossorigin="anonymous" />

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f5f7fa;
    }
    .navbar {
        background-color: #1E90FF !important;
    }
    .navbar-brand, .nav-link {
        font-weight: 500 !important;
    }
    .masthead {
        background: linear-gradient(135deg, #007bff, #00b4d8);
        color: #ffffff;
        padding: 50px 0;
    }
    footer {
        background-color: #1E90FF;
        color: #fff;
        text-align: center;
        padding: 15px 0;
        margin-top: 30px;
    }
</style>

</head>
<body>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">ShoeStore🔥⚡💧</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav"
        aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="#">Home</a>
                <a class="nav-link" href="#">About</a>
            </div>
        </div>
    </div>
</nav>

<header class="masthead text-center">
    <div class="container">
        <h2 class="fw-semibold">@yield('subtitle', 'Welcome to Our Store')</h2>
    </div>
</header>

<!-- Content -->
<div class="container my-5">
    @yield('content')
</div>

<!-- Footer -->
<footer>
    <p class="mb-0">© {{ date('Y') }} Online Store. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
crossorigin="anonymous"></script>

</body>
</html> --}}
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>@yield('title', 'ShoeStore')</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
rel="stylesheet" crossorigin="anonymous" />

<style>
    :root {
        --primary-color: #111;
        --accent-color: #ff8c00;
        --light-bg: #f2f2f2;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--light-bg);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .navbar {
        background-color: var(--primary-color) !important;
    }
    .navbar-brand {
        color: var(--accent-color) !important;
        font-weight: 700;
        font-size: 1.25rem;
    }
    .nav-link {
        color: #fff !important;
        margin-left: 10px;
        font-weight: 500;
    }
    .nav-link:hover {
        color: var(--accent-color) !important;
    }

    .masthead {
        background: #1e1d1d;
        text-align: center;
        color: var(--accent-color);
        padding: 30px 0;
        border-bottom: 4px solid var(--accent-color);
    }

    footer {
        background-color: var(--primary-color);
        color: #fff;
        text-align: center;
        padding: 15px 0;
        margin-top: auto;
        font-weight: bolder;
    }
</style>

</head>
<body>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand" href="#">ShoeZone⚡</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav"
        aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="{{ route('home.index' )}}">Home</a>
                <a class="nav-link" href="{{ route('product.index') }}">Products</a>
                <a class="nav-link" href="{{ route('home.about') }}">About</a>
                <a class="nav-link" href="{{ route('home.contact') }}">Contact</a>
                <a class="nav-link active" href="{{ route('cart.index') }}">Cart</a>
                <div class="vr bg-white mx-2 d-none d-lg-block"></div>
@guest
<a class="nav-link active" href="{{ route('login')
}}">Login</a>
<a class="nav-link active" href="{{ route('register')
}}">Register</a>
@else
<form id="logout" action="{{ route('logout') }}"
method="POST">
<a role="button" class="nav-link active"
onclick="document.getElementById('logout').submit();">Logout</a>
@csrf
</form>
@endguest
            </div>
        </div>
    </div>
</nav>

<header class="masthead">
    <h2 class="fw-semibold">@yield('subtitle', 'Premium Shoes For Everyone')</h2>
</header>

<!-- Content -->
<div class="container my-5">
    @yield('content')
</div>

<!-- Footer (Sticky) -->
<footer>
    <p class="mb-0">© {{ date('Y') }} ShoeStore. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
crossorigin="anonymous"></script>

</body>
</html>
