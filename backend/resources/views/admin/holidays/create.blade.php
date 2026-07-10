@extends('layouts.admin')

@section('title', 'Tambah Libur Barber')
@section('page_title', 'Jadwalkan Libur Barber')

@section('content')
<div class="card p-4 bg-white" style="max-width: 600px;">
    <form action="{{ route('admin.holidays.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="barber_id" class="form-label fw-semibold">Pilih Barber</label>
            <select class="form-select @error('barber_id') is-invalid @enderror" id="barber_id" name="barber_id" required>
                <option value="" disabled selected>-- Pilih Barber --</option>
                @foreach($barbers as $barber)
                    <option value="{{ $barber->id }}" {{ old('barber_id') == $barber->id ? 'selected' : '' }}>{{ $barber->user?->name }} ({{ $barber->speciality }})</option>
                @endforeach
            </select>
            @error('barber_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="holiday_date" class="form-label fw-semibold">Tanggal Libur</label>
            <input type="date" class="form-control @error('holiday_date') is-invalid @enderror" id="holiday_date" name="holiday_date" value="{{ old('holiday_date') }}" required min="{{ date('Y-m-d') }}">
            @error('holiday_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="reason" class="form-label fw-semibold">Alasan Libur / Keterangan</label>
            <input type="text" class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" value="{{ old('reason') }}" placeholder="Contoh: Cuti Tahunan, Menikah, dsb.">
            @error('reason')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan Hari Libur</button>
            <a href="{{ route('admin.holidays.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
