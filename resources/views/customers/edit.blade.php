
@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('page-heading', 'Edit Pelanggan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Edit Pelanggan</h4>
    <p class="text-muted">
        Perbarui informasi pelanggan.
    </p>
</div>

@include('customers.form', [
    'action' => route('customers.update', $customer->id),
    'method' => 'PUT',
    'buttonText' => 'Update Pelanggan',
    'customer' => $customer
])

@endsection
