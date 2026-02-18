<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $carts = Cart::with(['user', 'product.images'])->latest()->get();
        return view('carts.cart', compact('carts'));
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();

        return response()->json([
            'success' => 'Cart item deleted successfully!'
        ]);
    }
}
