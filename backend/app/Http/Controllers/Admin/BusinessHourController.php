<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use Illuminate\Http\Request;

class BusinessHourController extends Controller
{
    /**
     * Display a listing of shop business hours.
     */
    public function index()
    {
        $hours = BusinessHour::orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")->get();
        
        return view('admin.business_hours.index', compact('hours'));
    }

    /**
     * Show edit form.
     */
    public function edit(BusinessHour $businessHour)
    {
        return view('admin.business_hours.edit', compact('businessHour'));
    }

    /**
     * Update business hours.
     */
    public function update(Request $request, BusinessHour $businessHour)
    {
        $request->validate([
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'is_open' => ['required', 'boolean'],
        ], [
            'open_time.required' => 'Jam buka wajib diisi.',
            'close_time.required' => 'Jam tutup wajib diisi.',
            'close_time.after' => 'Jam tutup harus setelah jam buka.',
        ]);

        $businessHour->update([
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'is_open' => $request->is_open,
        ]);

        return redirect()->route('admin.business-hours.index')->with('success', 'Jam operasional toko berhasil diperbarui.');
    }
}
