@extends('layouts.admin')

@section('title', 'Ubah Status Booking')
@section('page_title', 'Ubah Status Booking')

@section('content')
<div class="row g-4">
    <!-- Left Column: Details -->
    <div class="col-md-6">
        <div class="card p-4 bg-white h-100">
            <h5 class="fw-bold mb-4 pb-2 border-bottom">Detail Booking</h5>
            
            <div class="mb-3">
                <span class="text-muted small d-block">Kode Booking</span>
                <span class="fw-bold text-primary fs-5">{{ $booking->booking_code }}</span>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <span class="text-muted small d-block">Customer</span>
                    <span class="fw-semibold">{{ $booking->customer?->name }}</span>
                    <small class="text-muted d-block">{{ $booking->customer?->email }}</small>
                </div>
                <div class="col-6">
                    <span class="text-muted small d-block">Barber</span>
                    <span class="fw-semibold">{{ $booking->barber?->user?->name }}</span>
                    <small class="text-muted d-block">{{ $booking->barber?->speciality }}</small>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <span class="text-muted small d-block">Layanan</span>
                    <span class="fw-semibold">{{ $booking->service?->name }}</span>
                    <small class="text-muted d-block">{{ $booking->service?->duration }} Menit</small>
                </div>
                <div class="col-6">
                    <span class="text-muted small d-block">Total Biaya</span>
                    <span class="fw-bold text-success">Rp {{ number_format($booking->service?->price, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mb-3">
                <span class="text-muted small d-block">Waktu Reservasi</span>
                <span class="fw-semibold text-dark">{{ $booking->booking_date->format('d M Y') }}</span>
                <span class="badge bg-secondary ms-2">{{ substr($booking->booking_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</span>
            </div>

            <div class="mb-3">
                <span class="text-muted small d-block">Catatan Customer</span>
                <p class="text-secondary bg-light p-2 rounded small border">{{ $booking->notes ?? 'Tidak ada catatan.' }}</p>
            </div>
        </div>
    </div>

    <!-- Right Column: Status Form -->
    <div class="col-md-6">
        <div class="card p-4 bg-white h-100">
            <h5 class="fw-bold mb-4 pb-2 border-bottom">Perbarui Status</h5>
            
            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status Transaksi</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Pending" {{ $booking->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Confirmed" {{ $booking->status === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="Waiting" {{ $booking->status === 'Waiting' ? 'selected' : '' }}>Waiting</option>
                        <option value="On Progress" {{ $booking->status === 'On Progress' ? 'selected' : '' }}>On Progress</option>
                        <option value="Completed" {{ $booking->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Cancelled" {{ $booking->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="notes" class="form-label fw-semibold">Catatan Admin / Keterangan Tambahan</label>
                    <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Contoh: Customer terlambat datang 10 menit.">{{ old('notes', $booking->notes) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
