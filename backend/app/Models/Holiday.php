<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'barber_id',
        'holiday_date',
        'reason',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'holiday_date' => 'date',
    ];

    /**
     * Get the barber associated with the holiday.
     */
    public function barber()
    {
        return $this->belongsTo(Barber::class, 'barber_id');
    }
}
