<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revenue extends Model
{
    protected $table = "revenues";
    protected $fillable = [
        'order_id',
        'appointment_id',
        'user_id',
        'branch',
        'amount',
        'recorded_on',
    ];
}
