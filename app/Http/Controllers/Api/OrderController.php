<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends BaseController
{
    /**
     * Default user ID used for all order operations.
     */
    private const USER_ID = 1;

    /**
     * Display list of orders for the user.
     */
    public function index(Request $request)
    {
        try {
            $orders = Order::with('items.product.images')
                ->where('user_id', self::USER_ID)
                ->latest()
                ->get();

            return $this->sendResponse($orders, 'Orders retrieved successfully.');
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }

    /**
     * Place a new order from the user's cart items.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $cartItems = Cart::with('product')
                ->where('user_id', self::USER_ID)
                ->get();

            if ($cartItems->isEmpty()) {
                return $this->sendError('Your cart is empty. Add some products first.', [], 422);
            }

            $order = DB::transaction(function () use ($request, $cartItems) {
                $totalAmount = 0;

                // Create the order
                $order = Order::create([
                    'user_id' => self::USER_ID,
                    'order_number' => Order::generateOrderNumber(),
                    'total_amount' => 0, // Will be updated after items
                    'status' => 'pending',
                    'shipping_address' => $request->input('shipping_address'),
                    'notes' => $request->input('notes'),
                ]);

                // Create order items from cart
                foreach ($cartItems as $cartItem) {
                    $subtotal = $cartItem->product->price * $cartItem->quantity;
                    $totalAmount += $subtotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'quantity' => $cartItem->quantity,
                        'price' => $cartItem->product->price,
                        'subtotal' => $subtotal,
                    ]);
                }

                // Update total amount
                $order->update(['total_amount' => round($totalAmount, 2)]);

                // Clear cart
                Cart::where('user_id', self::USER_ID)->delete();

                return $order;
            });

            return $this->sendResponse(
                $order->load('items.product.images'),
                'Order placed successfully.'
            );
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }

    /**
     * Display a specific order.
     */
    public function show(Request $request, Order $order)
    {
        try {
            if ($order->user_id !== self::USER_ID) {
                return $this->sendError('Unauthorized.', [], 403);
            }

            return $this->sendResponse(
                $order->load('items.product.images'),
                'Order retrieved successfully.'
            );
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }
}
