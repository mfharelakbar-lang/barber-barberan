<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $date = $request->query('date');
        $sort = $request->query('sort', 'bookings.created_at');
        $direction = $request->query('direction', 'desc');

        $query = Booking::select('bookings.*')
            ->join('users as customers', 'bookings.customer_id', '=', 'customers.id')
            ->join('barbers', 'bookings.barber_id', '=', 'barbers.id')
            ->join('users as barbers_users', 'barbers.user_id', '=', 'barbers_users.id')
            ->join('services', 'bookings.service_id', '=', 'services.id');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('bookings.booking_code', 'like', "%{$search}%")
                  ->orWhere('customers.name', 'like', "%{$search}%")
                  ->orWhere('barbers_users.name', 'like', "%{$search}%")
                  ->orWhere('services.name', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('bookings.status', $status);
        }

        if ($date) {
            $query->whereDate('bookings.booking_date', $date);
        }

        // Handle sorting columns mapping
        if ($sort === 'customer') {
            $query->orderBy('customers.name', $direction);
        } elseif ($sort === 'barber') {
            $query->orderBy('barbers_users.name', $direction);
        } elseif ($sort === 'service') {
            $query->orderBy('services.name', $direction);
        } else {
            $query->orderBy($sort, $direction);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'search', 'status', 'date', 'sort', 'direction'));
    }

    /**
     * Show booking details / edit form.
     */
    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', compact('booking'));
    }

    /**
     * Update booking status.
     */
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => ['required', 'in:Pending,Confirmed,Waiting,On Progress,Completed,Cancelled'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Status booking berhasil diperbarui.');
    }

    /**
     * Delete booking record.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Rekam booking berhasil dihapus.');
    }
}
