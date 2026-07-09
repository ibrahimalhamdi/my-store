<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // 1️⃣ إدراج الفئات الرئيسية
        $categories = [
            [
                'name' => 'الإلكترونيات',
                'slug' => 'electronics',
                'description' => 'أحدث الأجهزة الإلكترونية والكهربائية',
                'img' => 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'الملابس',
                'slug' => 'clothing',
                'description' => 'ملابس للرجال والنساء والأطفال',
                'img' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'الأثاث',
                'slug' => 'furniture',
                'description' => 'أثاث منزلي ومكتبي عالي الجودة',
                'img' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'الأغذية',
                'slug' => 'groceries',
                'description' => 'منتجات غذائية طازجة ومعلبة',
                'img' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'الرياضة',
                'slug' => 'sports',
                'description' => 'معدات رياضية وملابس رياضية',
                'img' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'الجمال والعناية الشخصية',
                'slug' => 'beauty',
                'description' => 'منتجات العناية بالبشرة والشعر',
                'img' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'الكتب والوسائط',
                'slug' => 'books-media',
                'description' => 'كتب، أفلام، ألعاب، وموسيقى',
                'img' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80',
            ]
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insert(array_merge($cat, [
                'parent_id' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]));
        }

        // 2️⃣ الحصول على معرفات الفئات الرئيسية بعد الإدراج
        $electronicsId = DB::table('categories')->where('slug', 'electronics')->value('id');
        $clothingId = DB::table('categories')->where('slug', 'clothing')->value('id');
        $furnitureId = DB::table('categories')->where('slug', 'furniture')->value('id');
        $groceriesId = DB::table('categories')->where('slug', 'groceries')->value('id');
        $sportsId = DB::table('categories')->where('slug', 'sports')->value('id');
        $beautyId = DB::table('categories')->where('slug', 'beauty')->value('id');
        $booksId = DB::table('categories')->where('slug', 'books-media')->value('id');

        // 3️⃣ الفئات الفرعية لكل فئة رئيسية
        $subcategories = [
            // الإلكترونيات
            [
                ['name' => 'الهواتف الذكية', 'slug' => 'smartphones', 'parent_id' => $electronicsId, 'description' => 'أحدث الهواتف الذكية بمواصفات عالية', 'img' => 'https://images.pexels.com/photos/788946/pexels-photo-788946.jpeg'],
                ['name' => 'أجهزة الكمبيوتر', 'slug' => 'computers', 'parent_id' => $electronicsId, 'description' => 'لابتوبات، أجهزة كمبيوتر مكتبية، وملحقات', 'img' => 'https://images.pexels.com/photos/18105/pexels-photo.jpg'],
                ['name' => 'التلفزيونات', 'slug' => 'televisions', 'parent_id' => $electronicsId, 'description' => 'شاشات تلفزيون ذكية بجودة عالية', 'img' => 'https://images.pexels.com/photos/5721908/pexels-photo-5721908.jpeg'],
                ['name' => 'الأجهزة المنزلية', 'slug' => 'home-appliances', 'parent_id' => $electronicsId, 'description' => 'ثلاجات، غسالات، أفران، وغيرها', 'img' => 'https://images.pexels.com/photos/2635038/pexels-photo-2635038.jpeg']
            ],
            // الملابس
            [
                ['name' => 'ملابس رجالية', 'slug' => 'mens-clothing', 'parent_id' => $clothingId, 'description' => 'ملابس عصرية للرجال', 'img' => 'https://images.pexels.com/photos/1043474/pexels-photo-1043474.jpeg'],
                ['name' => 'ملابس نسائية', 'slug' => 'womens-clothing', 'parent_id' => $clothingId, 'description' => 'أزياء حديثة للسيدات', 'img' => 'https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg'],
                ['name' => 'ملابس الأطفال', 'slug' => 'kids-clothing', 'parent_id' => $clothingId, 'description' => 'ملابس مريحة وجميلة للأطفال', 'img' => 'https://images.pexels.com/photos/587741/pexels-photo-587741.jpeg'],
                ['name' => 'الأحذية', 'slug' => 'shoes', 'parent_id' => $clothingId, 'description' => 'أحذية للرجال والنساء والأطفال', 'img' => 'https://images.pexels.com/photos/2529148/pexels-photo-2529148.jpeg']
            ],
            // الأثاث
            [
                ['name' => 'أثاث غرف النوم', 'slug' => 'bedroom-furniture', 'parent_id' => $furnitureId, 'description' => 'أسرة، خزائن، وطاولات لغرف النوم', 'img' => 'https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg'],
                ['name' => 'أثاث غرف المعيشة', 'slug' => 'living-room-furniture', 'parent_id' => $furnitureId, 'description' => 'كنب، طاولات قهوة، وخزانات عرض', 'img' => 'https://images.pexels.com/photos/1866149/pexels-photo-1866149.jpeg'],
                ['name' => 'أثاث المطبخ', 'slug' => 'kitchen-furniture', 'parent_id' => $furnitureId, 'description' => 'طاولات وكراسي المطبخ', 'img' => 'https://images.pexels.com/photos/5824873/pexels-photo-5824873.jpeg'],
                ['name' => 'أثاث المكاتب', 'slug' => 'office-furniture', 'parent_id' => $furnitureId, 'description' => 'مكاتب، كراسي مكتبية، وخزانات ملفات', 'img' => 'https://images.pexels.com/photos/380768/pexels-photo-380768.jpeg']
            ],
            // الأغذية
            [
                ['name' => 'الفواكه والخضروات', 'slug' => 'fruits-vegetables', 'parent_id' => $groceriesId, 'description' => 'فواكه وخضروات طازجة', 'img' => 'https://images.pexels.com/photos/533280/pexels-photo-533280.jpeg'],
                ['name' => 'منتجات الألبان', 'slug' => 'dairy-products', 'parent_id' => $groceriesId, 'description' => 'حليب، جبن، زبدة، وألبان أخرى', 'img' => 'https://images.pexels.com/photos/221083/pexels-photo-221083.jpeg'],
                ['name' => 'المعلبات', 'slug' => 'canned-food', 'parent_id' => $groceriesId, 'description' => 'أطعمة معلبة وحفظات', 'img' => 'https://images.pexels.com/photos/4202924/pexels-photo-4202924.jpeg'],
                ['name' => 'المشروبات', 'slug' => 'beverages', 'parent_id' => $groceriesId, 'description' => 'مشروبات غازية، عصائر، ومياه', 'img' => 'https://images.pexels.com/photos/312080/pexels-photo-312080.jpeg']
            ],
            // الرياضة
            [
                ['name' => 'معدات اللياقة البدنية', 'slug' => 'fitness-equipment', 'parent_id' => $sportsId, 'description' => 'أجهزة رياضية للجيم والمنزل', 'img' => 'https://images.pexels.com/photos/221247/pexels-photo-221247.jpeg'],
                ['name' => 'الرياضات الجماعية', 'slug' => 'team-sports', 'parent_id' => $sportsId, 'description' => 'معدات كرة القدم، السلة، الطائرة، وغيرها', 'img' => 'https://images.pexels.com/photos/274422/pexels-photo-274422.jpeg'],
                ['name' => 'الرياضات الخارجية', 'slug' => 'outdoor-sports', 'parent_id' => $sportsId, 'description' => 'معدات التخييم، الصيد، وركوب الدراجات', 'img' => 'https://images.pexels.com/photos/1763075/pexels-photo-1763075.jpeg'],
                ['name' => 'الملابس الرياضية', 'slug' => 'sportswear', 'parent_id' => $sportsId, 'description' => 'ملابس رياضية للرجال والنساء', 'img' => 'https://images.pexels.com/photos/1954524/pexels-photo-1954524.jpeg']
            ],
            // الجمال
            [
                ['name' => 'العناية بالبشرة', 'slug' => 'skincare', 'parent_id' => $beautyId, 'description' => 'منتجات تنظيف وترطيب البشرة', 'img' => 'https://images.pexels.com/photos/4041392/pexels-photo-4041392.jpeg'],
                ['name' => 'العناية بالشعر', 'slug' => 'haircare', 'parent_id' => $beautyId, 'description' => 'شامبو، بلسم، ومنتجات تصفيف الشعر', 'img' => 'https://images.pexels.com/photos/3997373/pexels-photo-3997373.jpeg'],
                ['name' => 'مستحضرات التجميل', 'slug' => 'cosmetics', 'parent_id' => $beautyId, 'description' => 'مكياج ومنتجات تجميل', 'img' => 'https://images.pexels.com/photos/2536965/pexels-photo-2536965.jpeg'],
                ['name' => 'العطور', 'slug' => 'perfumes', 'parent_id' => $beautyId, 'description' => 'عطور للرجال والنساء', 'img' => 'https://images.pexels.com/photos/965989/pexels-photo-965989.jpeg']
            ],
            // الكتب والوسائط
            [
                ['name' => 'الكتب', 'slug' => 'books', 'parent_id' => $booksId, 'description' => 'كتب في مختلف المجالات', 'img' => 'https://images.pexels.com/photos/256450/pexels-photo-256450.jpeg'],
                ['name' => 'الأفلام والمسلسلات', 'slug' => 'movies-series', 'parent_id' => $booksId, 'description' => 'أفلام ومسلسلات على أقراص DVD و Blu-ray', 'img' => 'https://images.pexels.com/photos/7991579/pexels-photo-7991579.jpeg'],
                ['name' => 'الموسيقى', 'slug' => 'music', 'parent_id' => $booksId, 'description' => 'ألبومات موسيقية وأغاني', 'img' => 'https://images.pexels.com/photos/934067/pexels-photo-934067.jpeg'],
                ['name' => 'ألعاب الفيديو', 'slug' => 'video-games', 'parent_id' => $booksId, 'description' => 'ألعاب لأجهزة الكمبيوتر والكونسول', 'img' => 'https://images.pexels.com/photos/3165335/pexels-photo-3165335.jpeg']
            ]
        ];

        // 4️⃣ إدراج الفئات الفرعية
        foreach ($subcategories as $group) {
            foreach ($group as $sub) {
                DB::table('categories')->insert(array_merge($sub, [
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now
                ]));
            }
        }
    }
}