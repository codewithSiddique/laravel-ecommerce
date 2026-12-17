
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - My Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white min-vh-100 p-4">
            <h4 class="mb-4">My Store Admin</h4>

            <ul class="nav flex-column">

                <li class="nav-item mb-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item mb-3">
                    <a href="{{ route('admin.products.index') }}" class="text-white text-decoration-none">
                        Products
                    </a>
                </li>

                <li class="nav-item mb-3">
                    <span class="text-secondary">Categories (Coming Soon)</span>
                </li>

                <li class="nav-item mb-3">
                    <span class="text-secondary">Orders (Coming Soon)</span>
                </li>

                <li class="nav-item mb-3">
                    <a href="{{ route('index') }}" class="text-white text-decoration-none">
                        Visit Store
                    </a>
                </li>

            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">

            <h2 class="mb-4">Admin Dashboard</h2>

            <div class="row g-4">

                <!-- Total Products -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Total Products</h6>
                            <h2>{{ $totalProducts }}</h2>
                            <a href="{{ route('admin.products.index') }}">Manage Products</a>
                        </div>
                    </div>
                </div>

                <!-- Total Categories -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Total Categories</h6>
                            <h2>{{ $totalCategories }}</h2>
                            <span class="text-muted">Coming Soon</span>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Total Orders</h6>
                            <h2>{{ $totalOrders }}</h2>
                            <span class="text-muted">Coming Soon</span>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="text-muted">Total Revenue</h6>
                            <h4>Rs. {{ number_format($totalRevenue, 2) }}</h4>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
