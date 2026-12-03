
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan Transaksi Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            background: #fff;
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
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .report-header h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .report-header p {
            margin: 4px 0;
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
            padding: 12px;
            border-radius: 5px;
        }

        .summary-card h4 {
            font-size: 12px;
            margin: 0 0 8px;
            color: #555;
        }

        .summary-card p {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
        }

        h3 {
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

        .footer {
            margin-top: 25px;
            font-size: 11px;
            text-align: right;
        }

        .print-button {
            margin-bottom: 20px;
            padding: 10px 18px;
            border: none;
            background: #198754;
            color: white;
            cursor: pointer;
            border-radius: 5px;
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

            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }

        @media screen and (max-width: 700px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

<div class="report-container">

    <button class="print-button" onclick="window.print()">
        Cetak Laporan
    </button>

    <div class="report-header">
        <h1>LAPORAN TRANSAKSI LAUNDRY</h1>
        <p>Sistem Manajemen Laundry</p>

        <p>
            Periode:
            {{ $validated['start_date'] ?? 'Semua Tanggal' }}
            -
            {{ $validated['end_date'] ?? 'Semua Tanggal' }}
        </p>

        <p>
            Dicetak pada:
            {{ now()->format('d-m-Y H:i') }}
        </p>
    </div>

    <div class="summary">

        <div class="summary-card">
            <h4>Total Transaksi</h4>
            <p>{{ $totalOrders }}</p>
        </div>

        <div class="summary-card">
            <h4>Total Nilai Transaksi</h4>
            <p>Rp {{ number_format($totalTransaction, 0, ',', '.') }}</p>
        </div>

        <div class="summary-card">
            <h4>Total Pembayaran Lunas</h4>
            <p>Rp {{ number_format($totalPaid, 0, ',', '.') }}</p>
        </div>

        <div class="summary-card">
            <h4>Total Belum Dibayar</h4>
            <p>Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</p>
        </div>

    </div>

    <h3>Detail Transaksi</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Invoice</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status Laundry</th>
                <th>Status Pembayaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>{{ $order->invoice_number }}</td>

                    <td>{{ $order->customer->name ?? '-' }}</td>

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
                        {{ $order->payment_status == 'paid' ? 'Lunas' : 'Belum Dibayar' }}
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

    <div class="footer">
        <p>Dokumen Laporan Transaksi Laundry</p>
    </div>

</div>

</body>
</html>
