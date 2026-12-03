<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal dan status
        $validated = $request->validate([
            'start_date' => [
                'nullable',
                'date',
                'required_with:end_date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'status' => [
                'nullable',
                'in:received,washing,drying,ironing,ready,completed',
            ],

            'payment_status' => [
                'nullable',
                'in:paid,unpaid',
            ],
        ]);

        // Query dasar transaksi
        $query = Order::with('customer');

        // Filter tanggal mulai
        if (!empty($validated['start_date'])) {
            $query->whereDate(
                'order_date',
                '>=',
                $validated['start_date']
            );
        }

        // Filter tanggal akhir
        if (!empty($validated['end_date'])) {
            $query->whereDate(
                'order_date',
                '<=',
                $validated['end_date']
            );
        }

        // Filter status laundry
        if (!empty($validated['status'])) {
            $query->where(
                'status',
                $validated['status']
            );
        }

        // Filter status pembayaran
        if (!empty($validated['payment_status'])) {
            $query->where(
                'payment_status',
                $validated['payment_status']
            );
        }

        // Menghitung ringkasan berdasarkan hasil filter
        $totalOrders = (clone $query)->count();

        $totalTransaction = (clone $query)
            ->sum('total_price');

        $totalPaid = (clone $query)
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $totalUnpaid = (clone $query)
            ->where('payment_status', 'unpaid')
            ->sum('total_price');

        $unpaidOrders = (clone $query)
            ->where('payment_status', 'unpaid')
            ->count();

        // Mengambil data transaksi
        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', compact(
            'orders',
            'totalOrders',
            'totalTransaction',
            'totalPaid',
            'totalUnpaid',
            'unpaidOrders'
        ));
    }

    public function print(Request $request){
    $validated = $request->validate([
        'start_date' => ['nullable', 'date', 'required_with:end_date'],
        'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        'status' => ['nullable', 'in:received,washing,drying,ironing,ready,completed'],
        'payment_status' => ['nullable', 'in:paid,unpaid'],
    ]);

    $query = Order::with('customer');

    if (!empty($validated['start_date'])) {
        $query->whereDate('order_date', '>=', $validated['start_date']);
    }

    if (!empty($validated['end_date'])) {
        $query->whereDate('order_date', '<=', $validated['end_date']);
    }

    if (!empty($validated['status'])) {
        $query->where('status', $validated['status']);
    }

    if (!empty($validated['payment_status'])) {
        $query->where('payment_status', $validated['payment_status']);
    }

    $orders = $query->latest()->get();

    $totalOrders = $orders->count();

    $totalTransaction = $orders->sum('total_price');

    $totalPaid = $orders
        ->where('payment_status', 'paid')
        ->sum('total_price');

    $totalUnpaid = $orders
        ->where('payment_status', 'unpaid')
        ->sum('total_price');

    $unpaidOrders = $orders
        ->where('payment_status', 'unpaid')
        ->count();

    return view('reports.print', compact(
        'orders',
        'totalOrders',
        'totalTransaction',
        'totalPaid',
        'totalUnpaid',
        'unpaidOrders',
        'validated'
    ));
}
}