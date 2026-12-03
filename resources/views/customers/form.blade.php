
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

        <form action="{{ $action }}" method="POST">
            @csrf

            @if($method === 'PUT')
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Pelanggan
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $customer->name ?? '') }}"
                       placeholder="Masukkan nama pelanggan"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nomor HP
                </label>

                <input type="text"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone', $customer->phone ?? '') }}"
                       placeholder="08xxxxxxxxxx"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Alamat
                </label>

                <textarea name="address"
                          class="form-control"
                          rows="3"
                          placeholder="Masukkan alamat pelanggan">{{ old('address', $customer->address ?? '') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    {{ $buttonText }}
                </button>

                <a href="{{ route('customers.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
