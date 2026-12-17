
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My E-Commerce Store</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .hero-section {
            min-height: 400px;
            display: flex;
            align-items: center;
            color: white;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.55),
                    rgba(0, 0, 0, 0.55)
                ),
                url('https://images.unsplash.com/photo-1441986300917-64674bd600d8')
                center center / cover no-repeat;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('index') }}">
                MyStore
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('index') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#products">
                            Products
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#categories">
                            Categories
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i>
                            Cart

                            @php
                                $cart = session()->get('cart', []);
                                $cartCount = array_sum(array_column($cart, 'quantity'));
                            @endphp

                            @if($cartCount > 0)
                                <span class="badge bg-danger">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="container text-center">

            <h1>Welcome to MyStore</h1>

            <p class="lead">
                Discover quality products at affordable prices.
            </p>

            <a href="#products" class="btn btn-primary">
                Shop Now
            </a>

            <!-- Search Form -->
            <form action="{{ route('products.search') }}"
                  method="GET"
                  class="mt-4">

                <div class="input-group">

                    <input
                        type="text"
                        name="query"
                        class="form-control"
                        placeholder="Search for products..."
                        required
                    >

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                </div>

            </form>

        </div>
    </section>


    <!-- Categories Section -->
    <section class="container my-5" id="categories">

        <h2 class="mb-4">Shop by Category</h2>

        <div class="row">

            @foreach($categories as $category)

                <div class="col-md-3 col-6 mb-3">

                    <a href="{{ route('category.show', $category->slug) }}"
                       class="btn btn-outline-dark w-100 py-3">

                        {{ $category->name }}

                    </a>

                </div>

            @endforeach

        </div>

    </section>


    <!-- Products Section -->
    <section class="container my-5" id="products">

        <h2 class="text-center mb-4">Our Latest Products</h2>

        <div class="row">

            @forelse($products as $product)

                <div class="col-md-4 col-lg-3 mb-4">

                    <div class="card h-100 shadow-sm">

                        <!-- Product Image -->
                        @if($product->image)

                            <img
                                src="{{ $product->image }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                                style="height: 220px; object-fit: cover;"
                            >

                        @else

                            <div class="bg-light d-flex align-items-center justify-content-center"
                                 style="height: 220px;">

                                <span class="text-muted">
                                    No image available
                                </span>

                            </div>

                        @endif

                        <!-- Product Information -->
                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $product->name }}
                            </h5>

                            <p class="text-muted">
                                {{ $product->category->name }}
                            </p>

                            <p class="card-text">
                                {{ $product->description }}
                            </p>

                            <h5 class="text-primary">
                                Rs. {{ number_format($product->price, 2) }}
                            </h5>

                            <p class="small text-muted">
                                Stock: {{ $product->stock }}
                            </p>

                            <a href="{{ route('products.show', $product->slug) }}"
                               class="btn btn-primary">

                                View Details
                            </a>

                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                            <button type="submit" class="btn btn-success mt-2 w-100">
                                Add to Cart
                            </button>
                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <p class="text-center">
                    No products available right now.
                </p>

            @endforelse

        </div>

    </section>


    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">

        <p class="mb-0">
            &copy; {{ date('Y') }} MyStore. All Rights Reserved.
        </p>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>
