@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page_title', 'Edit Detail Layanan')

@section('content')
<div class="card p-4 bg-white" style="max-width: 600px;">
    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Layanan</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $service->name) }}" placeholder="Contoh: Pangkas Rambut" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label fw-semibold">Durasi (Menit)</label>
            <input type="number" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration', $service->duration) }}" placeholder="Contoh: 60" required min="1">
            @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label fw-semibold">Harga (Rupiah)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', (int)$service->price) }}" placeholder="Contoh: 50000" required min="0">
            </div>
            @error('price')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="form-label fw-semibold">Keterangan / Deskripsi</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Keterangan singkat tentang layanan ini...">{{ old('description', $service->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Perbarui Layanan</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
