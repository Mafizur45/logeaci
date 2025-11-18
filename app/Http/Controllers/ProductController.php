<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;


class ProductController extends Controller
{
    public function shop(){
        return view('product.shop');
    }

    public function about(){
        return view('product.about');
    }

    public function contact(){
        return view('product.contact');
    }

    public function index(){
        $products = Product::all();
        return view('product.index', compact('products'));
    }

    public function create(){
        return view ('product.create');
    }

    public function store(Request $request){

        Product::create([
            'title'=> $request->title,
            'quantity' => $request->quantity,
            'price' => $request->price
        ]);
        return redirect()->route('product.index');
    }

  
    public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('product.edit', compact('product'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'quantity' => 'required|integer',
        'price' => 'required|numeric',
    ]);

    $product = Product::findOrFail($id);

    $product->title = $request->title;
    $product->quantity = $request->quantity;
    $product->price = $request->price;

    $product->save();

    return redirect()->route('product.index')->with('success', 'Product updated successfully!');
}

public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully!');
}


}
