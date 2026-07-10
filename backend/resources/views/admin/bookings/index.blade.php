@extends('layouts.admin')

@section('title', 'Booking')
@section('page_title', 'Manajemen Booking')

@section('content')
<div class="card p-4 bg-white">
    <!-- Filter and Search controls -->
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-3 mb-4">
        <!-- Search input -->
        <div class="col-md-4">
            <label class="form-label fw-semibold">Pencarian</label>
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Kode/Customer/Barber/Layanan..." value="{{ $search }}">
            </div>
        </div>

        <!-- Status filter -->
        <div class="col-md-3">
            <label class="form-label fw-semibold">Filter Status</label>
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

        <!-- Date filter -->
        <div class="col-md-3">
            <label class="form-label fw-semibold">Filter Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ $date }}">
        </div>

        <!-- Submit Buttons -->
        <div class="col-md-2 d-flex align-items-end">
            <div class="d-flex gap-2 w-100">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border w-100">Reset</a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>
                        <a href="{{ route('admin.bookings.index', ['sort' => 'customer', 'direction' => $direction == 'asc' && $sort == 'customer' ? 'desc' : 'asc', 'search' => $search, 'status' => $status, 'date' => $date]) }}" class="text-decoration-none text-dark">
                            Customer
                            @if($sort == 'customer')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.bookings.index', ['sort' => 'barber', 'direction' => $direction == 'asc' && $sort == 'barber' ? 'desc' : 'asc', 'search' => $search, 'status' => $status, 'date' => $date]) }}" class="text-decoration-none text-dark">
                            Barber
                            @if($sort == 'barber')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.bookings.index', ['sort' => 'service', 'direction' => $direction == 'asc' && $sort == 'service' ? 'desc' : 'asc', 'search' => $search, 'status' => $status, 'date' => $date]) }}" class="text-decoration-none text-dark">
                            Layanan
                            @if($sort == 'service')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.bookings.index', ['sort' => 'bookings.booking_date', 'direction' => $direction == 'asc' && $sort == 'bookings.booking_date' ? 'desc' : 'asc', 'search' => $search, 'status' => $status, 'date' => $date]) }}" class="text-decoration-none text-dark">
                            Jadwal Reservasi
                            @if($sort == 'bookings.booking_date')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="fw-bold text-primary">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->customer?->name }}</td>
                        <td>{{ $booking->barber?->user?->name }}</td>
                        <td>{{ $booking->service?->name }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $booking->booking_date->format('d M Y') }}</div>
                            <small class="text-muted"><i class="fa-regular fa-clock me-1"></i>{{ substr($booking->booking_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</small>
                        </td>
                        <td>
                            @php
                                $badgeClass = 'badge-pending';
                                if ($booking->status === 'Confirmed') $badgeClass = 'badge-confirmed';
                                elseif ($booking->status === 'Waiting') $badgeClass = 'badge-waiting';
                                elseif ($booking->status === 'On Progress') $badgeClass = 'badge-onprogress';
                                elseif ($booking->status === 'Completed') $badgeClass = 'badge-completed';
                                elseif ($booking->status === 'Cancelled') $badgeClass = 'badge-cancelled';
                            @endphp
                            <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill fw-semibold">{{ $booking->status }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-sm btn-light border">
                                    <i class="fa-solid fa-arrow-right-arrow-left text-primary"></i> Ubah Status
                                </a>
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-light border btn-delete">
                                        <i class="fa-solid fa-trash text-danger"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ditemukan data booking yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('.delete-form');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Menghapus rekam booking ini akan menghapusnya secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
