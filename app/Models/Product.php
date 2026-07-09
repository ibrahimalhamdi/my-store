<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductColor;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{

    protected $table = 'products';
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'quantity',
        'img',
        'brand_id',
        'category_id',
        'status'
    ];
    public function favoritedByUsers()
    {
        return $this->hasMany(Favorite::class);
    }

    // public function searchLogs()
    // {
    //     return $this->hasMany(SearchLog::class);
    // }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }


    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'product_colors', 'product_id', 'color_id');
    }


}