<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryProductsSeeder extends Seeder
{
    public function run(): void
    {
        $productTemplates = [
            [
                'key' => 'complete-guide',
                'name' => 'Complete Guide to %s',
                'description' => 'A clear and practical introduction to %s, with essential concepts and examples.',
                'price' => 299.00,
                'image' => 'uploads/products/seed-complete-guide.svg',
            ],
            [
                'key' => 'essential-workbook',
                'name' => 'Essential %s Workbook',
                'description' => 'Build your knowledge of %s through focused exercises and practice activities.',
                'price' => 349.00,
                'image' => 'uploads/products/seed-workbook.svg',
            ],
            [
                'key' => 'advanced-reference',
                'name' => 'Advanced %s Reference',
                'description' => 'A detailed reference for readers looking to explore %s in greater depth.',
                'price' => 449.00,
                'image' => 'uploads/products/seed-reference.svg',
            ],
            [
                'key' => 'practical-handbook',
                'name' => 'Practical %s Handbook',
                'description' => 'Useful guidance and practical insights for learning more about %s.',
                'price' => 399.00,
                'image' => 'uploads/products/seed-handbook.svg',
            ],
            [
                'key' => 'fundamentals',
                'name' => 'Fundamentals of %s',
                'description' => 'A beginner-friendly collection covering the foundations of %s.',
                'price' => 249.00,
                'image' => 'uploads/products/seed-fundamentals.svg',
            ],
        ];

        $categories = Category::withCount([
            'products as active_products_count' => fn ($query) => $query->where('is_active', true),
        ])->orderBy('id')->get();

        foreach ($categories as $category) {
            $activeProductCount = (int) $category->active_products_count;
            $sortOrder = (int) Product::where('category_id', $category->id)->max('sort_order') + 1;

            foreach ($productTemplates as $template) {
                $name = sprintf($template['name'], $category->name);
                $slug = Str::slug($category->slug . '-' . $template['key']);
                $product = Product::where('slug', $slug)->first();

                if ($product && (int) $product->category_id !== (int) $category->id) {
                    $slug .= '-category-' . $category->id;
                    $product = Product::where('slug', $slug)->first();
                }

                if ($product) {
                    if ((int) $product->category_id === (int) $category->id) {
                        if ($product->image !== $template['image']) {
                            $product->update(['image' => $template['image']]);
                        }

                        if (! $product->is_active && $activeProductCount < 5) {
                            $product->update(['is_active' => true]);
                            $activeProductCount++;
                        }
                    }

                    continue;
                }

                if ($activeProductCount >= 5) {
                    continue;
                }

                Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => $slug,
                    'description' => sprintf($template['description'], $category->name),
                    'price' => $template['price'],
                    'image' => $template['image'],
                    'stock' => 10,
                    'is_active' => true,
                    'sort_order' => $sortOrder++,
                ]);

                $activeProductCount++;
            }
        }
    }
}
