<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Menampilkan form transaksi
    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('customers', 'services'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id' => ['required', 'exists:services,id'],
            'weight' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string'],
        ]);

        // Pastikan layanan masih aktif
        $service = Service::where('is_active', true)
            ->findOrFail($validated['service_id']);

        $weight = (float) $validated['weight'];
        $price = (float) $service->price_per_kg;
        $subtotal = round($weight * $price, 2);

        DB::transaction(function () use (
            $validated,
            $service,
            $weight,
            $price,
            $subtotal
        ) {
            $order = Order::create([
                'invoice_number' => (string) Str::uuid(),
                'customer_id' => $validated['customer_id'],
                'order_date' => now()->toDateString(),
                'status' => 'received',
                'payment_status' => 'unpaid',
                'total_price' => $subtotal,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Ubah nomor sementara menjadi nomor invoice
            $order->update([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' .
                    str_pad($order->id, 5, '0', STR_PAD_LEFT),
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'service_id' => $service->id,
                'service_name' => $service->name,
                'price_per_kg' => $price,
                'weight' => $weight,
                'subtotal' => $subtotal,
            ]);
        });

        return redirect()
            ->route('orders.create')
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    // Menampilkan daftar transaksi
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Menampilkan detail transaksi
    public function show(Order $order)
    {
        $order->load(['customer', 'details']);

        return view('orders.show', compact('order'));
    }


    // Mengubah status laundry
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:received,washing,drying,ironing,ready,completed'
            ],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Status laundry berhasil diperbarui!');
    }

}