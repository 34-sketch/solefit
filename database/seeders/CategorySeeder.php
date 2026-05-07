<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Running Shoes',
                'slug' => 'running-shoes',
                'description' => 'High-performance running shoes for athletes',
                'is_active' => true,
            ],
            [
                'name' => 'Basketball Shoes',
                'slug' => 'basketball-shoes',
                'description' => 'Professional basketball footwear',
                'is_active' => true,
            ],
            [
                'name' => 'Casual Sneakers',
                'slug' => 'casual-sneakers',
                'description' => 'Stylish sneakers for everyday wear',
                'is_active' => true,
            ],
            [
                'name' => 'Training Shoes',
                'slug' => 'training-shoes',
                'description' => 'Versatile shoes for gym and training',
                'is_active' => true,
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Fashion-forward lifestyle sneakers',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
