<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        // تأكد من وجود منتجات ومستخدمين
        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->warn('لا يوجد مستخدمين أو منتجات لإنشاء التقييمات.');
            return;
        }

        foreach ($products as $product) {
            foreach ($users->random(2) as $user) {
                Review::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'rating' => rand(3, 5),
                    'title' => 'رائع جداً',
                    'comment' => 'منتج ممتاز أنصح به.',
                    'is_approved' => true,
                ]);
            }
        }

        $this->command->info('تم إنشاء تقييمات بنجاح.');
    }
}