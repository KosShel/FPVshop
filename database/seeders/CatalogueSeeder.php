<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Drones' => 'drones',
            'Components' => 'components',
            'Batteries' => 'batteries',
            'Radios' => 'radios',
            'Goggles' => 'goggles',
            'Tools' => 'tools',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $slug) {
            $categoryModels[$slug] = Category::create([
                'name' => $name,
                'slug' => $slug,
            ]);
        }

        $products = [
            [
                'name' => 'Apex 5" Freestyle Frame',
                'description' => 'The ultimate freestyle frame for FPV drones.',
                'price' => 9500, // $95.00
                'categories' => ['components'],
            ],
            [
                'name' => 'Nazgul5 V3 6S',
                'description' => 'A ready-to-fly 5-inch drone for high-speed action.',
                'price' => 34999, // $349.99
                'categories' => ['drones'],
            ],
            [
                'name' => 'Tattu R-Line 1300mAh 6S',
                'description' => 'High-performance battery for racing and freestyle.',
                'price' => 3200, // $32.00
                'categories' => ['batteries'],
            ],
            [
                'name' => 'Radiomaster TX16S MKII',
                'description' => 'The industry-standard radio controller.',
                'price' => 19999, // $199.99
                'categories' => ['radios'],
            ],
            [
                'name' => 'DJI Goggles 2',
                'description' => 'Digital HD FPV goggles for unparalleled clarity.',
                'price' => 64900, // $649.00
                'categories' => ['goggles'],
            ],
            [
                'name' => 'TS101 Smart Soldering Iron',
                'description' => 'Portable and smart soldering iron for field repairs.',
                'price' => 6500, // $65.00
                'categories' => ['tools', 'components'],
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'image_url' => 'https://placehold.co/600x400?text=' . urlencode($productData['name']),
            ]);

            foreach ($productData['categories'] as $categorySlug) {
                $product->categories()->attach($categoryModels[$categorySlug]);
            }
        }
    }
}
