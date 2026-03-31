<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function checkout()
    {
        $cart = Auth::user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }
        
        $cart->load('items.product');
        
        return view('checkout.index', compact('cart'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,card'
        ]);
        
        $cart = Auth::user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }
        
        DB::beginTransaction();
        
        try {
            $totalPrice = 0;
            
            foreach ($cart->items as $item) {
                $product = $item->product;
                
                if ($product->stock < $item->quantity) {
                    throw new \Exception("Not enough stock for {$product->name}");
                }
                
                $totalPrice += $product->price * $item->quantity;
            }
            
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'status' => 'pending'
            ]);
            
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);
                
                $item->product->decrement('stock', $item->quantity);
            }
            
            $cart->items()->delete();
            
            DB::commit();
            
            return redirect()->route('orders.show', $order)
                ->with('success', 'Order placed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        
        $order->load('items.product');
        
        return view('orders.show', compact('order'));
    }
}