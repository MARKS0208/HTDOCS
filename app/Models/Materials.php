<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materials extends Model
{
    protected $table = 'materials';
    protected $primaryKey = 'id';
    protected $fillable = [
        'material_name',
        'description',
        'units',
        'quantity',
        'storage_room',
        'color',
        'price',
        'image_path',
    ];
}
