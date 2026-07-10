<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'barber_id',
        'service_id',
        'booking_date',
        'booking_time',
        'end_time',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'booking_date' => 'date',
    ];

    /**
     * Get the customer (user) who made the booking.
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the barber booked.
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'barber_id');
    }

    /**
     * Get the service booked.
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
