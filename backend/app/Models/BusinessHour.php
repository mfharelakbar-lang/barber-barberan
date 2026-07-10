<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusinessHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'day',
        'open_time',
        'close_time',
        'is_open',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_open' => 'boolean',
    ];
}
