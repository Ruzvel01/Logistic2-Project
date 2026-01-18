<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'type',
        'amount',
        'cost_date',
        'description',
        'proof'
    ];

    // Optional: relationship if you have drivers table
    public function driver() {
        return $this->belongsTo(Driver::class);
    }
}