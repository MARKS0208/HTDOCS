<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Measurements extends Model
{

    protected $fillable = [
        'customer_name',
        'user_id',
        'appointment_id',
        'bust',
        'downpayment',
        'waist',
        'hips',
        'shoulder_width',
        'neck',
        'sleeve_length',
        'armhole',
        'bicep',
        'wrist',
        'full_length',
        'inseam',
        'thigh',
        'knee',
        'calf',
        'ankle',
        'due_date',
        'preferred_fabric',
        'branch',
        'style_notes',
        'reference_photo',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function appointment()
    {
        return $this->belongsTo(Appointments::class);
    }
    public function customer()
    {
        return $this->appointments->user();
    }
}
