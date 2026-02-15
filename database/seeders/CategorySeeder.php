<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan Utama',
                'description' => 'Menu makanan utama dan hidangan pokok',
                'icon' => '🍛',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Minuman',
                'description' => 'Berbagai pilihan minuman segar',
                'icon' => '🥤',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Cemilan',
                'description' => 'Snack dan makanan ringan',
                'icon' => '🍟',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Dessert',
                'description' => 'Hidangan penutup dan pencuci mulut',
                'icon' => '🍰',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Paket Hemat',
                'description' => 'Paket combo hemat dan ekonomis',
                'icon' => '📦',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
