<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Barber;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display reporting page.
     */
    public function index(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $barberId = $request->query('barber_id');
        $status = $request->query('status');

        $barbers = Barber::with('user')->get();

        $query = Booking::select('bookings.*')
            ->join('users as customers', 'bookings.customer_id', '=', 'customers.id')
            ->join('barbers', 'bookings.barber_id', '=', 'barbers.id')
            ->join('users as barbers_users', 'barbers.user_id', '=', 'barbers_users.id')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->whereBetween('bookings.booking_date', [$startDate, $endDate]);

        if ($barberId) {
            $query->where('bookings.barber_id', $barberId);
        }

        if ($status) {
            $query->where('bookings.status', $status);
        }

        $bookings = $query->orderBy('bookings.booking_date', 'asc')
            ->orderBy('bookings.booking_time', 'asc')
            ->get();

        // Calculate report summaries
        $totalBookings = $bookings->count();
        $completedBookings = $bookings->where('status', 'Completed')->count();
        $cancelledBookings = $bookings->where('status', 'Cancelled')->count();
        
        $totalRevenue = $bookings->where('status', 'Completed')->sum(function($booking) {
            return $booking->service?->price ?? 0;
        });

        return view('admin.reports.index', compact(
            'bookings',
            'barbers',
            'startDate',
            'endDate',
            'barberId',
            'status',
            'totalBookings',
            'completedBookings',
            'cancelledBookings',
            'totalRevenue'
        ));
    }
}
