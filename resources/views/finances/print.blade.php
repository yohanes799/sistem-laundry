<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Keuangan Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #222;
            margin: 0;
            padding: 30px;
        }

        .report-container {
            width: 100%;
            max-width: 1100px;
            margin: auto;
        }

        .report-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .report-header h1 {
            font-size: 24px;
            margin: 0 0 8px;
        }

        .report-header p {
            margin: 5px 0;
            font-size: 13px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }

        .summary-card {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 14px;
        }

        .summary-card h4 {
            font-size: 12px;
            font-weight: normal;
            color: #555;
            margin: 0 0 10px;
        }

        .summary-card p {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .summary-card .success {
            color: #198754;
        }

        .summary-card .danger {
            color: #dc3545;
        }

        .section-title {
            font-size: 16px;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #999;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .status-paid {
            color: #198754;
            font-weight: bold;
        }

        .status-unpaid {
            color: #dc3545;
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            font-size: 11px;
            text-align: right;
        }

        .print-button {
            margin-bottom: 20px;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            background: #198754;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        @media print {
            body {
                padding: 0;
            }

            .report-container {
                max-width: none;
            }

            .print-button {
                display: none !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }

        @media screen and (max-width: 700px) {
            body {
                padding: 15px;
            }

            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="report-container">

    {{-- TOMBOL CETAK --}}
    <button class="print-button" onclick="window.print()">
        Cetak Laporan
    </button>


    {{-- HEADER LAPORAN --}}
    <div class="report-header">

        <h1>LAPORAN KEUANGAN LAUNDRY</h1>

        <p>Sistem Manajemen Laundry</p>

        <p>
            Periode Laporan:
            <strong>{{ $periodLabel }}</strong>
        </p>

        <p>
            Tanggal Cetak:
            {{ now()->format('d-m-Y H:i') }}
        </p>

    </div>


    {{-- RINGKASAN KEUANGAN --}}
    <div class="summary">

        <div class="summary-card">

            <h4>Total Transaksi</h4>

            <p>
                {{ number_format($totalTransactions, 0, ',', '.') }}
            </p>

        </div>


        <div class="summary-card">

            <h4>Total Nilai Transaksi</h4>

            <p>
                Rp {{ number_format($totalTransactionValue, 0, ',', '.') }}
            </p>

        </div>


        <div class="summary-card">

            <h4>Pendapatan Diterima</h4>

            <p class="success">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>

            <small>
                {{ $paidCount }} transaksi lunas
            </small>

        </div>


        <div class="summary-card">

            <h4>Total Piutang</h4>

            <p class="danger">
                Rp {{ number_format($totalReceivable, 0, ',', '.') }}
            </p>

            <small>
                {{ $unpaidCount }} transaksi belum lunas
            </small>

        </div>

    </div>


    {{-- DETAIL TRANSAKSI --}}
    <h3 class="section-title">
        Detail Transaksi Keuangan
    </h3>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th width="40">No</th>
                    <th>Nomor Invoice</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal Transaksi</th>
                    <th>Total Transaksi</th>
                    <th>Status Laundry</th>
                    <th>Status Pembayaran</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($orders as $order)

                    <tr>

                        <td class="text-center">
                            {{ $loop->iteration }}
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
                            {{ ucfirst($order->status) }}
                        </td>

                        <td>

                            @if ($order->payment_status == 'paid')

                                <span class="status-paid">
                                    Lunas
                                </span>

                            @else

                                <span class="status-unpaid">
                                    Belum Dibayar
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center">
                            Tidak ada transaksi pada periode ini.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- FOOTER --}}
    <div class="footer">

        <p>
            Dokumen Laporan Keuangan Laundry
        </p>

        <p>
            Dicetak secara otomatis oleh Sistem Manajemen Laundry
        </p>

    </div>

</div>

</body>
</html>
