<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends BaseController
{
    /**
     * Default user ID used for all cart operations.
     */
    private const USER_ID = 1;

    /**
     * Display list of cart items for user.
     */
    public function index(Request $request)
    {
        try {
            $cartItems = Cart::with('product.images')
                ->where('user_id', self::USER_ID)
                ->latest()
                ->get();

            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            return $this->sendResponse([
                'items' => $cartItems,
                'total' => round($total, 2),
                'items_count' => $cartItems->sum('quantity'),
            ], 'Cart items retrieved successfully.');
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }

    /**
     * Add a product to cart or increment quantity if it already exists.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        try {
            $product = Product::findOrFail($request->product_id);
            $quantity = $request->input('quantity', 1);

            $cartItem = Cart::where('user_id', self::USER_ID)
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                $cartItem = Cart::create([
                    'user_id' => self::USER_ID,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            }

            return $this->sendResponse(
                $cartItem->load('product.images'),
                'Product added to cart successfully.'
            );
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }

    /**
     * Update quantity of a cart item.
     */
    public function update(Request $request, Cart $cart)
    {
        try {
            if ($cart->user_id !== self::USER_ID) {
                return $this->sendError('Unauthorized.', [], 403);
            }

            $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);

            $cart->update(['quantity' => $request->quantity]);

            return $this->sendResponse(
                $cart->load('product.images'),
                'Cart item updated successfully.'
            );
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }

    /**
     * Remove a product from cart.
     */
    public function destroy(Request $request, Cart $cart)
    {
        try {
            if ($cart->user_id !== self::USER_ID) {
                return $this->sendError('Unauthorized.', [], 403);
            }

            $cart->delete();

            return $this->sendResponse(null, 'Product removed from cart successfully.');
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }

    /**
     * Clear all cart items for the user.
     */
    public function clear(Request $request)
    {
        try {
            Cart::where('user_id', self::USER_ID)->delete();

            return $this->sendResponse(null, 'Cart cleared successfully.');
        } catch (\Throwable $e) {
            return $this->sendException($e);
        }
    }
}
