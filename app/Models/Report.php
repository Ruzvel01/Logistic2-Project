<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_type',
        'trip_id',
        'driver_id',
        'vehicle_id',
        'amount',
        'location',
        'reference',
        'description',
        'report_datetime',
        'proof',
        'status',
    ];
}