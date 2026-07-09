<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('banners')->insert([
            [
                'title' => 'خصم يصل إلى 50%',
                'subtitle' => 'اكتشف أحدث العروض على الإلكترونيات',
                'image_url' => 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/electronics',
                'button_text' => 'تسوق الآن',
                'display_order' => 1,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'مجموعة الصيف الجديدة',
                'subtitle' => 'أزياء صيفية عصرية للرجال والنساء',
                'image_url' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/clothing',
                'button_text' => 'اكتشف المجموعة',
                'display_order' => 2,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonths(2),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'أثاث منزلي فاخر',
                'subtitle' => 'خصم 30% على جميع قطع الأثاث',
                'image_url' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/furniture',
                'button_text' => 'تصفح الأثاث',
                'display_order' => 3,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'عروض الأغذية الطازجة',
                'subtitle' => 'فواكه وخضروات طازجة بأسعار مميزة',
                'image_url' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/groceries',
                'button_text' => 'اطلب الآن',
                'display_order' => 4,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addWeek(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'معدات رياضية حديثة',
                'subtitle' => 'احصل على جسم مثالي بأفضل المعدات',
                'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/sports',
                'button_text' => 'تسوق المعدات',
                'display_order' => 5,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'عروض العناية الشخصية',
                'subtitle' => 'خصم 25% على مستحضرات التجميل والعطور',
                'image_url' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/beauty',
                'button_text' => 'استفد من العرض',
                'display_order' => 6,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'مكتبة رقمية شاملة',
                'subtitle' => 'آلاف الكتب والإصدارات الجديدة',
                'image_url' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'link_url' => '/categories/books-media',
                'button_text' => 'استكشف الكتب',
                'display_order' => 7,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addYear(),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

    }

}
