
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - My E-Commerce Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">
            My E-Commerce Store
        </a>

        <a href="{{ route('cart.index') }}" class="btn btn-outline-light">
            Back to Cart
        </a>
    </div>
</nav>

<div class="container my-5">

    <h2 class="mb-4">Checkout</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <!-- Customer Information -->
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">Delivery Information</h4>

                    <form action="{{ route('checkout.placeOrder') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                name="customer_name"
                                class="form-control"
                                value="{{ old('customer_name') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea
                                name="address"
                                class="form-control"
                                rows="4"
                                required
                            >{{ old('address') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>

                            <input
                                type="text"
                                class="form-control"
                                value="Cash on Delivery"
                                readonly
                            >
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Place Order
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <!-- Order Summary -->
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">Your Order</h4>

                    @foreach($cart as $item)

                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <strong>{{ $item['name'] }}</strong>

                                <div class="text-muted">
                                    Quantity: {{ $item['quantity'] }}
                                </div>
                            </div>

                            <div>
                                Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}
                            </div>

                        </div>

                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>Grand Total</strong>

                        <strong>
                            Rs. {{ number_format($total, 2) }}
                        </strong>
                    </div>

                    <p class="text-muted mt-3 mb-0">
                        Payment will be collected when your order is delivered.
                    </p>

                </div>
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
