<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\User;
use App\Models\WorkingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class BarberController extends Controller
{
    /**
     * Display a listing of barbers.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sort = $request->query('sort', 'users.name');
        $direction = $request->query('direction', 'asc');

        $query = Barber::select('barbers.*')
            ->join('users', 'barbers.user_id', '=', 'users.id');

        if ($search) {
            $query->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('barbers.speciality', 'like', "%{$search}%");
        }

        // Handle sorting columns correctly for joined table
        if ($sort === 'name') {
            $query->orderBy('users.name', $direction);
        } elseif ($sort === 'email') {
            $query->orderBy('users.email', $direction);
        } else {
            $query->orderBy($sort, $direction);
        }

        $barbers = $query->paginate(10)->withQueryString();

        return view('admin.barbers.index', compact('barbers', 'search', 'sort', 'direction'));
    }

    /**
     * Show creation form.
     */
    public function create()
    {
        return view('admin.barbers.create');
    }

    /**
     * Store new barber and user account.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'speciality' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'max:2048'], // max 2MB
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'speciality.required' => 'Spesialisasi wajib diisi.',
            'experience.required' => 'Pengalaman kerja wajib diisi.',
        ]);

        DB::transaction(function () use ($request) {
            // Create user first
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'barber',
            ]);

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('barbers', 'public');
            }

            // Create barber profile
            $barber = Barber::create([
                'user_id' => $user->id,
                'photo' => $photoPath,
                'speciality' => $request->speciality,
                'experience' => $request->experience,
                'rating' => 0.00,
                'status' => $request->status,
            ]);

            // Automatically seed default working schedule for new barber (09:00 - 21:00)
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            foreach ($days as $day) {
                WorkingSchedule::create([
                    'barber_id' => $barber->id,
                    'day' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '21:00:00',
                    'is_active' => true,
                ]);
            }
        });

        return redirect()->route('admin.barbers.index')->with('success', 'Barber berhasil ditambahkan beserta jadwal default.');
    }

    /**
     * Show edit form.
     */
    public function edit(Barber $barber)
    {
        return view('admin.barbers.edit', compact('barber'));
    }

    /**
     * Update barber profile and user account.
     */
    public function update(Request $request, Barber $barber)
    {
        $user = $barber->user;

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'speciality' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'speciality.required' => 'Spesialisasi wajib diisi.',
            'experience.required' => 'Pengalaman kerja wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $barber, $user) {
            // Update User details
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $user->update($userData);

            // Handle photo upload
            $photoPath = $barber->photo;
            if ($request->hasFile('photo')) {
                // Delete old photo
                if ($barber->photo) {
                    Storage::disk('public')->delete($barber->photo);
                }
                $photoPath = $request->file('photo')->store('barbers', 'public');
            }

            // Update barber profile
            $barber->update([
                'photo' => $photoPath,
                'speciality' => $request->speciality,
                'experience' => $request->experience,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.barbers.index')->with('success', 'Barber berhasil diperbarui.');
    }

    /**
     * Delete barber and user account.
     */
    public function destroy(Barber $barber)
    {
        DB::transaction(function () use ($barber) {
            $user = $barber->user;
            if ($barber->photo) {
                Storage::disk('public')->delete($barber->photo);
            }
            // Deleting user will cascade delete barber due to foreign key constraints,
            // but we can also manually delete user.
            $user->delete();
        });

        return redirect()->route('admin.barbers.index')->with('success', 'Barber berhasil dihapus.');
    }
}
