<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barber;
use App\Models\WorkingSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Admin Barber',
            'email' => 'admin@barber.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Barber 1
        $userBarber1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'barber1@barber.com',
            'password' => Hash::make('password'),
            'role' => 'barber',
        ]);

        $barber1 = Barber::create([
            'user_id' => $userBarber1->id,
            'photo' => null,
            'speciality' => 'Gentleman Cut & Styling',
            'experience' => 5,
            'rating' => 4.80,
            'status' => 'active',
        ]);

        // 3. Create Barber 2
        $userBarber2 = User::create([
            'name' => 'Agus Wijaya',
            'email' => 'barber2@barber.com',
            'password' => Hash::make('password'),
            'role' => 'barber',
        ]);

        $barber2 = Barber::create([
            'user_id' => $userBarber2->id,
            'photo' => null,
            'speciality' => 'Hair Coloring & Treatment',
            'experience' => 3,
            'rating' => 4.70,
            'status' => 'active',
        ]);

        // Seed working schedules for both barbers
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        foreach ($days as $day) {
            // Barber 1 works 09:00 - 21:00
            WorkingSchedule::create([
                'barber_id' => $barber1->id,
                'day' => $day,
                'start_time' => '09:00:00',
                'end_time' => '21:00:00',
                'is_active' => true,
            ]);

            // Barber 2 works 10:00 - 22:00
            WorkingSchedule::create([
                'barber_id' => $barber2->id,
                'day' => $day,
                'start_time' => '10:00:00',
                'end_time' => '22:00:00',
                'is_active' => true,
            ]);
        }

        // 4. Create Customer
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@customer.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}
