<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Barber Booking</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert 2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --dark-sidebar: #0f172a;
            --light-bg: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            background-color: var(--dark-sidebar);
            min-height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-brand {
            padding: 24px;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu {
            padding: 20px 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 24px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 4px solid transparent;
            margin-bottom: 4px;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li.active a {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
            border-left-color: var(--primary-color);
        }

        .sidebar-menu li a i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 12px;
        }

        /* Main Content Wrapper */
        #content-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        /* Top Navbar */
        #top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 32px;
        }

        .user-dropdown img {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--border-color);
        }

        /* Card Customization */
        .card {
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-stats {
            border: none;
        }

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        }

        /* Buttons Styling */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        /* Utilities */
        .badge-pending { background-color: #fef3c7; color: #d97706; }
        .badge-confirmed { background-color: #dbeafe; color: #2563eb; }
        .badge-waiting { background-color: #f3e8ff; color: #7c3aed; }
        .badge-onprogress { background-color: #e0f2fe; color: #0284c7; }
        .badge-completed { background-color: #dcfce7; color: #15803d; }
        .badge-cancelled { background-color: #fee2e2; color: #b91c1c; }

        .table-responsive {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background-color: #f8fafc;
            font-weight: 600;
            padding: 16px;
            border-bottom: 2px solid var(--border-color);
        }

        .table td {
            padding: 16px;
            vertical-align: middle;
        }

        /* Footer */
        footer {
            background-color: #ffffff;
            border-top: 1px solid var(--border-color);
            padding: 20px 32px;
            margin-top: auto;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                left: -260px;
            }
            #sidebar.active {
                left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <div id="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-scissors me-2"></i> BARBER BOOKING
        </div>
        <ul class="sidebar-menu">
            <li class="{{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.customers.*') ? 'active' : '' }}">
                <a href="{{ route('admin.customers.index') }}">
                    <i class="fa-solid fa-users"></i> Customer
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.barbers.*') ? 'active' : '' }}">
                <a href="{{ route('admin.barbers.index') }}">
                    <i class="fa-solid fa-user-tie"></i> Barber
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.services.*') ? 'active' : '' }}">
                <a href="{{ route('admin.services.index') }}">
                    <i class="fa-solid fa-tags"></i> Services
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.bookings.*') ? 'active' : '' }}">
                <a href="{{ route('admin.bookings.index') }}">
                    <i class="fa-solid fa-calendar-check"></i> Booking
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.schedules.*') ? 'active' : '' }}">
                <a href="{{ route('admin.schedules.index') }}">
                    <i class="fa-solid fa-clock"></i> Working Schedule
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.business-hours.*') ? 'active' : '' }}">
                <a href="{{ route('admin.business-hours.index') }}">
                    <i class="fa-solid fa-store"></i> Business Hour
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.holidays.*') ? 'active' : '' }}">
                <a href="{{ route('admin.holidays.index') }}">
                    <i class="fa-solid fa-umbrella-beach"></i> Holiday
                </a>
            </li>
            <li class="{{ Request::routeIs('admin.reports') ? 'active' : '' }}">
                <a href="{{ route('admin.reports') }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i> Reports
                </a>
            </li>
        </ul>
    </div>

    <!-- Content Wrapper -->
    <div id="content-wrapper">
        
        <!-- Top Navbar -->
        <nav id="top-navbar" class="d-flex align-items-center justify-content-between">
            <button class="btn btn-light d-lg-none" id="sidebarCollapse">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="d-none d-md-flex align-items-center">
                <h5 class="m-0 font-weight-700">@yield('page_title', 'Barber Booking Admin')</h5>
            </div>
            
            <div class="dropdown user-dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=ffffff" alt="Admin Avatar" class="me-2">
                    <span class="d-none d-sm-inline fw-semibold">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li><h6 class="dropdown-header">Manajemen Akun</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Body -->
        <div class="container-fluid p-4">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="text-center text-sm-start d-sm-flex align-items-center justify-content-between">
            <span class="text-muted">© {{ date('Y') }} Barber Booking. All rights reserved.</span>
            <span class="text-muted">Crafted with <i class="fa-solid fa-heart text-danger"></i> for Clean Barber Admin Panel</span>
        </footer>
    </div>

    <!-- Bootstrap 5 Bundle JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert 2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarCollapse')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // SweetAlert Notifications for Success and Error messages
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan!',
                text: "{{ session('error') }}",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        @endif
    </script>
    @yield('scripts')
</body>
</html>
