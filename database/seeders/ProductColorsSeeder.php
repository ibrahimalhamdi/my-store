<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductColorsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // الحصول على جميع المنتجات والألوان
        $products = DB::table('products')->get();
        $colors = DB::table('colors')->get();

        // لكل منتج، نربط 3-5 ألوان عشوائية
        foreach ($products as $product) {
            // تحديد عدد الألوان للمنتج (بين 3 و5)
            $colorCount = rand(3, 5);

            // اختيار ألوان عشوائية
            $selectedColors = $colors->random($colorCount);

            // إضافة العلاقة بين المنتج والألوان
            foreach ($selectedColors as $color) {
                DB::table('product_colors')->insert([
                    'product_id' => $product->id,
                    'color_id' => $color->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // إضافة بعض الألوان المحددة لمنتجات معينة
        $this->assignSpecificColors();
    }

    protected function assignSpecificColors(): void
    {
        $now = Carbon::now();

        // هواتف ذكية - ألوان شائعة
        $smartphones = DB::table('products')
            ->where('category_id', DB::table('categories')->where('name', 'الهواتف الذكية')->first()->id)
            ->get();

        $phoneColors = DB::table('colors')
            ->whereIn('name', ['أسود', 'أبيض', 'فضي', 'ذهبي', 'أزرق', 'أحمر'])
            ->pluck('id');

        foreach ($smartphones as $phone) {
            DB::table('product_colors')->where('product_id', $phone->id)->delete();
            $selectedColors = $phoneColors->random(rand(3, 5));

            foreach ($selectedColors as $colorId) {
                DB::table('product_colors')->insert([
                    'product_id' => $phone->id,
                    'color_id' => $colorId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // ملابس - ألوان متنوعة
        $clothing = DB::table('products')
            ->whereIn('category_id', [
                DB::table('categories')->where('name', 'ملابس رجالية')->first()->id,
                DB::table('categories')->where('name', 'ملابس نسائية')->first()->id,
                DB::table('categories')->where('name', 'ملابس الأطفال')->first()->id
            ])
            ->get();

        $clothingColors = DB::table('colors')
            ->whereIn('name', ['أحمر', 'أزرق', 'أخضر', 'أسود', 'أبيض', 'رمادي', 'وردي', 'بنفسجي', 'أصفر'])
            ->pluck('id');

        foreach ($clothing as $item) {
            DB::table('product_colors')->where('product_id', $item->id)->delete();
            $selectedColors = $clothingColors->random(rand(3, 6));

            foreach ($selectedColors as $colorId) {
                DB::table('product_colors')->insert([
                    'product_id' => $item->id,
                    'color_id' => $colorId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // أثاث - ألوان خشبية ومحايدة
        $furniture = DB::table('products')
            ->whereIn('category_id', [
                DB::table('categories')->where('name', 'أثاث غرف النوم')->first()->id,
                DB::table('categories')->where('name', 'أثاث غرف المعيشة')->first()->id,
                DB::table('categories')->where('name', 'أثاث المطبخ')->first()->id,
                DB::table('categories')->where('name', 'أثاث المكاتب')->first()->id
            ])
            ->get();

        $furnitureColors = DB::table('colors')
            ->whereIn('name', ['بني', 'بيج', 'أسود', 'أبيض', 'رمادي', 'ذهبي', 'فضي'])
            ->pluck('id');

        foreach ($furniture as $item) {
            DB::table('product_colors')->where('product_id', $item->id)->delete();
            $selectedColors = $furnitureColors->random(rand(2, 4));

            foreach ($selectedColors as $colorId) {
                DB::table('product_colors')->insert([
                    'product_id' => $item->id,
                    'color_id' => $colorId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
