<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\CartItem;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

public function create()
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403);
    }

    return view('products.create');
}

public function store(Request $request)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403);
    }

    $validated = $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'image' => 'nullable|image'
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('products', 'public');
    }

    Product::create($validated);

    return redirect('/');
}

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

public function edit(Product $product)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403);
    }

    return view('products.edit', compact('product'));
}

public function update(Request $request, Product $product)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403);
    }

    $validated = $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer'
    ]);

    $product->update($validated);

    return redirect('/');
}

public function destroy(Product $product)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403);
    }

    $product->delete();

    return redirect('/');
}

public function buy(Product $product)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    Order::create([
        'user_id' => Auth::id(),
        'product_id' => $product->id,
        'quantity' => 1,
        'total_price' => $product->price,
        'status' => 'pending'
    ]);

    return redirect('/')->with('success', 'Order placed successfully!');
}

public function orders()
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $orders = Order::where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('orders.index', compact('orders'));
}

public function addToCart(Product $product)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $existing = CartItem::where('user_id', Auth::id())
        ->where('product_id', $product->id)
        ->first();

    if ($existing) {

        $existing->quantity += 1;
        $existing->save();

    } else {

        CartItem::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => 1
        ]);

    }

    return redirect('/cart')->with('success', 'Added to cart!');
}

public function cart()
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $cartItems = CartItem::where('user_id', Auth::id())->get();

    return view('cart.index', compact('cartItems'));
}

public function checkout()
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $cartItems = CartItem::where('user_id', Auth::id())->get();

    foreach ($cartItems as $item) {

        Order::create([
            'user_id' => Auth::id(),
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'total_price' => $item->product->price * $item->quantity,
            'status' => 'pending'
        ]);

    }

    CartItem::where('user_id', Auth::id())->delete();

    return redirect('/')->with('success', 'Order placed successfully!');
}

}