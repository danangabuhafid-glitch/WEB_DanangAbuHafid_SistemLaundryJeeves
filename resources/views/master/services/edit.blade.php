@extends('layouts.app')
@section('title', 'Edit Layanan')
@section('content')
<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Edit Layanan</h5>
                <form action="{{ route('master.services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="service_name" class="form-label">Nama Layanan</label>
                        <input type="text" class="form-control @error('service_name') is-invalid @enderror" id="service_name" name="service_name" value="{{ old('service_name', $service->service_name) }}" required>
                        @error('service_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga per Kg</label>
                        <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $service->price) }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @php
                        $isAddon = str_contains($service->description, '[ADDON]');
                        $cleanDesc = str_replace('[ADDON] ', '', $service->description);
                    @endphp
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $cleanDesc) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_addon" name="is_addon" value="1" style="cursor: pointer; transform: scale(1.1);" {{ $isAddon ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_addon" style="cursor: pointer;">Jadikan sebagai Add-on (Layanan Tambahan)</label>
                        </div>
                        <small class="text-muted d-block mt-1">Jika dicentang, layanan ini akan muncul di bagian <strong>Tambahan</strong> pada halaman Transaksi Kasir, bukan di keranjang utama.</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('master.services.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
