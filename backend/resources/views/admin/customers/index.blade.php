@extends('layouts.admin')

@section('title', 'Customer')
@section('page_title', 'Daftar Customer')

@section('content')
<div class="card p-4 bg-white">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4 gap-3">
        <!-- Search Form -->
        <form action="{{ route('admin.customers.index') }}" method="GET" class="d-flex" style="max-width: 320px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama/email..." value="{{ $search }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
        
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Tambah Customer
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>
                        <a href="{{ route('admin.customers.index', ['sort' => 'name', 'direction' => $direction == 'asc' && $sort == 'name' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Nama Lengkap 
                            @if($sort == 'name')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.customers.index', ['sort' => 'email', 'direction' => $direction == 'asc' && $sort == 'email' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Email
                            @if($sort == 'email')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th>
                        <a href="{{ route('admin.customers.index', ['sort' => 'created_at', 'direction' => $direction == 'asc' && $sort == 'created_at' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-decoration-none text-dark">
                            Tanggal Terdaftar
                            @if($sort == 'created_at')
                                <i class="fa-solid fa-sort-{{ $direction == 'asc' ? 'up' : 'down' }} ms-1"></i>
                            @else
                                <i class="fa-solid fa-sort text-muted ms-1"></i>
                            @endif
                        </a>
                    </th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td class="fw-bold">{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->created_at->format('d M Y H:i') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-light border">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i> Edit
                                </a>
                                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="delete-form">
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
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data customer.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $customers->links() }}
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
                text: "Menghapus customer akan menghapus riwayat booking miliknya!",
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
