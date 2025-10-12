<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\CarritoProductos;
use App\Models\Productos;
use App\Models\Orden;
use App\Models\OrdenProductos;
use Illuminate\Support\Facades\DB;


class CartService
{
    public function getOrCreateCart(?int $userId = null, ?string $sessionId = null): Carrito
    {
        $query = Carrito::query();
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }

        $cart = $query->first();

        if (!$cart) {
            $cart = Carrito::create([
                'user_id' => $userId,
                'session_id' => $sessionId
            ]);
        }

        return $cart;
    }
    public function addItem(Carrito $cart, int $productId, int $quantity = 1): CarritoProductos
    {
        $product = Productos::findOrFail($productId);

        if ($product->stock < $quantity) {
            throw new \Exception('Stock insuficiente');
        }

        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;

            if ($product->stock < $newQuantity) {
                throw new \Exception('Stock insuficiente');
            }

            $cartItem->update([
                'quantity' => $newQuantity
            ]);
        } else {
            $cartItem = $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $product->price
            ]);
        }


        return $cartItem;
    }

    public function updateItemQuantity(CarritoProductos $cartItem, int $quantity): CarritoProductos
    {
        if ($quantity <= 0) {
            $cartItem->delete();
            return $cartItem;
        }

        $product = $cartItem->product;

        if ($product->stock < $quantity) {
            throw new \Exception('Stock insuficiente');
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cartItem;
    }
    public function removeItem(CarritoProductos $cartItem): bool
    {
        return $cartItem->delete();
    }

    public function clearCart(Carrito $cart): bool
    {
        return $cart->items()->delete();
    }
     public function checkout(Carrito $cart, ?string $shippingAddress = null): Orden
    {
        return DB::transaction(function () use ($cart, $shippingAddress) {
            $subtotal = $cart->subtotal;
            $tax = $subtotal * 0.18; // 18% impuesto
            $total = $subtotal + $tax;

            $order = Orden::create([
                'user_id' => $cart->user_id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'pending',
                'shipping_address' => $shippingAddress
            ]);

            foreach ($cart->items as $item) {
                OrdenProductos::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->subtotal
                ]);

                // Reducir stock
                $product = $item->product;
                $product->decrement('stock', $item->quantity);
            }

            // Limpiar carrito
            $this->clearCart($cart);

            return $order;
        });
    }
    public function getCartWithItems(Carrito $cart)
    {
        return $cart->load(['items.product']);
    }
}
