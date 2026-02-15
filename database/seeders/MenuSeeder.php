<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\Category;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $makananUtama = Category::where('slug', 'makanan-utama')->first();
        $minuman = Category::where('slug', 'minuman')->first();
        $cemilan = Category::where('slug', 'cemilan')->first();
        $dessert = Category::where('slug', 'dessert')->first();

        // Makanan Utama
        if ($makananUtama) {
            Menu::create([
                'category_id' => $makananUtama->id,
                'name' => 'Nasi Goreng Spesial',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',
                'price' => 25000,
                'is_available' => true,
                'is_recommended' => true,
                'preparation_time' => 15,
            ]);

            Menu::create([
                'category_id' => $makananUtama->id,
                'name' => 'Mie Goreng Seafood',
                'description' => 'Mie goreng dengan udang, cumi, dan sayuran',
                'price' => 30000,
                'is_available' => true,
                'is_recommended' => true,
                'preparation_time' => 20,
            ]);

            Menu::create([
                'category_id' => $makananUtama->id,
                'name' => 'Ayam Bakar Madu',
                'description' => 'Ayam bakar dengan bumbu madu spesial',
                'price' => 35000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 25,
            ]);

            Menu::create([
                'category_id' => $makananUtama->id,
                'name' => 'Sate Ayam',
                'description' => '10 tusuk sate ayam dengan bumbu kacang',
                'price' => 28000,
                'is_available' => true,
                'is_recommended' => true,
                'preparation_time' => 20,
            ]);
        }

        // Minuman
        if ($minuman) {
            Menu::create([
                'category_id' => $minuman->id,
                'name' => 'Es Teh Manis',
                'description' => 'Teh manis dingin segar',
                'price' => 5000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 5,
            ]);

            Menu::create([
                'category_id' => $minuman->id,
                'name' => 'Es Jeruk',
                'description' => 'Jus jeruk segar dengan es',
                'price' => 8000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 5,
            ]);

            Menu::create([
                'category_id' => $minuman->id,
                'name' => 'Kopi Susu',
                'description' => 'Kopi susu hangat/dingin',
                'price' => 12000,
                'is_available' => true,
                'is_recommended' => true,
                'preparation_time' => 5,
            ]);
        }

        // Cemilan
        if ($cemilan) {
            Menu::create([
                'category_id' => $cemilan->id,
                'name' => 'French Fries',
                'description' => 'Kentang goreng crispy dengan saus',
                'price' => 15000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 10,
            ]);

            Menu::create([
                'category_id' => $cemilan->id,
                'name' => 'Onion Rings',
                'description' => 'Bawang bombay goreng tepung',
                'price' => 18000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 10,
            ]);
        }

        // Dessert
        if ($dessert) {
            Menu::create([
                'category_id' => $dessert->id,
                'name' => 'Es Krim Cokelat',
                'description' => 'Es krim cokelat premium',
                'price' => 15000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 5,
            ]);

            Menu::create([
                'category_id' => $dessert->id,
                'name' => 'Puding Karamel',
                'description' => 'Puding karamel lembut',
                'price' => 12000,
                'is_available' => true,
                'is_recommended' => false,
                'preparation_time' => 5,
            ]);
        }
    }
}
