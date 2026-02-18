<?php

namespace Database\Seeders;

use App\Models\Cart;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Add 3 products to cart for user_id = 1.
     */
    public function run(): void
    {
        $cartItems = [
            [
                'user_id' => 1,
                'product_id' => 1,   // Wireless Bluetooth Headphones
                'quantity' => 2,
            ],
            [
                'user_id' => 1,
                'product_id' => 3,   // Portable Power Bank 20000mAh
                'quantity' => 1,
            ],
            [
                'user_id' => 1,
                'product_id' => 5,   // Noise Cancelling Earbuds
                'quantity' => 3,
            ],
        ];

        foreach ($cartItems as $item) {
            Cart::create($item);
        }
    }
}
