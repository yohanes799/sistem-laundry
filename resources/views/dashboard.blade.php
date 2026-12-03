
@extends('layouts.app')

@section('title', 'Dashboard Laundry')

@section('page-heading', 'Dashboard')

@section('content')

    <!-- Welcome -->
    <div class="mb-4">
        <h3 class="fw-bold">Selamat Datang di LaundryKu 👋</h3>
        <p class="text-muted">
            Berikut ringkasan operasional laundry hari ini.
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">

        <!-- Total Order -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Order</p>
                        <h3 class="fw-bold mb-0">128</h3>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <small class="text-muted mt-3">Total transaksi contoh</small>
            </div>
        </div>

        <!-- Active Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Order Diproses</p>
                        <h3 class="fw-bold mb-0">18</h3>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                </div>
                <small class="text-muted mt-3">Sedang dikerjakan</small>
            </div>
        </div>

        <!-- Ready Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Siap Diambil</p>
                        <h3 class="fw-bold mb-0">7</h3>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <small class="text-muted mt-3">Menunggu pelanggan</small>
            </div>
        </div>

        <!-- Revenue -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Pendapatan Hari Ini</p>
                        <h4 class="fw-bold mb-0">Rp850.000</h4>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
                <small class="text-muted mt-3">Data contoh / dummy</small>
            </div>
        </div>

    </div>

    <!-- Recent Orders -->
    <div class="card table-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Order Terbaru</h5>
                <button class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Order</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>LD-001</td>
                            <td>Andi</td>
                            <td>Cuci Komplit</td>
                            <td>3 kg</td>
                            <td>Rp21.000</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Dicuci
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>LD-002</td>
                            <td>Budi</td>
                            <td>Express</td>
                            <td>2 kg</td>
                            <td>Rp20.000</td>
                            <td>
                                <span class="badge bg-info">
                                    Dikeringkan
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>LD-003</td>
                            <td>Siti</td>
                            <td>Cuci Setrika</td>
                            <td>5 kg</td>
                            <td>Rp35.000</td>
                            <td>
                                <span class="badge bg-success">
                                    Siap Diambil
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>LD-004</td>
                            <td>Rina</td>
                            <td>Cuci Komplit</td>
                            <td>4 kg</td>
                            <td>Rp28.000</td>
                            <td>
                                <span class="badge bg-secondary">
                                    Diterima
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

@endsection
