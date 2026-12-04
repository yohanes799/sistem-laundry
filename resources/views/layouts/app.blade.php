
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

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand {
            padding: 25px 20px;
            font-size: 22px;
            font-weight: bold;
        }

        .sidebar nav {
            flex: 1;
            padding-bottom: 80px;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            margin: 4px 12px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2563eb;
            color: white;
        }

        .sidebar a i {
            margin-right: 8px;
        }

        /* LOGOUT */
        .logout-area {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 16px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        /* STATISTICS CARD */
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

        /* TABLE CARD */
        .table-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
            }

            .sidebar .brand span,
            .sidebar a span {
                display: none;
            }

            .sidebar .brand {
                text-align: center;
                padding: 20px 5px;
            }

            .sidebar a {
                text-align: center;
                padding: 14px 5px;
            }

            .sidebar a i {
                margin-right: 0;
                font-size: 18px;
            }

            .sidebar .logout-area {
                padding: 12px 5px;
            }

            .sidebar .logout-area button {
                width: 100% !important;
                padding: 10px 0;
            }

            .sidebar .logout-area button span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
                padding: 12px;
            }

            .topbar {
                padding: 12px;
            }
        }
    </style>

</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- BRAND -->
        <div class="brand">
            <i class="bi bi-droplet-fill text-info"></i>
            <span>LaundryKu</span>
        </div>

        <nav>

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid"></i>
                <span>Dashboard</span>

            </a>

            <!-- ORDER LAUNDRY -->
            <a href="{{ route('orders.create') }}"
               class="{{ request()->routeIs('orders.create') ? 'active' : '' }}">

                <i class="bi bi-receipt"></i>
                <span>Order Laundry</span>

            </a>

            <!-- MASTER LAYANAN: ADMIN -->
            @if(auth()->user()->role === 'admin')

                <a href="{{ route('services.index') }}"
                   class="{{ request()->routeIs('services.*') ? 'active' : '' }}">

                    <i class="bi bi-tags"></i>
                    <span>Master Layanan</span>

                </a>

                <!-- MANAJEMEN PENGGUNA: ADMIN -->
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">

                    <i class="bi bi-person-gear"></i>
                    <span>Manajemen Pengguna</span>

                </a>

            @endif

            <!-- PELANGGAN -->
            <a href="{{ route('customers.index') }}"
               class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                <span>Pelanggan</span>

            </a>

            <!-- PROSES LAUNDRY -->
            <a href="{{ route('orders.index') }}"
               class="{{ request()->routeIs('orders.index') || request()->routeIs('orders.show') ? 'active' : '' }}">

                <i class="bi bi-arrow-repeat"></i>
                <span>Proses Laundry</span>

            </a>

            {{-- PEMBAYARAN --}}
            <a href="{{ route('payments.index') }}"
            class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">

                <i class="bi bi-cash-stack"></i>
                <span>Pembayaran</span>

            </a>

            {{-- DAFTAR TRANSAKSI --}}
            <a href="{{ route('transactions.index') }}"
            class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">

                <i class="bi bi-receipt"></i>
                <span>Daftar Transaksi</span>

            </a>

            <!-- LAPORAN DAN KEUANGAN: ADMIN -->
            @if(auth()->user()->role === 'admin')

                <a href="{{ route('reports.index') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">

                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan</span>

                </a>

                <a href="{{ route('finances.index') }}"
                   class="{{ request()->routeIs('finances.*') ? 'active' : '' }}">

                    <i class="bi bi-cash-coin"></i>
                    <span>Keuangan</span>

                </a>

            @endif

        </nav>

        <!-- LOGOUT -->
        <div class="logout-area">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="btn btn-outline-light w-100">

                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>

                </button>

            </form>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0">
                    @yield('page-heading', 'Dashboard')
                </h5>

                <small class="text-muted">
                    Laundry Management System
                </small>
            </div>

            <!-- INFORMASI PENGGUNA -->
            <div class="d-flex align-items-center gap-2">

                <i class="bi bi-person-circle fs-4 text-primary"></i>

                <div>

                    <small class="d-block fw-bold">
                        {{ auth()->user()->name }}
                    </small>

                    <small class="text-muted">
                        {{ ucfirst(auth()->user()->role) }}
                    </small>

                </div>

            </div>

        </div>


        <!-- NOTIFIKASI GLOBAL -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        <!-- DYNAMIC PAGE CONTENT -->
        @yield('content')

    </main>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
