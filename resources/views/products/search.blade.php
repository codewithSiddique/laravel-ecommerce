<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - MyStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">MyStore</a>
    </div>
</nav>

<div class="container my-5">

    <h2>Search Results</h2>

    <p>Showing results for: <strong>{{ $query }}</strong></p>

    <div class="row">

        @forelse($products as $product)

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if($product->image)
                        <img src="{{ $product->image }}"
                             class="card-img-top"
                             alt="{{ $product->name }}"
                             style="height: 220px; object-fit: cover;">
                    @endif

                    <div class="card-body">

                        <h5>{{ $product->name }}</h5>

                        <h6 class="text-success">
                            Rs. {{ number_format($product->price, 2) }}
                        </h6>

                        <a href="{{ route('products.show', $product->slug) }}"
                           class="btn btn-primary">
                            View Details
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <p class="text-muted">No products found matching your search.</p>

        @endforelse

    </div>

    <a href="{{ route('index') }}" class="btn btn-secondary">
        Back to Home
    </a>

</div>

</body>
</html>