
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
