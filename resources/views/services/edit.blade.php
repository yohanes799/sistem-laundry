
@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('page-heading', 'Edit Layanan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Edit Layanan</h4>
    <p class="text-muted">
        Perbarui informasi layanan laundry.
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

        <form action="{{ route('services.update', $service->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Layanan
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $service->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Harga per Kg (Rp)
                </label>

                <input type="number"
                       name="price_per_kg"
                       class="form-control"
                       value="{{ old('price_per_kg', $service->price_per_kg) }}"
                       min="0.01"
                       step="0.01"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Estimasi Pengerjaan (Hari)
                </label>

                <input type="number"
                       name="duration_days"
                       class="form-control"
                       value="{{ old('duration_days', $service->duration_days) }}"
                       min="1"
                       max="365"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Status Layanan
                </label>

                <select name="is_active" class="form-select" required>
                    <option value="1"
                        {{ old('is_active', $service->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('is_active', $service->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Update Layanan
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
