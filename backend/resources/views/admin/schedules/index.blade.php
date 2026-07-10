@extends('layouts.admin')

@section('title', 'Jadwal Kerja')
@section('page_title', 'Jadwal Kerja Barber')

@section('content')
<div class="card p-4 bg-white">
    <!-- Filter control -->
    <form action="{{ route('admin.schedules.index') }}" method="GET" class="row g-3 mb-4" style="max-width: 500px;">
        <div class="col-sm-8">
            <select name="barber_id" class="form-select">
                <option value="">Semua Barber</option>
                @foreach($barbers as $barber)
                    <option value="{{ $barber->id }}" {{ $barberId == $barber->id ? 'selected' : '' }}>{{ $barber->user?->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-4">
            <button type="submit" class="btn btn-primary w-100">Filter Barber</button>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Barber</th>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Status Jadwal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                    <tr>
                        <td class="fw-bold">{{ $schedule->barber?->user?->name }}</td>
                        <td>{{ $schedule->day }}</td>
                        <td>{{ substr($schedule->start_time, 0, 5) }}</td>
                        <td>{{ substr($schedule->end_time, 0, 5) }}</td>
                        <td>
                            @if($schedule->is_active)
                                <span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-3 py-2 rounded-pill">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary border-opacity-10 px-3 py-2 rounded-pill">Libur</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="btn btn-sm btn-light border">
                                <i class="fa-solid fa-clock text-primary"></i> Atur Jam
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data jadwal kerja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $schedules->links() }}
    </div>
</div>
@endsection
