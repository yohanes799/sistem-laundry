<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    // Menampilkan daftar layanan
    public function index()
    {
        $services = Service::latest()->paginate(10);

        return view('services.index', compact('services'));
    }

    // Menampilkan form tambah layanan
    public function create()
    {
        return view('services.create');
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:services,name',
            'price_per_kg' => 'required|numeric|min:0.01|max:99999999.99',
            'duration_days' => 'required|integer|min:1|max:365',
            'is_active' => 'required|boolean',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    // Memperbarui layanan
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services', 'name')->ignore($service->id),
            ],
            'price_per_kg' => 'required|numeric|min:0.01|max:99999999.99',
            'duration_days' => 'required|integer|min:1|max:365',
            'is_active' => 'required|boolean',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    // Menghapus layanan
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
