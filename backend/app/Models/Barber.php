<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barber extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'photo',
        'speciality',
        'experience',
        'rating',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'experience' => 'integer',
        'rating' => 'decimal:2',
    ];

    /**
     * Get the user user details associated with the barber.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the working schedules for this barber.
     */
    public function workingSchedules()
    {
        return $this->hasMany(WorkingSchedule::class, 'barber_id');
    }

    /**
     * Get the holidays for this barber.
     */
    public function holidays()
    {
        return $this->hasMany(Holiday::class, 'barber_id');
    }

    /**
     * Get the bookings assigned to this barber.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'barber_id');
    }
}
