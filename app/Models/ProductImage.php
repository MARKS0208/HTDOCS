<?php

namespace App\Models;

use App\Models\Products;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = "product_images";
    protected $fillable = ['product_id', 'image_path'];
    public function product()
    {
        return $this->belongsTo(Products::class);
    }
}
