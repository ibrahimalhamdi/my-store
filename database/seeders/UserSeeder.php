<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'ابراهيم محمد الحمدي',
                'email' => 'ibrahimalhamdi76@gmail.com',
                'password' => Hash::make('77447744'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'اسماعيل ابراهيم الحمدي',
                'email' => 'ibrahimalhamdi767@gmail.com',
                'password' => Hash::make('77447744'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}