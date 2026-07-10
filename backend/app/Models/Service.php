<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'duration',
        'price',
        'description',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'duration' => 'integer',
        'price' => 'decimal:2',
    ];

    /**
     * Get the bookings that have chosen this service.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'service_id');
    }
}
