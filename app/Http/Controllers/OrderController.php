<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::select('id', 'user_id', 'order_number')->with('products:id,name')->get();
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'user_id' => 'nullable|exists:users,id',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $order = Order::create([
            'order_number' => $validated['order_number'],
            'user_id' => $validated['user_id'] ?? auth()->user()->id ?? null,
        ]);

        $attachData = [];
        foreach ($validated['products'] as $prod) {
            $attachData[$prod['id']] = ['quantity' => $prod['quantity']];
        }

        $order->products()->attach($attachData);

        return response()->json([
            'success' => true,
            'data' => $order->load('products')
        ]);
    }

}
