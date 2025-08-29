<?php

namespace App\Models;

use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = "products";
    protected $fillable = ['product_name', 'garment_category_id', 'type_of_fabric_id', 'clothing_part', 'description', 'price', 'size_small', 'size_medium', 'size_large', 'size_extra_large'];
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'garment_category_id');
    }

    public function fabric()
    {
        return $this->belongsTo(Fabric::class, 'type_of_fabric_id');
    }
}
