<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order; 
use App\Models\OrderItem;

class OrderController extends Controller
{
   public function store(Request $request)
{
    $userId = Auth::id();

    // Insert into orders table and get the inserted order ID
    $orderId = DB::table('orders')->insertGetId([
        'user_id' => $userId,
        'name' => Auth::check() ? Auth::user()->name : $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'total_amount' => $request->total_amount,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $cart = session()->get('cart');

    if ($cart) {
        foreach ($cart as $productId => $item) {
            DB::table('order_items')->insert([
                'order_id'   => $orderId,
                'product_id' => $productId,
                'name'      => $item['name'],
                'price'      => $item['price'],
                'quantity'   => $item['quantity'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    // Clear cart after order is placed
    session()->forget('cart');

    return redirect()->back()->with('success', 'Order placed successfully!');
}


      public function show($id)
{
    $order = Order::with('items.product')->findOrFail($id);
    return view('product.show', compact('order'));
}
}