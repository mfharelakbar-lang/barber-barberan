<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BarberController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\WorkingScheduleController;
use Illuminate\Support\Facades\Route;

// Redirect root to admin dashboard
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Guest routes for Admin authentication
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

// Protected Admin web panel routes
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Services CRUD
    Route::resource('services', ServiceController::class);

    // Barbers CRUD
    Route::resource('barbers', BarberController::class);

    // Customers CRUD
    Route::resource('customers', CustomerController::class);

    // Bookings management (No create, only list, edit, update, delete)
    Route::resource('bookings', BookingController::class)->only(['index', 'edit', 'update', 'destroy']);

    // Working Schedules
    Route::resource('schedules', WorkingScheduleController::class)->only(['index', 'edit', 'update']);

    // Business Hours
    Route::resource('business-hours', BusinessHourController::class)->only(['index', 'edit', 'update']);

    // Holidays CRUD
    Route::resource('holidays', HolidayController::class)->only(['index', 'create', 'store', 'destroy']);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});
