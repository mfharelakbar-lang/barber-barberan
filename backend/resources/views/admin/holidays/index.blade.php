@extends('layouts.admin')

@section('title', 'Hari Libur Barber')
@section('page_title', 'Daftar Hari Libur Barber')

@section('content')
<div class="card p-4 bg-white">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <!-- Filter and Search -->
        <form action="{{ route('admin.holidays.index') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2" style="max-width: 600px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama barber..." value="{{ $search }}" style="max-width: 200px;">
            
            <select name="barber_id" class="form-select" style="max-width: 200px;">
                <option value="">Semua Barber</option>
                @foreach($barbers as $barber)
                    <option value="{{ $barber->id }}" {{ $barberId == $barber->id ? 'selected' : '' }}>{{ $barber->user?->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.holidays.index') }}" class="btn btn-light border">Reset</a>
        </form>
        
        <a href="{{ route('admin.holidays.create') }}" class="btn btn-primary text-nowrap">
            <i class="fa-solid fa-plus me-1"></i> Tambah Libur
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Barber</th>
                    <th>Spesialisasi</th>
                    <th>Tanggal Libur</th>
                    <th>Alasan Libur</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($holidays as $holiday)
                    <tr>
                        <td class="fw-bold">{{ $holiday->barber?->user?->name }}</td>
                        <td>{{ $holiday->barber?->speciality }}</td>
                        <td class="text-danger fw-semibold">{{ $holiday->holiday_date->format('d M Y') }}</td>
                        <td>{{ $holiday->reason ?? '-' }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.holidays.destroy', $holiday->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-light border btn-delete">
                                    <i class="fa-solid fa-trash text-danger"></i> Batalkan Libur
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Tidak ditemukan data libur barber.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $holidays->links() }}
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
                text: "Hari libur barber ini akan dihapus dan barber bisa dipesan kembali pada tanggal ini!",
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
