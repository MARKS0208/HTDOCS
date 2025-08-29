<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderMaterial extends Model
{
    protected $table = 'order_materials';
    protected $fillable = [
        'order_id',
        'material_id',
        'quantity',
        'price',
        'total',
    ];

    public function material()
    {
        return $this->belongsTo(\App\Models\Materials::class, 'material_id', 'id');
    }


    public function order()
    {
        return $this->belongsTo(\App\Models\CustomerOrder::class, 'order_id');
    }
}
