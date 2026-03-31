<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $cart = Auth::user()->cart;
        
        if (!$cart) {
            $cart = Cart::create(['user_id' => Auth::id()]);
        }
        
        $cart->load('items.product');
        
        return view('cart.index', compact('cart'));
    }
    
    public function add(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1'
    ]);

    $product = Product::findOrFail($request->product_id);

    if ($product->stock < $request->quantity) {
        return response()->json([
            'error' => 'Not enough stock available.'
        ], 400);
    }

    $cart = Auth::user()->cart;

    if (!$cart) {
        $cart = Cart::create(['user_id' => Auth::id()]);
    }

    $cartItem = CartItem::where('cart_id', $cart->id)
        ->where('product_id', $request->product_id)
        ->first();

    if ($cartItem) {
        $newQuantity = $cartItem->quantity + $request->quantity;

        if ($product->stock < $newQuantity) {
            return response()->json([
                'error' => 'Not enough stock available.'
            ], 400);
        }

        $cartItem->update(['quantity' => $newQuantity]);
    } else {
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity
        ]);
    }

    $cartCount = $cart->items()->sum('quantity');

    return response()->json([
        'success' => true,
        'cart_count' => $cartCount
    ]);
}
    
    public function update(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }
        
        $product = $item->product;
        
        if ($product->stock < $request->quantity) {
            return response()->json([
                'error' => 'Not enough stock available'
            ], 400);
        }
        
        $item->update(['quantity' => $request->quantity]);
        
        $cartCount = $item->cart->items()->sum('quantity');
        
        return response()->json([
            'success' => true,
            'cart_count' => $cartCount
        ]);
    }
    
    public function remove(CartItem $item)
    {
        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }
        
        $item->delete();
        
        $cartCount = $item->cart->items()->sum('quantity');
        
        return response()->json([
            'success' => true,
            'cart_count' => $cartCount
        ]);
    }
}