<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemoteDriver extends Model
{
    protected $connection = 'driver_portal'; // Must match connection in config/database.php
    protected $table = 'drivers';            // Table name in Driver Portal DB
    protected $fillable = [
        'name',
        'username',
        'email',
        // 'status',
        'phone',
    ];

    // If timestamps exist in driver portal table
    public $timestamps = true;
}
