<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Confirmation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto" style="max-width: 750px;">

        <div class="card-body p-4">

            <div class="text-center mb-4">
                <h1 class="text-success">Order Placed Successfully!</h1>
                <p class="text-muted">Thank you for shopping with us.</p>
            </div>

            <hr>

            <h4>Order Information</h4>

            <p><strong>Order Number:</strong> #{{ $order->id }}</p>
            <p><strong>Order Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>

            <hr>

            <h4>Customer Details</h4>

            <p><strong>Name:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> {{ $order->email }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>

            <hr>

            <h4>Purchased Products</h4>

            <div class="table-responsive">
                <table class="table table-bordered mt-3">

                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>Rs. {{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rs. {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <h4 class="text-end mt-3">
                Total: Rs. {{ number_format($order->total_amount, 2) }}
            </h4>

            <hr>

            <div class="text-center">
                <a href="{{ route('index') }}" class="btn btn-primary">
                    Continue Shopping
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>