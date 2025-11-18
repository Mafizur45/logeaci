<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\DB; // ✅ add this line
use Illuminate\Support\Facades\Auth;
use App\Models\Order;




class CartController extends Controller
{
    // Show cart page
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Add item to cart
    public function add(Request $request)
    {
        $id = $request->id;
        $name = $request->name;
        $price = $request->price;
        $quantity = $request->quantity ?? 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        // ✅ If using AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $this->getCartCount()
            ]);
        }

        // ✅ Normal redirect
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // Remove item from cart
    public function remove(Request $request)
    {
        $id = $request->id;
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed successfully!');
    }

    // ✅ Get cart item count for AJAX update
    public function count()
    {
        return response()->json([
            'count' => $this->getCartCount()
        ]);
    }

    // ✅ Helper function
    private function getCartCount()
    {
        $cart = session()->get('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }

    // cart product show
    public function show()
      {
  $orders = DB::table('orders')
    ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
    ->select(
        'orders.*',
        DB::raw('GROUP_CONCAT(order_items.name SEPARATOR ", ") as product_names')
    )
    ->groupBy('orders.id')
    ->orderBy('orders.id', 'DESC')
    ->get();
    return view('cart.show', compact('orders'));
    }

    public function view($id)
{
    $order = Order::findOrFail($id);

    return view('cart.view', compact('order'));
}
}
