
@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('page-heading', 'Daftar Transaksi Laundry')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="mb-1">Daftar Transaksi Laundry</h4>
            <p class="text-muted mb-0">
                Kelola seluruh transaksi laundry.
            </p>
        </div>

        <a href="{{ route('orders.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>
            Tambah Transaksi

        </a>

    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            <i class="bi bi-check-circle"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

        {{-- PENCARIAN DAN FILTER TRANSAKSI --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-funnel"></i>
                Pencarian dan Filter Transaksi
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('orders.index') }}" method="GET">

                <div class="row g-3">

                    {{-- PENCARIAN --}}
                    <div class="col-md-4">
                        <label for="search" class="form-label">
                            Cari Invoice / Pelanggan
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Masukkan invoice atau nama pelanggan"
                            value="{{ request('search') }}"
                        >
                    </div>

                    {{-- FILTER STATUS LAUNDRY --}}
                    <div class="col-md-3">
                        <label for="status" class="form-label">
                            Status Laundry
                        </label>

                        <select name="status" id="status" class="form-select">

                            <option value="">Semua Status</option>

                            <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>
                                Diterima
                            </option>

                            <option value="washing" {{ request('status') == 'washing' ? 'selected' : '' }}>
                                Sedang Dicuci
                            </option>

                            <option value="drying" {{ request('status') == 'drying' ? 'selected' : '' }}>
                                Sedang Dikeringkan
                            </option>

                            <option value="ironing" {{ request('status') == 'ironing' ? 'selected' : '' }}>
                                Sedang Disetrika
                            </option>

                            <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>
                                Siap Diambil
                            </option>

                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        </select>
                    </div>

                    {{-- FILTER PEMBAYARAN --}}
                    <div class="col-md-3">
                        <label for="payment_status" class="form-label">
                            Status Pembayaran
                        </label>

                        <select name="payment_status"
                                id="payment_status"
                                class="form-select">

                            <option value="">Semua Pembayaran</option>

                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                                Lunas
                            </option>

                            <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>
                                Belum Bayar
                            </option>

                        </select>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="col-md-2 d-flex align-items-end">

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                    </div>

                </div>

                {{-- RESET --}}
                <div class="mt-3">

                    <a href="{{ route('orders.index') }}"
                       class="btn btn-outline-secondary btn-sm">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset Filter

                    </a>

                </div>

            </form>

        </div>

    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-receipt"></i>
                Data Transaksi
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No</th>
                            <th>No. Invoice</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Status Laundry</th>
                            <th>Pembayaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($orders as $order)

                            <tr>

                                {{-- NOMOR --}}
                                <td>
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>

                                {{-- INVOICE --}}
                                <td>
                                    <span class="fw-semibold">
                                        {{ $order->invoice_number }}
                                    </span>
                                </td>

                                {{-- PELANGGAN --}}
                                <td>
                                    {{ $order->customer->name ?? '-' }}
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    {{ $order->order_date->format('d-m-Y') }}
                                </td>

                                {{-- TOTAL HARGA --}}
                                <td>
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                {{-- STATUS LAUNDRY --}}
                                <td>

                                    @php
                                        $statusColors = [
                                            'received' => 'secondary',
                                            'washing' => 'primary',
                                            'drying' => 'info',
                                            'ironing' => 'warning',
                                            'ready' => 'success',
                                            'completed' => 'success',
                                        ];

                                        $statusLabels = [
                                            'received' => 'Diterima',
                                            'washing' => 'Sedang Dicuci',
                                            'drying' => 'Sedang Dikeringkan',
                                            'ironing' => 'Sedang Disetrika',
                                            'ready' => 'Siap Diambil',
                                            'completed' => 'Selesai',
                                        ];

                                        $status = $order->status;
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$status] ?? 'secondary' }}">
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </span>

                                </td>

                                {{-- STATUS PEMBAYARAN --}}
                                <td>

                                    @if ($order->payment_status == 'paid')

                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i>
                                            Lunas
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock"></i>
                                            Belum Bayar
                                        </span>

                                    @endif

                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">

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

                                    <a href="{{ route('orders.create') }}"
                                       class="btn btn-sm btn-primary mt-2">

                                        Tambah Transaksi

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center mt-3">

                <small class="text-muted">

                    Menampilkan
                    {{ $orders->firstItem() ?? 0 }}
                    sampai
                    {{ $orders->lastItem() ?? 0 }}
                    dari
                    {{ $orders->total() }}
                    transaksi

                </small>

                <div>
                    {{ $orders->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
