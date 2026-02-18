<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed 5 products with images from public/storage/products/.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'price' => 79.99,
                'image' => 'products/product(3).png',
            ],
            [
                'name' => 'Smart Fitness Watch',
                'price' => 149.99,
                'image' => 'products/product(12).png',
            ],
            [
                'name' => 'Portable Power Bank 20000mAh',
                'price' => 39.99,
                'image' => 'products/product(14).png',
            ],
            [
                'name' => 'USB-C Fast Charging Cable',
                'price' => 12.99,
                'image' => 'products/product(18).png',
            ],
            [
                'name' => 'Noise Cancelling Earbuds',
                'price' => 99.99,
                'image' => 'products/product(19).png',
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create([
                'name' => $data['name'],
                'price' => $data['price'],
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $data['image'],
            ]);
        }
    }
}
