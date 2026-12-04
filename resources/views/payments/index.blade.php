@extends('layouts.app')

@section('title', 'Pembayaran')
@section('page-heading', 'Pembayaran')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pembayaran</h4>
        <p class="text-muted mb-0">Daftar transaksi yang belum lunas.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Invoice</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $index => $order)
                            <tr>
                                <td>{{ $orders->firstItem() + $index }}</td>
                                <td>{{ $order->invoice_number }}</td>
                                <td>{{ $order->customer->name ?? '-' }}</td>
                                <td>{{ $order->order_date->format('d-m-Y') }}</td>
                                <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        Belum Bayar
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-cash"></i>
                                        Proses Pembayaran
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Tidak ada transaksi yang belum lunas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection