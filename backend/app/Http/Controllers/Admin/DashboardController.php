<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard index.
     */
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');
        $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::now()->endOfMonth()->format('Y-m-d');

        // Statistics
        $totalCustomers = User::where('role', 'customer')->count();
        $totalBarbers = Barber::count();
        $bookingsToday = Booking::where('booking_date', $today)->count();
        $bookingsThisMonth = Booking::whereBetween('booking_date', [$startOfMonth, $endOfMonth])->count();
        
        $revenue = Booking::where('status', 'Completed')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->sum('services.price');

        // Charts Data: Last 7 Days Booking Trend
        $bookingTrend = Booking::select('booking_date', DB::raw('count(*) as total'))
            ->whereBetween('booking_date', [Carbon::now()->subDays(6)->format('Y-m-d'), $today])
            ->groupBy('booking_date')
            ->orderBy('booking_date')
            ->get();

        $trendLabels = [];
        $trendData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $label = Carbon::now()->subDays($i)->format('d M');
            $trendLabels[] = $label;
            
            $found = $bookingTrend->firstWhere('booking_date', $date);
            $trendData[] = $found ? $found->total : 0;
        }

        // Top Services (Most booked)
        $topServices = Booking::select('services.name', DB::raw('count(*) as total'))
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $serviceLabels = $topServices->pluck('name')->toArray();
        $serviceData = $topServices->pluck('total')->toArray();

        // Top Barbers (Favorite barbers)
        $topBarbers = Booking::select('users.name', DB::raw('count(*) as total'))
            ->join('barbers', 'bookings.barber_id', '=', 'barbers.id')
            ->join('users', 'barbers.user_id', '=', 'users.id')
            ->groupBy('barbers.id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $barberLabels = $topBarbers->pluck('name')->toArray();
        $barberData = $topBarbers->pluck('total')->toArray();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalBarbers',
            'bookingsToday',
            'bookingsThisMonth',
            'revenue',
            'trendLabels',
            'trendData',
            'serviceLabels',
            'serviceData',
            'barberLabels',
            'barberData'
        ));
    }
}
