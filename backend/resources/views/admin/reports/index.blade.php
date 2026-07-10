@extends('layouts.admin')

@section('title', 'Laporan Booking')
@section('page_title', 'Laporan Reservasi & Keuangan')

@section('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #print-section, #print-section * {
            visibility: visible;
        }
        #print-section {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endsection

@section('content')
<!-- Filter Panel -->
<div class="card p-4 bg-white mb-4 no-print">
    <h5 class="fw-bold mb-3">Filter Laporan</h5>
    <form action="{{ route('admin.reports') }}" method="GET" class="row g-3">
        <div class="col-md-3 col-sm-6">
            <label class="form-label fw-semibold">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        
        <div class="col-md-3 col-sm-6">
            <label class="form-label fw-semibold">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>

        <div class="col-md-3 col-sm-6">
            <label class="form-label fw-semibold">Barber</label>
            <select name="barber_id" class="form-select">
                <option value="">Semua Barber</option>
                @foreach($barbers as $barber)
                    <option value="{{ $barber->id }}" {{ $barberId == $barber->id ? 'selected' : '' }}>{{ $barber->user?->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 col-sm-6">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Confirmed" {{ $status === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="Waiting" {{ $status === 'Waiting' ? 'selected' : '' }}>Waiting</option>
                <option value="On Progress" {{ $status === 'On Progress' ? 'selected' : '' }}>On Progress</option>
                <option value="Completed" {{ $status === 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ $status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
            <a href="{{ route('admin.reports') }}" class="btn btn-light border">Reset</a>
            <button type="button" class="btn btn-dark" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </form>
</div>

<div id="print-section">
    <!-- Header Print Only -->
    <div class="d-none d-print-block mb-4 text-center">
        <h3 class="fw-bold">BARBER BOOKING</h3>
        <h5>Laporan Reservasi dan Keuangan Barbershop</h5>
        <p class="text-muted small">Periode: {{ date('d F Y', strtotime($startDate)) }} - {{ date('d F Y', strtotime($endDate)) }}</p>
        <hr>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card p-3 bg-white border border-opacity-10 h-100 text-center text-sm-start">
                <span class="text-uppercase text-muted fw-bold small">Total Reservasi</span>
                <h3 class="m-0 mt-2 fw-extrabold">{{ $totalBookings }}</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card p-3 bg-white border border-opacity-10 h-100 text-center text-sm-start">
                <span class="text-uppercase text-success fw-bold small">Booking Selesai</span>
                <h3 class="m-0 mt-2 fw-extrabold text-success">{{ $completedBookings }}</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card p-3 bg-white border border-opacity-10 h-100 text-center text-sm-start">
                <span class="text-uppercase text-danger fw-bold small">Booking Batal</span>
                <h3 class="m-0 mt-2 fw-extrabold text-danger">{{ $cancelledBookings }}</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card p-3 bg-white border border-opacity-10 h-100 text-center text-sm-start">
                <span class="text-uppercase text-primary fw-bold small">Total Pendapatan</span>
                <h3 class="m-0 mt-2 fw-extrabold text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Booking</th>
                        <th>Customer</th>
                        <th>Barber</th>
                        <th>Layanan</th>
                        <th>Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_date->format('d M Y') }} ({{ substr($booking->booking_time, 0, 5) }})</td>
                            <td class="fw-bold">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->customer?->name }}</td>
                            <td>{{ $booking->barber?->user?->name }}</td>
                            <td>{{ $booking->service?->name }}</td>
                            <td class="text-success fw-semibold">Rp {{ number_format($booking->service?->price ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $booking->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada data booking pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
