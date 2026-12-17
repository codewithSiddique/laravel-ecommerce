
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - My E-Commerce Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">
            My E-Commerce Store
        </a>

        <a href="{{ route('index') }}" class="btn btn-outline-light">
            Continue Shopping
        </a>
    </div>
</nav>

<div class="container my-5">

    <h2 class="mb-4">My Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @php
        $total = 0;
    @endphp

    @if(count($cart) > 0)

        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($cart as $id => $item)

                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <tr>
                            <td>
                                @if($item['image'])
                                    <img src="{{ $item['image'] }}"
                                         alt="{{ $item['name'] }}"
                                         width="80"
                                         height="80"
                                         style="object-fit: cover;">
                                @else
                                    No Image
                                @endif
                            </td>

                            <td>{{ $item['name'] }}</td>

                            <td>
                                Rs. {{ number_format($item['price'], 2) }}
                            </td>
                           
                            {{-- remove  --}}
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                 @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Remove
                                    </button>
                                </form>
                            </td>


                            {{-- <td>{{ $item['quantity'] }}</td> --}}
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST">
                                    @csrf

                                    <div class="input-group" style="width: 140px;">
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            class="form-control"
                                            required
                                        >
                                    
                                        <button type="submit" class="btn btn-primary">
                                            Update
                                        </button>
                                    </div>
                             </form>
                            </td>

                            <td>
                                Rs. {{ number_format($subtotal, 2) }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="text-end">
            <h4>
                Grand Total:
                Rs. {{ number_format($total, 2) }}
            </h4>
            {{-- Proceed to Checkout (Coming Soon) --}}
            <a href="{{ route('checkout.index') }}" class="btn btn-success mt-3">
                Proceed to Checkout
            </a>
        </div>

    @else

        <div class="alert alert-info">
            Your shopping cart is empty.
        </div>

        <a href="{{ route('index') }}" class="btn btn-primary">
            Start Shopping
        </a>

    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
