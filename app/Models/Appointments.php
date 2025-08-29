<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointments extends Model
{
    protected $table = "appointments";
    protected $fillable = [
        'product_id',
        'customer_id',
        'types_of_service',
        'branch',
        'datetime',
        'notes',
        'status'
    ];
    public function product()
    {
        return $this->belongsTo(Products::class);
    }
    public function order()
    {
        return $this->belongsTo(Orders::class);
    }
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
    public function measurement()
    {
        return $this->hasOne(Measurements::class, 'appointment_id');
    }
}
