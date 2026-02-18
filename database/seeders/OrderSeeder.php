<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Seed 2 orders with order items for user_id = 1.
     */
    public function run(): void
    {
        // --- Order 1: 2 items ---
        $order1 = Order::create([
            'user_id' => 1,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => (79.99 * 2) + (39.99 * 1), // 199.97
            'status' => 'processing',
            'shipping_address' => '123 Main Street, Apt 4B, New York, NY 10001',
            'notes' => 'Please deliver before noon.',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 1,   // Wireless Bluetooth Headphones
            'quantity' => 2,
            'price' => 79.99,
            'subtotal' => 79.99 * 2,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 3,   // Portable Power Bank 20000mAh
            'quantity' => 1,
            'price' => 39.99,
            'subtotal' => 39.99,
        ]);

        // --- Order 2: 2 items ---
        $order2 = Order::create([
            'user_id' => 1,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => (149.99 * 1) + (99.99 * 3), // 449.96
            'status' => 'completed',
            'shipping_address' => '456 Oak Avenue, Suite 12, Los Angeles, CA 90001',
            'notes' => null,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => 2,   // Smart Fitness Watch
            'quantity' => 1,
            'price' => 149.99,
            'subtotal' => 149.99,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => 5,   // Noise Cancelling Earbuds
            'quantity' => 3,
            'price' => 99.99,
            'subtotal' => 99.99 * 3,
        ]);
    }
}
