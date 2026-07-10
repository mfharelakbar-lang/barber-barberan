@extends('layouts.admin')

@section('title', 'Jam Operasional')
@section('page_title', 'Jam Operasional Toko')

@section('content')
<div class="card p-4 bg-white" style="max-width: 800px;">
    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam Buka Toko</th>
                    <th>Jam Tutup Toko</th>
                    <th>Status Toko</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hours as $hour)
                    <tr>
                        <td class="fw-bold">{{ $hour->day }}</td>
                        <td>{{ substr($hour->open_time, 0, 5) }}</td>
                        <td>{{ substr($hour->close_time, 0, 5) }}</td>
                        <td>
                            @if($hour->is_open)
                                <span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-3 py-2 rounded-pill">Buka</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-10 px-3 py-2 rounded-pill">Tutup</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.business-hours.edit', $hour->id) }}" class="btn btn-sm btn-light border">
                                <i class="fa-solid fa-pen text-primary"></i> Edit Jam
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
