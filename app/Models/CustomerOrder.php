<?php

namespace App\Models;

use App\Models\OrderMaterial;
use Illuminate\Database\Eloquent\Model;

class CustomerOrder extends Model
{
    //
    protected $table = 'customer_orders';
    protected $fillable = [
        'total_amount',
        'status',
    ];
    public function materials()
    {
        return $this->hasMany(OrderMaterial::class, 'order_id');
    }
}
