@extends('layouts.admin')

@section('title', 'Layanan')
@section('page_title', 'Daftar Layanan')

@section('content')
<div class="card p-4 bg-white">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4 gap-3">
        <!-- Search Form -->
        <form action="{{ route('admin.services.index') }}" method="GET" class="d-flex" style="max-width: 320px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari layanan..." value="{{ $search }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
        
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tambah Layanan
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('admin.services.index', ['sort' => 'name', 'direction' => $direction == 'asc' && $sort == 'name' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Nama Layanan 
                            @if($sort == 'name')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.services.index', ['sort' => 'duration', 'direction' => $direction == 'asc' && $sort == 'duration' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Durasi (Menit)
                            @if($sort == 'duration')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.services.index', ['sort' => 'price', 'direction' => $direction == 'asc' && $sort == 'price' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Harga (Rupiah)
                            @if($sort == 'price')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td class="fw-bold">{{ $service->name }}</td>
                        <td>
                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                <i class="fa-regular fa-clock me-1"></i> {{ $service->duration }} Menit
                            </span>
                        </td>
                        <td class="text-success fw-semibold">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="text-muted text-truncate" style="max-width: 250px;">{{ $service->description ?? '-' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-light border">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i> Edit
                                </a>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="delete-form">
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
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $services->links() }}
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
                text: "Data layanan yang dihapus tidak bisa dikembalikan!",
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
