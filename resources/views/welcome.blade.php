<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | ShopEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            background-color: #343a40;
            color: #fff;
            position: fixed;
            width: 220px;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .content {
            margin-left: 230px;
            padding: 20px;
        }
    </style>
</head>

<body>

   
    <a href="{{ route('logout') }}">Logout</a>


    {{-- Sidebar --}}
    <div class="sidebar">
        <h4 class="text-center mt-3 fw-bold text-warning">ShopEase</h4>
        <hr>
        <a href="#">Dashboard</a>
        <a href="#">Orders</a>
        <a href="#">Products</a>
        <a href="#">Categories</a>
        <a href="#">Profile</a>
        <a href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="text-danger">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>

    {{-- Main Content --}}
    <div class="content">
        {{-- Navbar --}}
        <nav class="navbar navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <h1>Welcome Customer, {{ Auth::user()->name }}</h1>
                <div>
                    <a href="#" class="btn btn-outline-primary btn-sm">My Cart</a>
                    <a href="#" class="btn btn-outline-success btn-sm">Wishlist</a>
                </div>
            </div>
        </nav>

        {{-- Featured Banner --}}
        <div class="p-4 bg-primary text-white rounded mb-4">
            <h3>Black Friday Deals Are Live 🎉</h3>
            <p>Grab the hottest products at the best prices now!</p>
            <button class="btn btn-light btn-sm">Shop Now</button>
        </div>

        {{-- Product Section --}}
        <h4 class="fw-bold mb-3">Recommended for You</h4>
        <div class="row g-4">
            @foreach ([['img' => 'https://via.placeholder.com/200', 'name' => 'Smart Watch', 'price' => '$120'], ['img' => 'https://via.placeholder.com/200', 'name' => 'Headphones', 'price' => '$150'], ['img' => 'https://via.placeholder.com/200', 'name' => 'Wireless Mouse', 'price' => '$45'], ['img' => 'https://via.placeholder.com/200', 'name' => 'Nike Sneakers', 'price' => '$220']] as $p)
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <img src="{{ $p['img'] }}" class="card-img-top" alt="{{ $p['name'] }}">
                        <div class="card-body text-center">
                            <h6 class="card-title">{{ $p['name'] }}</h6>
                            <p class="text-muted">{{ $p['price'] }}</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Add to Cart</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>

</html>
