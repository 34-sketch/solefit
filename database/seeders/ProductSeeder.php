<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Running Shoes
            [
                'category_id' => 1,
                'name' => 'Nike Air Zoom Pegasus 40',
                'slug' => 'nike-air-zoom-pegasus-40',
                'description' => 'Responsive cushioning in the Pegasus provides an energized ride for everyday road running.',
                'brand' => 'Nike',
                'price' => 6500.00,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Adidas Ultraboost 23',
                'slug' => 'adidas-ultraboost-23',
                'description' => 'Experience energy return with every step in these premium running shoes.',
                'brand' => 'Adidas',
                'price' => 8500.00,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            
            // Basketball Shoes
            [
                'category_id' => 2,
                'name' => 'Nike LeBron 21',
                'slug' => 'nike-lebron-21',
                'description' => 'Built for explosive power and court control.',
                'brand' => 'Nike',
                'price' => 9500.00,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1579338559194-a162d19bf842?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Air Jordan 38',
                'slug' => 'air-jordan-38',
                'description' => 'Legendary performance meets iconic style.',
                'brand' => 'Jordan',
                'price' => 10500.00,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1552346154-21d32810aba3?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            
            // Casual Sneakers
            [
                'category_id' => 3,
                'name' => 'Nike Air Force 1',
                'slug' => 'nike-air-force-1',
                'description' => 'The iconic sneaker that started it all. Classic style for everyday wear.',
                'brand' => 'Nike',
                'price' => 5500.00,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Adidas Stan Smith',
                'slug' => 'adidas-stan-smith',
                'description' => 'Timeless tennis-inspired sneakers with clean lines.',
                'brand' => 'Adidas',
                'price' => 4500.00,
                'stock' => 35,
                'image' => 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Converse Chuck Taylor All Star',
                'slug' => 'converse-chuck-taylor',
                'description' => 'The original canvas sneaker. A cultural icon.',
                'brand' => 'Converse',
                'price' => 3500.00,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1607522370275-f14206abe5d3?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Vans Old Skool',
                'slug' => 'vans-old-skool',
                'description' => 'Skate-inspired style with the iconic side stripe.',
                'brand' => 'Vans',
                'price' => 3800.00,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=500',
                'is_featured' => true,
                'is_active' => true,
            ],
            
            // Training Shoes
            [
                'category_id' => 4,
                'name' => 'Nike Metcon 9',
                'slug' => 'nike-metcon-9',
                'description' => 'Built for high-intensity training and weightlifting.',
                'brand' => 'Nike',
                'price' => 7500.00,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=500',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Reebok Nano X3',
                'slug' => 'reebok-nano-x3',
                'description' => 'Versatile training shoe for any workout.',
                'brand' => 'Reebok',
                'price' => 6800.00,
                'stock' => 22,
                'image' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=500',
                'is_featured' => false,
                'is_active' => true,
            ],
            
            // Lifestyle
            [
                'category_id' => 5,
                'name' => 'New Balance 550',
                'slug' => 'new-balance-550',
                'description' => 'Retro basketball style meets modern comfort.',
                'brand' => 'New Balance',
                'price' => 6200.00,
                'stock' => 28,
                'image' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=500',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Puma Suede Classic',
                'slug' => 'puma-suede-classic',
                'description' => 'Iconic suede sneaker with timeless appeal.',
                'brand' => 'Puma',
                'price' => 4200.00,
                'stock' => 32,
                'image' => 'https://images.unsplash.com/photo-1584735175315-9d5df23860e6?w=500',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
