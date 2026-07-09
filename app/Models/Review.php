<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // تحديد الأعمدة التي يمكن ملؤها بشكل جماعي
    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'title',
        'comment',
        'is_approved'
    ];

    // علاقة مع نموذج User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة مع نموذج Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
