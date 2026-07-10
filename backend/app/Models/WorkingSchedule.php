<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkingSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'barber_id',
        'day',
        'start_time',
        'end_time',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the barber that owns the working schedule.
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'barber_id');
    }
}
