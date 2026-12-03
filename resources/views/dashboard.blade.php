@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard Laundry')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="mb-1">Dashboard Laundry</h4>
        <p class="text-muted mb-0">
            Ringkasan informasi dan aktivitas operasional laundry.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Transaksi</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($totalOrders, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-receipt text-primary fs-3"></i>
                        </div>
                    </div>

                    <small class="text-muted">
                        Seluruh transaksi laundry
                    </small>
                </div>
            </div>
        </div>

        {{-- TOTAL PENDAPATAN --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pendapatan</p>
                            <h4 class="fw-bold mb-0 text-success">
                                Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-wallet2 text-success fs-3"></i>
                        </div>
                    </div>

                    <small class="text-muted">
                        Dari transaksi yang sudah lunas
                    </small>
                </div>
            </div>
        </div>

        {{-- BELUM LUNAS --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Belum Lunas</p>
                            <h3 class="fw-bold mb-0 text-warning">
                                {{ number_format($unpaidOrders, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clock-history text-warning fs-3"></i>
                        </div>
                    </div>

                    <small class="text-muted">
                        Transaksi belum dibayar
                    </small>
                </div>
            </div>
        </div>

        {{-- PESANAN DIPROSES --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pesanan Diproses</p>
                            <h3 class="fw-bold mb-0 text-info">
                                {{ number_format($processingOrders, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-arrow-repeat text-info fs-3"></i>
                        </div>
                    </div>

                    <small class="text-muted">
                        Pesanan belum selesai
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- TRANSAKSI HARI INI --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-1">Transaksi Hari Ini</h6>
                <h3 class="fw-bold mb-0">
                    {{ number_format($todayOrders, 0, ',', '.') }} Transaksi
                </h3>
            </div>

            <div class="bg-primary bg-opacity-10 p-3 rounded">
                <i class="bi bi-calendar-check text-primary fs-3"></i>
            </div>
        </div>
    </div>

    {{-- GRAFIK PENDAPATAN --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-bar-chart-line"></i>
                Grafik Pendapatan
            </h5>

            <small class="text-muted">
                Pendapatan transaksi lunas selama 6 bulan terakhir
            </small>
        </div>

        <div class="card-body">
            <div style="height: 320px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="bi bi-clock-history"></i>
                Transaksi Terbaru
            </h5>

            <a href="{{ route('orders.index') }}"
               class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status Laundry</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($recentOrders as $order)

                            @php
                                $statusLabels = [
                                    'received' => 'Diterima',
                                    'washing' => 'Sedang Dicuci',
                                    'drying' => 'Sedang Dikeringkan',
                                    'ironing' => 'Sedang Disetrika',
                                    'ready' => 'Siap Diambil',
                                    'completed' => 'Selesai',
                                ];

                                $statusColors = [
                                    'received' => 'secondary',
                                    'washing' => 'primary',
                                    'drying' => 'info',
                                    'ironing' => 'warning',
                                    'ready' => 'success',
                                    'completed' => 'success',
                                ];
                            @endphp

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $order->invoice_number }}</strong>
                                </td>

                                <td>
                                    {{ $order->customer->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $order->order_date->format('d-m-Y') }}
                                </td>

                                <td>
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if ($order->payment_status == 'paid')
                                        <span class="badge bg-success">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox fs-2 text-muted"></i>

                                    <p class="text-muted mb-0 mt-2">
                                        Belum ada transaksi.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const labels = @json($monthlyLabels);
    const revenueData = @json($monthlyRevenue);

    const ctx = document.getElementById('revenueChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Pendapatan',

                data: revenueData,

                backgroundColor: 'rgba(13, 110, 253, 0.7)',

                borderColor: 'rgba(13, 110, 253, 1)',

                borderWidth: 1,

                borderRadius: 6
            }]
        },

        options: {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp' + new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            }
        }
    });

</script>

@endsection