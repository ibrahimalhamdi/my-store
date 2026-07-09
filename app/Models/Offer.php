<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Offer extends Model
{
    protected $fillable = [
        'title',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'status',
        'product_id'
    ];

    // علاقة العرض بالمنتج
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // هل العرض فعال الآن؟
    // public function isActive()
    // {
    //     $now = Carbon::now();
    //     return $this->status == 1 &&
    //         $this->start_date <= $now &&
    //         $this->end_date >= $now;
    // }
    public function isActive()
    {
        $now = now();
        return $this->status == 1 &&
            $this->start_date <= $now &&
            $this->end_date >= $now;
    }


    // حساب السعر بعد الخصم
    public function getDiscountedPrice()
    {
        $originalPrice = $this->product->price;

        if ($this->discount_type === 'percentage') {
            return max($originalPrice - ($originalPrice * ($this->discount_value / 100)), 0);
        }

        if ($this->discount_type === 'fixed') {
            return max($originalPrice - $this->discount_value, 0);
        }

        return $originalPrice;
    }

}
