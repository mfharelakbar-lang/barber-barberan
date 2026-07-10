@extends('layouts.admin')

@section('title', 'Atur Jam Kerja')
@section('page_title', 'Atur Jam Kerja Barber')

@section('content')
<div class="card p-4 bg-white" style="max-width: 600px;">
    <h5 class="fw-bold mb-4 pb-2 border-bottom">Jadwal Kerja: {{ $schedule->barber?->user?->name }} (Hari {{ $schedule->day }})</h5>

    <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="start_time" class="form-label fw-semibold">Jam Mulai Bekerja</label>
                <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}" required>
                @error('start_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label for="end_time" class="form-label fw-semibold">Jam Selesai Bekerja</label>
                <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}" required>
                @error('end_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="is_active" class="form-label fw-semibold">Jadwal Hari Ini Aktif?</label>
            <select class="form-select" id="is_active" name="is_active" required>
                <option value="1" {{ old('is_active', $schedule->is_active) ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', $schedule->is_active) ? 'selected' : '' ? '' : 'selected' }}>Libur (Tidak Bekerja)</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
