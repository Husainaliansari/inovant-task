<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        return view('orders.order', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product.images', 'user');

        return response()->json([
            'order' => $order
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => 'Order status updated successfully!'
        ]);
    }
}
