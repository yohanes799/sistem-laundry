<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total seluruh transaksi
        $totalOrders = Order::count();

        // 2. Total pendapatan dari transaksi yang sudah lunas
        $totalRevenue = Order::where('payment_status', 'paid')
            ->sum('total_price');

        // 3. Total transaksi yang belum lunas
        $unpaidOrders = Order::where('payment_status', 'unpaid')
            ->count();

        // 4. Total pesanan yang masih diproses
        $processingOrders = Order::whereIn('status', [
            'received',
            'washing',
            'drying',
            'ironing',
            'ready',
        ])->count();

        // 5. Total transaksi hari ini
        $todayOrders = Order::whereDate('order_date', today())
            ->count();

        // 6. Mengambil 5 transaksi terbaru
        $recentOrders = Order::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // 7. Data pendapatan 6 bulan terakhir
        $monthlyLabels = [];
        $monthlyRevenue = [];

        for ($i = 5; $i >= 0; $i--) {

            $month = Carbon::now()->subMonths($i);

            $monthlyLabels[] = $month->format('M Y');

            $revenue = Order::where('payment_status', 'paid')
                ->whereYear('order_date', $month->year)
                ->whereMonth('order_date', $month->month)
                ->sum('total_price');

            $monthlyRevenue[] = (float) $revenue;
        }

        return view('dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'unpaidOrders',
            'processingOrders',
            'todayOrders',
            'recentOrders',
            'monthlyLabels',
            'monthlyRevenue'
        ));
    }
}