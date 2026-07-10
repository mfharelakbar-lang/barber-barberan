@extends('layouts.admin')

@section('title', 'Edit Barber')
@section('page_title', 'Edit Detail Barber')

@section('content')
<div class="card p-4 bg-white" style="max-width: 700px;">
    <form action="{{ route('admin.barbers.update', $barber->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <h5 class="fw-bold mb-3 pb-2 border-bottom">Informasi Akun User</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $barber->user?->name) }}" placeholder="Contoh: Budi Santoso" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $barber->user?->email) }}" placeholder="Contoh: budi@gmail.com" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-12">
                <label for="password" class="form-label fw-semibold">Kata Sandi (Kosongkan jika tidak diubah)</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 8 karakter jika ingin diubah">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h5 class="fw-bold mb-3 pb-2 border-bottom">Profil Detail Barber</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="speciality" class="form-label fw-semibold">Spesialisasi</label>
                <input type="text" class="form-control @error('speciality') is-invalid @enderror" id="speciality" name="speciality" value="{{ old('speciality', $barber->speciality) }}" placeholder="Contoh: Gentleman Cut & Styling" required>
                @error('speciality')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="experience" class="form-label fw-semibold">Pengalaman Kerja (Tahun)</label>
                <input type="number" class="form-control @error('experience') is-invalid @enderror" id="experience" name="experience" value="{{ old('experience', $barber->experience) }}" placeholder="Contoh: 5" required min="0">
                @error('experience')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="photo" class="form-label fw-semibold">Foto Profil</label>
                <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                <div class="form-text">Format JPG/PNG, Maksimal 2MB.</div>
                @error('photo')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                @if($barber->photo)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $barber->photo) }}" alt="Foto Barber Saat Ini" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                @endif
            </div>

            <div class="col-md-6">
                <label for="status" class="form-label fw-semibold">Status Aktif</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="active" {{ old('status', $barber->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $barber->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Perbarui Barber</button>
            <a href="{{ route('admin.barbers.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
