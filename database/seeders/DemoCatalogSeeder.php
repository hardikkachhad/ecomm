<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    /**
     * Seed initial categories and sample products so the storefront renders immediately.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Smart gadgets, audio gear, and everyday tech accessories.',
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Modern footwear, eyewear, and lifestyle essentials.',
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'description' => 'Minimalist desk lighting, bags, and workspace decor.',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $catData) {
            $category = Category::firstOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
            $categoryMap[$catData['slug']] = $category->id;
        }

        $products = [
            [
                'category_id' => $categoryMap['electronics'],
                'name' => 'Wireless Studio Headphones',
                'slug' => 'wireless-studio-headphones',
                'description' => 'Active noise-cancelling over-ear headphones with 40-hour battery life and crisp studio sound.',
                'price' => 2499.00,
                'image' => 'uploads/products/headphones.svg',
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['electronics'],
                'name' => 'Chrono Smart Watch',
                'slug' => 'chrono-smart-watch',
                'description' => 'AMOLED fitness & notification smartwatch with heart-rate tracking and 7-day battery.',
                'price' => 3299.00,
                'image' => 'uploads/products/watch.svg',
                'stock' => 18,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['fashion'],
                'name' => 'Urban Runner Sneakers',
                'slug' => 'urban-runner-sneakers',
                'description' => 'Lightweight breathable mesh sneakers built for daily comfort and street style.',
                'price' => 1899.00,
                'image' => 'uploads/products/sneakers.svg',
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['fashion'],
                'name' => 'Polarized Classic Sunglasses',
                'slug' => 'polarized-classic-sunglasses',
                'description' => 'UV400 polarized lenses in a lightweight matte frame for crisp outdoor vision.',
                'price' => 899.00,
                'image' => 'uploads/products/sunglasses.svg',
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['home-living'],
                'name' => 'Commuter Laptop Backpack',
                'slug' => 'commuter-laptop-backpack',
                'description' => 'Water-resistant 16-inch laptop backpack with ergonomic straps and hidden organizer.',
                'price' => 1499.00,
                'image' => 'uploads/products/backpack.svg',
                'stock' => 22,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['home-living'],
                'name' => 'Minimalist LED Desk Lamp',
                'slug' => 'minimalist-led-desk-lamp',
                'description' => 'Touch-dimmable aluminum desk lamp with 3 color temperatures for study and work.',
                'price' => 1199.00,
                'image' => 'uploads/products/lamp.svg',
                'stock' => 15,
                'is_active' => true,
            ],
        ];

        foreach ($products as $prodData) {
            Product::firstOrCreate(
                ['slug' => $prodData['slug']],
                $prodData
            );
        }
    }
}
