<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $fillable = ['name', 'code'];


    // علاقة الألوان مع product_colors
    public function product_colors()
    {
        return $this->hasMany(ProductColor::class);
    }

    // أو للوصول إلى المنتجات مباشرة:
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_colors', 'color_id', 'product_id');
    }

}