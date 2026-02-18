<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    /**
     * Seed 5 products with images copied from public/admin/products/.
     */
    public function run(): void
    {
        // Ensure the storage products directory exists
        $storageProductsPath = storage_path('app/public/products');
        if (!File::isDirectory($storageProductsPath)) {
            File::makeDirectory($storageProductsPath, 0755, true);
        }

        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'price' => 79.99,
                'source_image' => 'product(3).png',
            ],
            [
                'name' => 'Smart Fitness Watch',
                'price' => 149.99,
                'source_image' => 'product(12).png',
            ],
            [
                'name' => 'Portable Power Bank 20000mAh',
                'price' => 39.99,
                'source_image' => 'product(14).png',
            ],
            [
                'name' => 'USB-C Fast Charging Cable',
                'price' => 12.99,
                'source_image' => 'product(18).png',
            ],
            [
                'name' => 'Noise Cancelling Earbuds',
                'price' => 99.99,
                'source_image' => 'product(19).png',
            ],
        ];

        foreach ($products as $data) {
            // Copy image from public/admin/products/ to storage/app/public/products/
            $sourcePath = public_path('admin/products/' . $data['source_image']);
            $destinationPath = $storageProductsPath . '/' . $data['source_image'];

            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $destinationPath);
            }

            $product = Product::create([
                'name' => $data['name'],
                'price' => $data['price'],
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'products/' . $data['source_image'],
            ]);
        }
    }
}
