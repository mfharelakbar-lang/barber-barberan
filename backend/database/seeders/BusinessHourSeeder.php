<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use Illuminate\Database\Seeder;

class BusinessHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        foreach ($days as $day) {
            BusinessHour::create([
                'day' => $day,
                'open_time' => '09:00:00',
                'close_time' => '22:00:00',
                'is_open' => true,
            ]);
        }
    }
}
