@extends('layouts.admin')

@section('title', 'Edit Jam Operasional')
@section('page_title', 'Edit Jam Operasional Toko')

@section('content')
<div class="card p-4 bg-white" style="max-width: 600px;">
    <h5 class="fw-bold mb-4 pb-2 border-bottom">Atur Operasional Hari: {{ $businessHour->day }}</h5>

    <form action="{{ route('admin.business-hours.update', $businessHour->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="open_time" class="form-label fw-semibold">Jam Buka Toko</label>
                <input type="time" class="form-control @error('open_time') is-invalid @enderror" id="open_time" name="open_time" value="{{ old('open_time', substr($businessHour->open_time, 0, 5)) }}" required>
                @error('open_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label for="close_time" class="form-label fw-semibold">Jam Tutup Toko</label>
                <input type="time" class="form-control @error('close_time') is-invalid @enderror" id="close_time" name="close_time" value="{{ old('close_time', substr($businessHour->close_time, 0, 5)) }}" required>
                @error('close_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="is_open" class="form-label fw-semibold">Toko Dibuka Pada Hari Ini?</label>
            <select class="form-select" id="is_open" name="is_open" required>
                <option value="1" {{ old('is_open', $businessHour->is_open) ? 'selected' : '' }}>Ya, Buka</option>
                <option value="0" {{ old('is_open', $businessHour->is_open) ? '' : 'selected' }}>Tutup</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan Jam</button>
            <a href="{{ route('admin.business-hours.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
