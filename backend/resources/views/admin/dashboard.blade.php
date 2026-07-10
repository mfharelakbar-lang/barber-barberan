@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="row g-4 mb-4">
    <!-- Card: Customers -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stats p-4 bg-white d-flex flex-row align-items-center justify-content-between h-100">
            <div>
                <span class="text-uppercase text-muted fw-bold small">Total Customer</span>
                <h2 class="m-0 mt-2 fw-extrabold">{{ $totalCustomers }}</h2>
            </div>
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                <i class="fa-solid fa-users fa-2x"></i>
            </div>
        </div>
    </div>
    
    <!-- Card: Barbers -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stats p-4 bg-white d-flex flex-row align-items-center justify-content-between h-100">
            <div>
                <span class="text-uppercase text-muted fw-bold small">Total Barber</span>
                <h2 class="m-0 mt-2 fw-extrabold">{{ $totalBarbers }}</h2>
            </div>
            <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                <i class="fa-solid fa-user-tie fa-2x"></i>
            </div>
        </div>
    </div>

    <!-- Card: Bookings Today -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stats p-4 bg-white d-flex flex-row align-items-center justify-content-between h-100">
            <div>
                <span class="text-uppercase text-muted fw-bold small">Booking Hari Ini</span>
                <h2 class="m-0 mt-2 fw-extrabold">{{ $bookingsToday }}</h2>
            </div>
            <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                <i class="fa-solid fa-calendar-day fa-2x"></i>
            </div>
        </div>
    </div>

    <!-- Card: Bookings Month -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stats p-4 bg-white d-flex flex-row align-items-center justify-content-between h-100">
            <div>
                <span class="text-uppercase text-muted fw-bold small">Booking Bulan Ini</span>
                <h2 class="m-0 mt-2 fw-extrabold">{{ $bookingsThisMonth }}</h2>
            </div>
            <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                <i class="fa-solid fa-calendar-days fa-2x"></i>
            </div>
        </div>
    </div>
    
    <!-- Optional Card: Revenue -->
    <div class="col-12">
        <div class="card card-stats p-4 bg-white d-flex flex-row align-items-center justify-content-between">
            <div>
                <span class="text-uppercase text-muted fw-bold small">Estimasi Pendapatan (Booking Selesai)</span>
                <h2 class="m-0 mt-2 fw-bold text-success">Rp {{ number_format($revenue, 0, ',', '.') }}</h2>
            </div>
            <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                <i class="fa-solid fa-wallet fa-2x"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <!-- Chart: Booking Trend -->
    <div class="col-xl-8">
        <div class="card p-4 bg-white">
            <h5 class="fw-bold mb-4">Tren Booking (7 Hari Terakhir)</h5>
            <div style="height: 300px; position: relative;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Chart: Service Performance -->
    <div class="col-xl-4">
        <div class="card p-4 bg-white h-100">
            <h5 class="fw-bold mb-4">Layanan Terlaris</h5>
            <div style="height: 300px; position: relative;" class="d-flex align-items-center justify-content-center">
                @if(count($serviceLabels) > 0)
                    <canvas id="serviceChart"></canvas>
                @else
                    <span class="text-muted small">Belum ada data booking.</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart: Barber Favorite -->
    <div class="col-12">
        <div class="card p-4 bg-white">
            <h5 class="fw-bold mb-4">Barber Terfavorit</h5>
            <div style="height: 300px; position: relative;">
                @if(count($barberLabels) > 0)
                    <canvas id="barberChart"></canvas>
                @else
                    <span class="text-muted small">Belum ada data booking.</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // 1. Line Chart: Booking Trend
    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: @json($trendLabels),
            datasets: [{
                label: 'Jumlah Booking',
                data: @json($trendData),
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.05)',
                tension: 0.4,
                fill: true,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#6366f1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // 2. Doughnut Chart: Top Services
    @if(count($serviceLabels) > 0)
        const ctxService = document.getElementById('serviceChart').getContext('2d');
        new Chart(ctxService, {
            type: 'doughnut',
            data: {
                labels: @json($serviceLabels),
                datasets: [{
                    data: @json($serviceData),
                    backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    @endif

    // 3. Bar Chart: Favorite Barbers
    @if(count($barberLabels) > 0)
        const ctxBarber = document.getElementById('barberChart').getContext('2d');
        new Chart(ctxBarber, {
            type: 'bar',
            data: {
                labels: @json($barberLabels),
                datasets: [{
                    label: 'Booking Diterima',
                    data: @json($barberData),
                    backgroundColor: '#10b981',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    @endif
</script>
@endsection
