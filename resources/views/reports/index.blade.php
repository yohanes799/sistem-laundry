
@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')

<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Transaksi</h4>
            <p class="text-muted mb-0">
                Lihat dan kelola laporan transaksi laundry.
            </p>
        </div>

        {{-- TOMBOL CETAK LAPORAN --}}
        <a href="{{ route('reports.print', request()->query()) }}"
           target="_blank"
           class="btn btn-success">

            <i class="bi bi-printer"></i>
            Cetak Laporan

        </a>
    </div>


    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- FILTER LAPORAN --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-funnel"></i>
                Filter Laporan
            </h6>
        </div>

        <div class="card-body">

            <form action="{{ route('reports.index') }}" method="GET">

                <div class="row g-3">

                    {{-- TANGGAL MULAI --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            Tanggal Mulai
                        </label>

                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ request('start_date') }}">
                    </div>


                    {{-- TANGGAL AKHIR --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ request('end_date') }}">
                    </div>


                    {{-- STATUS LAUNDRY --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            Status Laundry
                        </label>

                        <select name="status" class="form-select">

                            <option value="">Semua Status</option>

                            <option value="received"
                                {{ request('status') == 'received' ? 'selected' : '' }}>
                                Diterima
                            </option>

                            <option value="washing"
                                {{ request('status') == 'washing' ? 'selected' : '' }}>
                                Dicuci
                            </option>

                            <option value="drying"
                                {{ request('status') == 'drying' ? 'selected' : '' }}>
                                Dikeringkan
                            </option>

                            <option value="ironing"
                                {{ request('status') == 'ironing' ? 'selected' : '' }}>
                                Disetrika
                            </option>

                            <option value="ready"
                                {{ request('status') == 'ready' ? 'selected' : '' }}>
                                Siap Diambil
                            </option>

                            <option value="completed"
                                {{ request('status') == 'completed' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        </select>
                    </div>


                    {{-- STATUS PEMBAYARAN --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            Status Pembayaran
                        </label>

                        <select name="payment_status" class="form-select">

                            <option value="">Semua Pembayaran</option>

                            <option value="paid"
                                {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                                Lunas
                            </option>

                            <option value="unpaid"
                                {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>
                                Belum Dibayar
                            </option>

                        </select>
                    </div>

                </div>


                {{-- TOMBOL FILTER --}}
                <div class="mt-3 d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('reports.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset

                    </a>

                </div>

            </form>

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger mt-3 mb-0">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>


    {{-- RINGKASAN LAPORAN --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="text-muted small">
                        Total Transaksi
                    </div>

                    <h4 class="fw-bold mb-0">
                        {{ $totalOrders }}
                    </h4>

                </div>
            </div>
        </div>


        {{-- TOTAL NILAI TRANSAKSI --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="text-muted small">
                        Total Nilai Transaksi
                    </div>

                    <h4 class="fw-bold mb-0">
                        Rp {{ number_format($totalTransaction, 0, ',', '.') }}
                    </h4>

                </div>
            </div>
        </div>


        {{-- TOTAL LUNAS --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="text-muted small">
                        Total Pembayaran Lunas
                    </div>

                    <h4 class="fw-bold text-success mb-0">
                        Rp {{ number_format($totalPaid, 0, ',', '.') }}
                    </h4>

                </div>
            </div>
        </div>


        {{-- TOTAL BELUM LUNAS --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="text-muted small">
                        Total Belum Dibayar
                    </div>

                    <h4 class="fw-bold text-danger mb-0">
                        Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                    </h4>

                    <small class="text-muted">
                        {{ $unpaidOrders }} transaksi belum lunas
                    </small>

                </div>
            </div>
        </div>

    </div>


    {{-- TABEL LAPORAN --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">

            <h6 class="fw-bold mb-0">
                <i class="bi bi-table"></i>
                Data Laporan Transaksi
            </h6>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="50">No</th>
                            <th>Nomor Invoice</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Transaksi</th>
                            <th>Total Harga</th>
                            <th>Status Laundry</th>
                            <th>Status Pembayaran</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($orders as $order)

                            <tr>

                                <td>
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $order->invoice_number }}
                                </td>

                                <td>
                                    {{ $order->customer->name ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
                                </td>

                                <td>
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <td>

                                    @php
                                        $statusLabels = [
                                            'received' => 'Diterima',
                                            'washing' => 'Dicuci',
                                            'drying' => 'Dikeringkan',
                                            'ironing' => 'Disetrika',
                                            'ready' => 'Siap Diambil',
                                            'completed' => 'Selesai',
                                        ];

                                        $statusColors = [
                                            'received' => 'info',
                                            'washing' => 'primary',
                                            'drying' => 'warning',
                                            'ironing' => 'secondary',
                                            'ready' => 'success',
                                            'completed' => 'success',
                                        ];
                                    @endphp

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

                                        <span class="badge bg-danger">
                                            Belum Dibayar
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data transaksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="mt-3">

                {{ $orders->links() }}

            </div>

        </div>
    </div>

</div>

@endsection
