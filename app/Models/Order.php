<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_number',
        'user_id',
        'products',
        'total',
        'status',
    ];
    protected static function booted()
    {
        static::creating(function ($order) {
            $lastOrder = static::latest('id')->first();
            $nextId = $lastOrder ? $lastOrder->id + 1 : 1;
            $order->order_number = '#ORD-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        });
        static::saving(function ($order) {
            $order->total = $order->products->sum(
                fn($product) => $product->pivot->quantity * $product->pivot->price
            );
        });
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_products')->withTimestamps()->withPivot(['quantity', 'price']);
    }
    public function calcularTotal()
    {
        return $this->products->sum(function ($product) {
            return $product->pivot->price * ($product->pivot->quantity ?? 1);
        });
    }
}
