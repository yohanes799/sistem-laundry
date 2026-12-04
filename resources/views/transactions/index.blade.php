@extends('layouts.app')

@section('title', 'Daftar Transaksi')
@section('page-heading', 'Daftar Transaksi')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Daftar Transaksi</h4>
        <p class="text-muted mb-0">Seluruh transaksi laundry.</p>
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
                            <th>Status Laundry</th>
                            <th>Status Pembayaran</th>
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
                                    <span class="badge bg-info text-dark">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($order->payment_status === 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Bayar</span>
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
                                    Belum ada transaksi.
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