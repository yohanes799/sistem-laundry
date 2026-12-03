
@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('page-heading', 'Tambah Pelanggan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Tambah Pelanggan</h4>
    <p class="text-muted">
        Masukkan informasi pelanggan baru.
    </p>
</div>

@include('customers.form', [
    'action' => route('customers.store'),
    'method' => 'POST',
    'buttonText' => 'Simpan Pelanggan',
    'customer' => null
])

@endsection
