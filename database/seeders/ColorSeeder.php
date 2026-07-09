<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $colors = [
            ['name' => 'أحمر', 'code' => '#FF0000'],
            ['name' => 'أخضر', 'code' => '#00FF00'],
            ['name' => 'أزرق', 'code' => '#0000FF'],
            ['name' => 'أسود', 'code' => '#000000'],
            ['name' => 'أبيض', 'code' => '#FFFFFF'],
            ['name' => 'رمادي', 'code' => '#808080'],
            ['name' => 'وردي', 'code' => '#FFC0CB'],
            ['name' => 'بنفسجي', 'code' => '#800080'],
            ['name' => 'برتقالي', 'code' => '#FFA500'],
            ['name' => 'أصفر', 'code' => '#FFFF00'],
            ['name' => 'أزرق سماوي', 'code' => '#00CED1'],
            ['name' => 'بيج', 'code' => '#F5F5DC'],
            ['name' => 'بني', 'code' => '#8B4513'],
            ['name' => 'نيلي', 'code' => '#4B0082'],
            ['name' => 'فضي', 'code' => '#C0C0C0'],
            ['name' => 'ذهبي', 'code' => '#FFD700'],
            ['name' => 'أخضر زيتوني', 'code' => '#808000'],
            ['name' => 'أزرق داكن', 'code' => '#00008B'],
            ['name' => 'أحمر غامق', 'code' => '#8B0000'],
            ['name' => 'رمادي فاتح', 'code' => '#D3D3D3'],
            ['name' => 'تركواز', 'code' => '#40E0D0'],
            ['name' => 'أرجواني', 'code' => '#E6E6FA'],
            ['name' => 'سلمون', 'code' => '#FA8072'],
            ['name' => 'ذهبي غامق', 'code' => '#B8860B'],
            ['name' => 'أخضر فاتح', 'code' => '#90EE90'],
            ['name' => 'أزرق فاتح', 'code' => '#ADD8E6'],
            ['name' => 'زهري فاتح', 'code' => '#FFB6C1'],
            ['name' => 'بني فاتح', 'code' => '#CD853F'],
            ['name' => 'أحمر مرجاني', 'code' => '#FF7F50'],
            ['name' => 'أخضر بحري', 'code' => '#2E8B57'],
        ];

        foreach ($colors as $color) {
            DB::table('colors')->insert([
                'name' => $color['name'],
                'code' => $color['code'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
