<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkingSchedule;
use App\Models\Barber;
use Illuminate\Http\Request;

class WorkingScheduleController extends Controller
{
    /**
     * Display working schedules.
     */
    public function index(Request $request)
    {
        $barberId = $request->query('barber_id');
        
        $barbers = Barber::with('user')->get();
        
        $query = WorkingSchedule::with('barber.user');
        
        if ($barberId) {
            $query->where('barber_id', $barberId);
        }
        
        $schedules = $query->orderBy('barber_id')->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")->paginate(15)->withQueryString();

        return view('admin.schedules.index', compact('schedules', 'barbers', 'barberId'));
    }

    /**
     * Show edit form.
     */
    public function edit(WorkingSchedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    /**
     * Update working schedule.
     */
    public function update(Request $request, WorkingSchedule $schedule)
    {
        $request->validate([
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'is_active' => ['required', 'boolean'],
        ], [
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $schedule->update([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal kerja barber berhasil diperbarui.');
    }
}
