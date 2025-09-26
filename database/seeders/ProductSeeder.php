<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id')->toArray();

        $products = [
            [
                'name' => 'Keripik Pisang Balado',
                'price' => 15000,
                'stock' => 50,
            ],
            [
                'name' => 'Keripik Singkong Balado',
                'price' => 12000,
                'stock' => 40,
            ],
            [
                'name' => 'Keripik Ubi Pedas Manis',
                'price' => 17000,
                'stock' => 30,
            ],
            [
                'name' => 'Keripik Kentang Original',
                'price' => 20000,
                'stock' => 25,
            ],
            [
                'name' => 'Keripik Pisang Coklat',
                'price' => 18000,
                'stock' => 35,
            ],
        ];

        foreach ($products as $item) {
            Product::create([
                'name' => $item['name'],
                'slug' => Str::slug($item['name']) . '-' . Str::random(5),
                'description' => 'Produk enak dan renyah: ' . $item['name'],
                'sku' => 'SKU-' . strtoupper(Str::random(6)),
                'price' => $item['price'],
                'stock' => $item['stock'],
                'category_id' => !empty($categories) ? $categories[array_rand($categories)] : null,
            ]);
        }
    }
}
