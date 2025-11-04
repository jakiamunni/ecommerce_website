<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEase | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">ShopEase</a>
            <ul class="navbar-nav ms-auto">
                @if(Auth::check())
                    {{-- <li class="nav-item"><a href="{{ route('welcome') }}" class="nav-link">Dashboard</a></li> --}}
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                           class="nav-link text-danger">Logout</a>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                @else
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Login</a></li>
                    <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Register</a></li>
                @endif
            </ul>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="bg-light py-5 text-center">
        <div class="container">
            <h1 class="display-4 fw-bold text-primary">Welcome to <span class="text-dark">ShopEase</span></h1>
            <p class="lead text-muted">Discover the latest trends, deals, and best-quality products.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary btn-lg mt-3">Shop Now</a>
        </div>
    </section>

    {{-- Product Showcase --}}
    <div class="container py-5">
        <h2 class="fw-bold mb-4">Featured Products</h2>
        <div class="row g-4">
            @foreach ([
                ['img' => 'https://via.placeholder.com/200', 'name' => 'Smart Watch', 'price' => '$120'],
                ['img' => 'https://via.placeholder.com/200', 'name' => 'Bluetooth Speaker', 'price' => '$80'],
                ['img' => 'https://via.placeholder.com/200', 'name' => 'Headphones', 'price' => '$150'],
                ['img' => 'https://via.placeholder.com/200', 'name' => 'iPhone 15', 'price' => '$999'],
            ] as $product)
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <img src="{{ $product['img'] }}" class="card-img-top" alt="{{ $product['name'] }}">
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $product['name'] }}</h5>
                        <p class="text-muted">{{ $product['price'] }}</p>
                        <a href="{{ route('shop') }}" class="btn btn-outline-primary btn-sm">Buy Now</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3">
        <small>© {{ date('Y') }} ShopEase | All Rights Reserved</small>
    </footer>
</body>
</html>
