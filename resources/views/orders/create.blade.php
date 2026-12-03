@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Buat Transaksi Laundry</h4>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Pelanggan</label>

                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} - {{ $customer->phone }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Layanan</label>

                    <select name="service_id" id="service_id"
                        class="form-select" required>

                        <option value="">-- Pilih Layanan --</option>

                        @foreach ($services as $service)
                            <option
                                value="{{ $service->id }}"
                                data-price="{{ $service->price_per_kg }}"
                                {{ old('service_id') == $service->id ? 'selected' : '' }}>

                                {{ $service->name }}
                                - Rp{{ number_format($service->price_per_kg, 0, ',', '.') }}/kg

                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Berat Cucian (KG)</label>

                    <input
                        type="number"
                        name="weight"
                        id="weight"
                        class="form-control"
                        step="0.01"
                        min="0.01"
                        value="{{ old('weight') }}"
                        placeholder="Contoh: 3.5"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimasi Total Harga</label>

                    <input
                        type="text"
                        id="total_price"
                        class="form-control"
                        value="Rp0"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan (Opsional)</label>

                    <textarea
                        name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Contoh: Pisahkan pakaian putih">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>

                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

<script>
    const serviceSelect = document.getElementById('service_id');
    const weightInput = document.getElementById('weight');
    const totalPrice = document.getElementById('total_price');

    function calculateTotal() {
        const selectedService = serviceSelect.options[serviceSelect.selectedIndex];

        const price = Number(selectedService.dataset.price || 0);
        const weight = Number(weightInput.value || 0);

        const total = price * weight;

        totalPrice.value = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(total);
    }

    serviceSelect.addEventListener('change', calculateTotal);
    weightInput.addEventListener('input', calculateTotal);

    calculateTotal();
</script>

@endsection