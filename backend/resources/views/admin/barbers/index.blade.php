@extends('layouts.admin')

@section('title', 'Barber')
@section('page_title', 'Daftar Barber')

@section('content')
<div class="card p-4 bg-white">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4 gap-3">
        <!-- Search Form -->
        <form action="{{ route('admin.barbers.index') }}" method="GET" class="d-flex" style="max-width: 320px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama/spesialisasi..." value="{{ $search }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
        
        <a href="{{ route('admin.barbers.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tambah Barber
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>
                        <a href="{{ route('admin.barbers.index', ['sort' => 'name', 'direction' => $direction == 'asc' && $sort == 'users.name' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Nama Barber 
                            @if($sort == 'users.name' || $sort == 'name')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.barbers.index', ['sort' => 'email', 'direction' => $direction == 'asc' && $sort == 'users.email' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Email
                            @if($sort == 'users.email' || $sort == 'email')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>Spesialisasi</th>
                    <th>Pengalaman</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barbers as $barber)
                    <tr>
                        <td>
                            @if($barber->photo)
                                <img src="{{ asset('storage/' . $barber->photo) }}" alt="Foto Barber" class="rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($barber->user?->name) }}&background=e2e8f0&color=475569" alt="Default Avatar" class="rounded-circle border" style="width: 45px; height: 45px;">
                            @endif
                        </td>
                        <td class="fw-bold">{{ $barber->user?->name }}</td>
                        <td>{{ $barber->user?->email }}</td>
                        <td>
                            <span class="text-secondary fw-medium">{{ $barber->speciality }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $barber->experience }} Tahun</span>
                        </td>
                        <td>
                            <span class="text-warning fw-bold">
                                <i class="fa-solid fa-star me-1"></i>{{ number_format($barber->rating, 2) }}
                            </span>
                        </td>
                        <td>
                            @if($barber->status === 'active')
                                <span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-3 py-2 rounded-pill">Aktif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-10 px-3 py-2 rounded-pill">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.barbers.edit', $barber->id) }}" class="btn btn-sm btn-light border">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i> Edit
                                </a>
                                <form action="{{ route('admin.barbers.destroy', $barber->id) }}" method="POST" class="delete-form">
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
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data barber.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $barbers->links() }}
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
                text: "Menghapus barber juga akan menghapus akun user yang terkait!",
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
