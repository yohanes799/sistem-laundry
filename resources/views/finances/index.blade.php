
@extends('layouts.app')

@section('title', 'Rekap Keuangan')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="fw-bold mb-1">Rekap Keuangan</h4>

        <p class="text-muted mb-0">
            Laporan pendapatan dan kondisi keuangan laundry.
        </p>
    </div>

    <a href="{{ route('finances.print', request()->query()) }}"
       target="_blank"
       class="btn btn-success">

        <i class="bi bi-printer"></i>
        Cetak Laporan

    </a>

</div>


    {{-- FILTER PERIODE --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-funnel"></i>
                Filter Periode Keuangan
            </h6>
        </div>

        <div class="card-body">

            <form action="{{ route('finances.index') }}" method="GET">

                <div class="row g-3">

                    {{-- PILIH PERIODE --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Jenis Periode
                        </label>

                        <select name="period"
                                id="period"
                                class="form-select">

                            <option value="daily"
                                {{ $period == 'daily' ? 'selected' : '' }}>
                                Harian
                            </option>

                            <option value="weekly"
                                {{ $period == 'weekly' ? 'selected' : '' }}>
                                Mingguan
                            </option>

                            <option value="monthly"
                                {{ $period == 'monthly' ? 'selected' : '' }}>
                                Bulanan
                            </option>

                            <option value="custom"
                                {{ $period == 'custom' ? 'selected' : '' }}>
                                Custom / Pilih Tanggal
                            </option>

                        </select>

                    </div>


                   {{-- TANGGAL HARIAN DAN MINGGUAN --}}
                        <div class="col-md-4 period-field"
                            data-period="daily,weekly">

                            <label class="form-label">
                                Pilih Tanggal
                            </label>

                            <input type="date"
                                name="date"
                                class="form-control"
                                value="{{ request('date', now()->format('Y-m-d')) }}">

                            <small class="text-muted">
                                Untuk mingguan, tanggal yang dipilih akan menentukan minggu
                                Senin sampai Minggu.
                            </small>

                        </div>


                    {{-- BULANAN --}}
                    <div class="col-md-4 period-field"
                         data-period="monthly">

                        <label class="form-label">
                            Pilih Bulan
                        </label>

                        <input type="month"
                               name="month"
                               class="form-control"
                               value="{{ request('month', now()->format('Y-m')) }}">

                    </div>


                    {{-- CUSTOM --}}
                    <div class="col-md-4 period-field"
                         data-period="custom">

                        <label class="form-label">
                            Tanggal Mulai
                        </label>

                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ request('start_date') }}">

                    </div>

                    <div class="col-md-4 period-field"
                         data-period="custom">

                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ request('end_date') }}">

                    </div>

                </div>


                {{-- TOMBOL --}}
                <div class="mt-3 d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Terapkan Filter
                    </button>

                    <a href="{{ route('finances.index') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset

                    </a>

                </div>

            </form>


            {{-- ERROR VALIDASI --}}
            @if ($errors->any())

                <div class="alert alert-danger mt-3 mb-0">

                    <strong>Terjadi kesalahan:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

        </div>
    </div>


    {{-- PERIODE AKTIF --}}
    <div class="alert alert-info">
        <i class="bi bi-calendar-check"></i>

        Menampilkan laporan:
        <strong>{{ $periodLabel }}</strong>
    </div>


    {{-- RINGKASAN KEUANGAN --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Total Transaksi
                    </p>

                    <h4 class="fw-bold mb-0">
                        {{ number_format($totalTransactions, 0, ',', '.') }}
                    </h4>

                    <small class="text-muted">
                        Seluruh transaksi dalam periode
                    </small>

                </div>

            </div>

        </div>


        {{-- TOTAL NILAI TRANSAKSI --}}
        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Total Nilai Transaksi
                    </p>

                    <h5 class="fw-bold mb-0">
                        Rp {{ number_format($totalTransactionValue, 0, ',', '.') }}
                    </h5>

                    <small class="text-muted">
                        Lunas dan belum lunas
                    </small>

                </div>

            </div>

        </div>


        {{-- PENDAPATAN --}}
        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Pendapatan Diterima
                    </p>

                    <h5 class="fw-bold text-success mb-0">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h5>

                    <small class="text-muted">
                        {{ $paidOrders }} transaksi lunas
                    </small>

                </div>

            </div>

        </div>


        {{-- PIUTANG --}}
        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Total Piutang
                    </p>

                    <h5 class="fw-bold text-danger mb-0">
                        Rp {{ number_format($totalReceivable, 0, ',', '.') }}
                    </h5>

                    <small class="text-muted">
                        {{ $unpaidOrders }} transaksi belum lunas
                    </small>

                </div>

            </div>

        </div>

    </div>


    {{-- GRAFIK PENDAPATAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h6 class="fw-bold mb-0">
                <i class="bi bi-bar-chart-line"></i>
                Grafik Pendapatan
            </h6>

            <small class="text-muted">
                {{ $periodLabel }}
            </small>

        </div>

        <div class="card-body">

            <div style="height: 350px;">
                <canvas id="financeChart"></canvas>
            </div>

        </div>

    </div>


    {{-- TABEL TRANSAKSI --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h6 class="fw-bold mb-0">
                <i class="bi bi-receipt"></i>
                Detail Transaksi Keuangan
            </h6>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No</th>
                            <th>Nomor Invoice</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Transaksi</th>
                            <th>Status Pembayaran</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transactions as $order)

                            <tr>

                                <td>
                                    {{ $transactions->firstItem() + $loop->index }}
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

                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    Tidak ada transaksi pada periode ini.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="mt-3">

                {{ $transactions->links() }}

            </div>

        </div>

    </div>

</div>


{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    // =====================================
    // FILTER PERIODE
    // =====================================

    const periodSelect = document.getElementById('period');

    const periodFields = document.querySelectorAll('.period-field');

    function updatePeriodFields() {

        const selectedPeriod = periodSelect.value;

        periodFields.forEach(function(field) {

            const allowedPeriods = field.dataset.period.split(',');

            field.style.display =
                allowedPeriods.includes(selectedPeriod) ? 'block' : 'none';

        });

    }

    periodSelect.addEventListener('change', updatePeriodFields);

    updatePeriodFields();


    // =====================================
    // GRAFIK PENDAPATAN
    // =====================================

    const financeLabels = @json($monthlyLabels);

    const financeData = @json($monthlyRevenueChart);

    const financeCanvas = document.getElementById('financeChart');

    new Chart(financeCanvas, {

        type: 'bar',

        data: {

            labels: financeLabels,

            datasets: [{

                label: 'Pendapatan Diterima',

                data: financeData,

                backgroundColor: 'rgba(25, 135, 84, 0.7)',

                borderColor: 'rgba(25, 135, 84, 1)',

                borderWidth: 1,

                borderRadius: 5

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: true
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID')
                                    .format(context.raw);

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        callback: function(value) {

                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID')
                                    .format(value);

                        }

                    }

                }

            }

        }

    });

</script>

@endsection
