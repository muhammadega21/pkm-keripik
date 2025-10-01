<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'stock', 'weight', 'ingredients', 'taste', 'product_origin', 'description', 'price', 'category_id', 'qr_code', 'sku', 'barcode', 'barcode_number'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function order()
    {
        return $this->hasMany(Order::class);
    }
}
