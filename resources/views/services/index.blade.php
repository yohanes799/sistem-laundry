
@extends('layouts.app')

@section('title', 'Master Layanan')

@section('page-heading', 'Master Layanan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Master Layanan Laundry</h4>
        <p class="text-muted mb-0">
            Kelola jenis layanan, harga, dan estimasi pengerjaan.
        </p>
    </div>

    <a href="{{ route('services.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Layanan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card table-card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Layanan</th>
                        <th>Harga / Kg</th>
                        <th>Estimasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>
                                {{ $services->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $service->name }}
                            </td>

                            <td>
                                Rp{{ number_format($service->price_per_kg, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $service->duration_days }} hari
                            </td>

                            <td>
                                @if($service->is_active)
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('services.edit', $service->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('services.destroy', $service->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Belum ada layanan laundry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $services->links() }}
        </div>

    </div>
</div>

@endsection
