
@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('page-heading', 'Tambah Layanan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Tambah Layanan</h4>
    <p class="text-muted">
        Masukkan jenis layanan laundry yang tersedia.
    </p>
</div>

<div class="card table-card">
    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa input kamu:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('services.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Layanan
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Cuci Reguler"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Harga per Kg (Rp)
                </label>

                <input type="number"
                       name="price_per_kg"
                       class="form-control"
                       value="{{ old('price_per_kg') }}"
                       min="0.01"
                       step="0.01"
                       placeholder="Contoh: 7000"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Estimasi Pengerjaan (Hari)
                </label>

                <input type="number"
                       name="duration_days"
                       class="form-control"
                       value="{{ old('duration_days') }}"
                       min="1"
                       max="365"
                       placeholder="Contoh: 3"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Status Layanan
                </label>

                <select name="is_active" class="form-select" required>
                    <option value="1"
                        {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('is_active') === '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan Layanan
                </button>

                <a href="{{ route('services.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
