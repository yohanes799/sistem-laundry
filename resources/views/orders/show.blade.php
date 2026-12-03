
@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('page-heading', 'Detail Transaksi')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- LANJUTAN KONTEN DETAIL TRANSAKSI --}}

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4>Detail Transaksi</h4>

        <div class="d-flex gap-2">

            <button type="button"
                    onclick="window.print()"
                    class="btn btn-success">

                <i class="bi bi-printer"></i>
                Cetak Struk

            </button>

            <a href="{{ route('orders.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali

            </a>

        </div>

    </div>

    {{-- DETAIL STRUK --}}
    <div class="card shadow-sm" id="receipt">

        <div class="card-body p-4">

            {{-- HEADER STRUK --}}
            <div class="text-center mb-4">

                <h3>LAUNDRY SYSTEM</h3>

                <p class="text-muted">
                    Bukti Transaksi Laundry
                </p>

                <hr>

            </div>

            {{-- INFORMASI TRANSAKSI --}}
            <div class="row mb-4">

                <div class="col-md-6">

                    <p>
                        <strong>No. Invoice:</strong><br>
                        {{ $order->invoice_number }}
                    </p>

                    <p>
                        <strong>Tanggal:</strong><br>
                        {{ $order->order_date->format('d-m-Y') }}
                    </p>

                </div>

                <div class="col-md-6">

                    <p>
                        <strong>Nama Pelanggan:</strong><br>
                        {{ $order->customer->name ?? '-' }}
                    </p>

                    <p>
                        <strong>No. Telepon:</strong><br>
                        {{ $order->customer->phone ?? '-' }}
                    </p>

                </div>

            </div>

            {{-- RINCIAN LAYANAN --}}
            <h5>Rincian Layanan</h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-light">

                        <tr>
                            <th>Layanan</th>
                            <th>Harga / KG</th>
                            <th>Berat</th>
                            <th>Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($order->details as $detail)

                            <tr>

                                <td>
                                    {{ $detail->service_name }}
                                </td>

                                <td>
                                    Rp{{ number_format($detail->price_per_kg, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $detail->weight }} KG
                                </td>

                                <td>
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada rincian layanan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="3" class="text-end">
                                Total Pembayaran
                            </th>

                            <th>
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>


{{-- STATUS DAN PEMBAYARAN --}}
<div class="row mt-4">

    <div class="col-md-6">

        <p>
            <strong>Status Laundry:</strong>

            @php
                $statusLabels = [
                    'received' => 'Diterima',
                    'washing' => 'Sedang Dicuci',
                    'drying' => 'Sedang Dikeringkan',
                    'ironing' => 'Sedang Disetrika',
                    'ready' => 'Siap Diambil',
                    'completed' => 'Selesai',
                ];
            @endphp

            <span class="badge bg-info">
                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
            </span>
        </p>

        <p>
            <strong>Status Pembayaran:</strong>

            @if ($order->payment_status == 'paid')

                <span class="badge bg-success">
                    Lunas
                </span>

            @else

                <span class="badge bg-warning text-dark">
                    Belum Bayar
                </span>

            @endif
        </p>

    </div>

    <div class="col-md-6">

        <p>
            <strong>Catatan:</strong><br>
            {{ $order->notes ?? '-' }}
        </p>

    </div>

</div>

<hr>

                {{-- FORM UPDATE STATUS LAUNDRY --}}
                <div class="card border-primary mt-4 mb-4 no-print">

                    <div class="card-header bg-primary text-white">
                        <strong>
                            <i class="bi bi-arrow-repeat"></i>
                            Update Status Laundry
                        </strong>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('orders.updateStatus', $order->id) }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label for="status" class="form-label">
                                    Pilih Status Laundry
                                </label>

                                <select name="status"
                                        id="status"
                                        class="form-select"
                                        required>

                                    @foreach ($statusLabels as $value => $label)

                                        <option value="{{ $value }}"
                                            {{ $order->status == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('status')
                                    <div class="text-danger mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i>
                                Simpan Perubahan
                            </button>

                        </form>

                    </div>

                </div>

                {{-- FORM UPDATE STATUS PEMBAYARAN --}}
<div class="card border-success mt-4 mb-4 no-print">

    <div class="card-header bg-success text-white">
        <strong>
            <i class="bi bi-cash-coin"></i>
            Update Status Pembayaran
        </strong>
    </div>

    <div class="card-body">

        <form action="{{ route('orders.updatePaymentStatus', $order->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label for="payment_status" class="form-label">
                    Pilih Status Pembayaran
                </label>

                <select name="payment_status"
                        id="payment_status"
                        class="form-select"
                        required>

                    <option value="unpaid"
                        {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>
                        Belum Bayar
                    </option>

                    <option value="paid"
                        {{ $order->payment_status == 'paid' ? 'selected' : '' }}>
                        Lunas
                    </option>

                </select>

                @error('payment_status')
                    <div class="text-danger mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i>
                Simpan Status Pembayaran
            </button>

        </form>

    </div>

</div>

                <div class="col-md-6">

                    <p>
                        <strong>Catatan:</strong><br>
                        {{ $order->notes ?? '-' }}
                    </p>

                </div>

            </div>

            <hr>

            {{-- FOOTER --}}
            <div class="text-center mt-4">

                <p>
                    Terima kasih telah menggunakan layanan kami.
                </p>

                <small>
                    Mohon simpan struk ini sebagai bukti transaksi.
                </small>

            </div>

        </div>

    </div>

</div>

{{-- PRINT CSS --}}
<style>

    @media print {

        body * {
            visibility: hidden;
        }

        #receipt,
        #receipt * {
            visibility: visible;
        }

        #receipt {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
        }

        .sidebar,
        .topbar,
        button,
        .btn {
            display: none !important;
        }

        @page {
            size: A4;
            margin: 15mm;
        }

    }

</style>

@endsection
