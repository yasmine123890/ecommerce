<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
    ];
    
    /**
     * Get the user that owns the cart
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the items in the cart
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
    
    /**
     * Calculate total price of cart
     */
    public function totalPrice()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->product->price * $item->quantity;
        }
        return $total;
    }
    
    /**
     * Get total items count
     */
    public function totalItems()
    {
        return $this->items()->sum('quantity');
    }
    
    /**
     * Check if cart is empty
     */
    public function isEmpty()
    {
        return $this->items()->count() === 0;
    }
    
    /**
     * Clear all items from cart
     */
    public function clear()
    {
        $this->items()->delete();
    }
}