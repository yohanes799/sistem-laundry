<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        // =====================================
        // 1. VALIDASI FILTER
        // =====================================

        $validated = $request->validate([
            'period' => [
                'nullable',
                'in:daily,weekly,monthly,custom'
            ],

            'date' => [
                'nullable',
                'date',
                'required_if:period,daily,weekly'
            ],

            'month' => [
                'nullable',
                'date_format:Y-m',
                'required_if:period,monthly'
            ],

            'start_date' => [
                'nullable',
                'date',
                'required_if:period,custom'
            ],

            'end_date' => [
                'nullable',
                'date',
                'required_if:period,custom',
                'after_or_equal:start_date'
            ],
        ]);


        // =====================================
        // 2. MENENTUKAN PERIODE
        // =====================================

        $period = $validated['period'] ?? 'monthly';

        switch ($period) {

            // FILTER HARIAN
            case 'daily':

                $selectedDate = Carbon::parse(
                    $validated['date'] ?? today()
                );

                $startDate = $selectedDate->copy()->startOfDay();
                $endDate = $selectedDate->copy()->endOfDay();

                $periodLabel = 'Harian - ' .
                    $selectedDate->format('d-m-Y');

                break;


            // FILTER MINGGUAN
            case 'weekly':

                $selectedDate = Carbon::parse(
                    $validated['date'] ?? today()
                );

                $startDate = $selectedDate->copy()->startOfWeek(Carbon::MONDAY);
                $endDate = $selectedDate->copy()->endOfWeek(Carbon::SUNDAY);

                $periodLabel = 'Mingguan (' .
                    $startDate->format('d-m-Y') .
                    ' sampai ' .
                    $endDate->format('d-m-Y') .
                    ')';

                break;


            // FILTER BULANAN
            case 'monthly':

                $selectedMonth = $validated['month']
                    ?? now()->format('Y-m');

                $monthDate = Carbon::createFromFormat(
                    'Y-m-d',
                    $selectedMonth . '-01'
                );

                $startDate = $monthDate->copy()->startOfMonth();
                $endDate = $monthDate->copy()->endOfMonth();

                $periodLabel = 'Bulanan - ' .
                    $monthDate->translatedFormat('F Y');

                break;


            // FILTER CUSTOM
            case 'custom':

                $startDate = Carbon::parse(
                    $validated['start_date']
                )->startOfDay();

                $endDate = Carbon::parse(
                    $validated['end_date']
                )->endOfDay();

                $periodLabel = 'Custom (' .
                    $startDate->format('d-m-Y') .
                    ' sampai ' .
                    $endDate->format('d-m-Y') .
                    ')';

                break;

        }


        // =====================================
        // 3. QUERY TRANSAKSI SESUAI PERIODE
        // =====================================

        $query = Order::query()
            ->whereBetween('order_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ]);


        // =====================================
        // 4. TOTAL SELURUH TRANSAKSI
        // =====================================

        $totalTransactions = (clone $query)->count();

        $totalTransactionValue = (clone $query)
            ->sum('total_price');


        // =====================================
        // 5. TOTAL PENDAPATAN LUNAS
        // =====================================

        $totalRevenue = (clone $query)
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $paidOrders = (clone $query)
            ->where('payment_status', 'paid')
            ->count();


        // =====================================
        // 6. TOTAL PIUTANG
        // =====================================

        $totalReceivable = (clone $query)
            ->where('payment_status', 'unpaid')
            ->sum('total_price');

        $unpaidOrders = (clone $query)
            ->where('payment_status', 'unpaid')
            ->count();


        // =====================================
        // 7. DATA GRAFIK PENDAPATAN
        // =====================================

        $dailyRevenue = (clone $query)
            ->where('payment_status', 'paid')
            ->selectRaw('DATE(order_date) as report_date, SUM(total_price) as revenue')
            ->groupBy('report_date')
            ->orderBy('report_date')
            ->pluck('revenue', 'report_date');

        $chartRevenueByDate = $dailyRevenue->toArray();

        $monthlyLabels = [];
        $monthlyRevenueChart = [];

        $datePeriod = CarbonPeriod::create(
            $startDate->copy()->startOfDay(),
            $endDate->copy()->startOfDay()
        );

        foreach ($datePeriod as $date) {

            $dateKey = $date->format('Y-m-d');

            $monthlyLabels[] = $date->format('d/m');

            $monthlyRevenueChart[] = (float) (
                $chartRevenueByDate[$dateKey] ?? 0
            );
        }


        // =====================================
        // 8. RIWAYAT TRANSAKSI
        // =====================================

        $transactions = (clone $query)
            ->with('customer')
            ->latest('order_date')
            ->paginate(10)
            ->withQueryString();


        // =====================================
        // 9. KIRIM DATA KE VIEW
        // =====================================

        return view('finances.index', compact(
            'period',
            'periodLabel',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalTransactionValue',
            'totalRevenue',
            'paidOrders',
            'totalReceivable',
            'unpaidOrders',
            'monthlyLabels',
            'monthlyRevenueChart',
            'transactions'
        ));
    }


    public function print(Request $request)
{
    // =====================================
    // 1. VALIDASI FILTER
    // =====================================

    $validated = $request->validate([
        'period' => ['nullable', 'in:daily,weekly,monthly,custom'],

        'date' => [
            'nullable',
            'date',
            'required_if:period,daily,weekly'
        ],

        'month' => [
            'nullable',
            'date_format:Y-m',
            'required_if:period,monthly'
        ],

        'start_date' => [
            'nullable',
            'date',
            'required_if:period,custom'
        ],

        'end_date' => [
            'nullable',
            'date',
            'required_if:period,custom',
            'after_or_equal:start_date'
        ],
    ]);


    // =====================================
    // 2. MENENTUKAN PERIODE LAPORAN
    // =====================================

    $period = $validated['period'] ?? 'monthly';

    switch ($period) {

        case 'daily':

            $selectedDate = Carbon::parse(
                $validated['date'] ?? today()
            );

            $startDate = $selectedDate->copy()->startOfDay();
            $endDate = $selectedDate->copy()->endOfDay();

            $periodLabel = 'Harian - ' .
                $selectedDate->format('d-m-Y');

            break;


        case 'weekly':

            $selectedDate = Carbon::parse(
                $validated['date'] ?? today()
            );

            $startDate = $selectedDate->copy()->startOfWeek(Carbon::MONDAY);
            $endDate = $selectedDate->copy()->endOfWeek(Carbon::SUNDAY);

            $periodLabel = 'Mingguan (' .
                $startDate->format('d-m-Y') .
                ' sampai ' .
                $endDate->format('d-m-Y') .
                ')';

            break;


        case 'monthly':

            $selectedMonth = $validated['month']
                ?? now()->format('Y-m');

            $monthDate = Carbon::createFromFormat(
                'Y-m-d',
                $selectedMonth . '-01'
            );

            $startDate = $monthDate->copy()->startOfMonth();
            $endDate = $monthDate->copy()->endOfMonth();

            $periodLabel = 'Bulanan - ' .
                $monthDate->translatedFormat('F Y');

            break;


        case 'custom':

            $startDate = Carbon::parse(
                $validated['start_date']
            )->startOfDay();

            $endDate = Carbon::parse(
                $validated['end_date']
            )->endOfDay();

            $periodLabel = 'Custom (' .
                $startDate->format('d-m-Y') .
                ' sampai ' .
                $endDate->format('d-m-Y') .
                ')';

            break;
    }


    // =====================================
    // 3. MENGAMBIL TRANSAKSI
    // =====================================

    $orders = Order::with('customer')
        ->whereBetween('order_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
        ->latest('order_date')
        ->get();


    // =====================================
    // 4. MENGHITUNG RINGKASAN
    // =====================================

    $totalTransactions = $orders->count();

    $totalTransactionValue = $orders->sum('total_price');

    $paidOrders = $orders->where('payment_status', 'paid');

    $unpaidOrders = $orders->where('payment_status', 'unpaid');

    $totalRevenue = $paidOrders->sum('total_price');

    $totalReceivable = $unpaidOrders->sum('total_price');

    $paidCount = $paidOrders->count();

    $unpaidCount = $unpaidOrders->count();


    // =====================================
    // 5. MENAMPILKAN HALAMAN CETAK
    // =====================================

    return view('finances.print', compact(
        'orders',
        'periodLabel',
        'startDate',
        'endDate',
        'totalTransactions',
        'totalTransactionValue',
        'totalRevenue',
        'totalReceivable',
        'paidCount',
        'unpaidCount'
    ));
}

}