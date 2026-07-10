<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\Barber;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    /**
     * Display a listing of barber holidays.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $barberId = $request->query('barber_id');

        $barbers = Barber::with('user')->get();
        $query = Holiday::with('barber.user');

        if ($search) {
            $query->whereHas('barber.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('reason', 'like', "%{$search}%");
        }

        if ($barberId) {
            $query->where('barber_id', $barberId);
        }

        $holidays = $query->orderBy('holiday_date', 'desc')->paginate(10)->withQueryString();

        return view('admin.holidays.index', compact('holidays', 'barbers', 'barberId', 'search'));
    }

    /**
     * Show creation form.
     */
    public function create()
    {
        $barbers = Barber::with('user')->where('status', 'active')->get();
        return view('admin.holidays.create', compact('barbers'));
    }

    /**
     * Store new holiday.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barber_id' => ['required', 'exists:barbers,id'],
            'holiday_date' => ['required', 'date', 'after_or_equal:today'],
            'reason' => ['nullable', 'string', 'max:255'],
        ], [
            'barber_id.required' => 'Barber wajib dipilih.',
            'holiday_date.required' => 'Tanggal libur wajib diisi.',
            'holiday_date.after_or_equal' => 'Tanggal libur minimal hari ini.',
        ]);

        // Check if unique constraint is violated
        $exists = Holiday::where('barber_id', $request->barber_id)
            ->where('holiday_date', $request->holiday_date)
            ->exists();

        if ($exists) {
            return back()->withErrors(['holiday_date' => 'Barber ini sudah dijadwalkan libur pada tanggal tersebut.'])->withInput();
        }

        Holiday::create([
            'barber_id' => $request->barber_id,
            'holiday_date' => $request->holiday_date,
            'reason' => $request->reason,
        ]);

        return redirect()->route('admin.holidays.index')->with('success', 'Hari libur barber berhasil ditambahkan.');
    }

    /**
     * Delete holiday.
     */
    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return redirect()->route('admin.holidays.index')->with('success', 'Hari libur barber berhasil dihapus.');
    }
}
