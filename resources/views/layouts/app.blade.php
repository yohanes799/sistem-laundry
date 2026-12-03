
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laundry Management')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
        }

        .brand {
            padding: 25px 20px;
            font-size: 22px;
            font-weight: bold;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            margin: 4px 12px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 16px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .table-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .brand span,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 14px 5px;
            }

            .main-content {
                margin-left: 70px;
                padding: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-droplet-fill text-info"></i>
            <span>LaundryKu</span>
        </div>

       <nav>
    <a href="/dashboard">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

<a href="{{ route('orders.create') }}">
    <i class="bi bi-receipt"></i>
    <span>Order Laundry</span>
</a>

    <a href="{{ route('services.index') }}">
        <i class="bi bi-tags"></i>
        <span>Master Layanan</span>
    </a>

    <a href="{{ route('customers.index') }}">
        <i class="bi bi-people"></i>
        <span>Pelanggan</span>
    </a>

    <a href="#">
        <i class="bi bi-arrow-repeat"></i>
        <span>Proses Laundry</span>
    </a>

    <a href="#">
        <i class="bi bi-cash-stack"></i>
        <span>Pembayaran</span>
    </a>

<a href="{{ route('reports.index') }}"
   class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">

    <i class="bi bi-file-earmark-bar-graph"></i>
    <span>Laporan</span>

</a>

    <a href="{{ route('orders.create') }}" class="nav-link">
        <i class="bi bi-receipt"></i>
        Transaksi Laundry
    </a>

    <a href="{{ route('orders.index') }}" class="nav-link">
        <i class="bi bi-receipt"></i>
        Daftar Transaksi
    </a>
    <a href="{{ route('finances.index') }}"
        class="nav-link {{ request()->routeIs('finances.*') ? 'active' : '' }}">
        <i class="bi bi-cash-coin"></i>
        <span>Keuangan</span>
    </a>

</nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Navbar -->
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">@yield('page-heading', 'Dashboard')</h5>
                <small class="text-muted">Laundry Management System</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-4 text-primary"></i>
                <div>
                    <small class="d-block fw-bold">Administrator</small>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </div>

        <!-- Dynamic Page Content -->
        @yield('content')

    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
