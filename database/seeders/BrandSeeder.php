<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('brands')->insert([
            [
                'name' => 'سامسونج',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/24/Samsung_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'أبل',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'سوني',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/c/ca/Sony_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'كانون',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/4/45/Canon_Logo_%28new%29.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'جوجل',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'لينوفو',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/4/4d/Lenovo_logo_2015.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'ديل',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/1/18/Dell_logo_2016.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'أسوس',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/2e/ASUS_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'إتش بي',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/ad/HP_logo_2012.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'فيت بيت',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/6/6c/Fitbit_logo_2016.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'أمازفيت',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/9e/Amazfit_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'بوز',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/22/Bose_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'جاي بي إل',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/0/0b/JBL_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'نيكون',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/3/3c/Nikon_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'فوجي فيلم',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/0/00/Fujifilm_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'غوبرو',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/9e/GoPro_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'إل جي',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/20/LG_symbol.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'توشيبا',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/28/Toshiba_logo_red.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'فيليبس',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/56/Philips_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'مايكروسوفت',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/96/Microsoft_logo_%282012%29.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'نينتندو',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/0/0d/Nintendo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'فالف',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/3/3f/Valve_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'نست',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5a/Nest_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رينج',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/3/32/Ring_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'أمازون',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'روبو روك',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/4/4b/Roborock_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'تيمبكين',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5f/Timbuk2_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'أنكر',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/7/7e/Anker_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'ويسترن ديجيتال',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/7/7e/Western_Digital_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'سيجيت',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/8/8a/Seagate_Technology_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'تي بي-لينك',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/3/32/TP-Link_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'لوجيتك',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/7/71/Logitech_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'ريزر',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5e/Razer_Snake_Logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'يوبيكي',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/9f/Ubiquiti_Networks_logo.svg',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}