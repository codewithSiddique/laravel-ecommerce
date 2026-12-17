<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - MyStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">MyStore</a>
    </div>
</nav>

<div class="container my-5">
    <div class="row">

        <div class="col-md-6">
            <img src="{{ $product->image }}"
                 alt="{{ $product->name }}"
                 class="img-fluid rounded">
        </div>

        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>

            <p class="text-muted">
                Category: {{ $product->category->name }}
            </p>

            <h3 class="text-success">
                Rs. {{ number_format($product->price, 2) }}
            </h3>

            <p>{{ $product->description ?? 'No description available.' }}</p>

            <p>
                <strong>Available Stock:</strong>
                {{ $product->stock }}
            </p>

            <a href="{{ route('index') }}" class="btn btn-secondary">
                Back to Home
            </a>

        </div>

    </div>
</div>

</body>
</html>