<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 250;
        $total    = $subtotal + $shipping;

        return view('user.checkout.checkout', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 250;
        $total    = $subtotal + $shipping;

        // Create Order
        $order = Order::create([
            'user_id'  => auth()->id(),
            'name'     => $request->name,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $total,
            'status'   => 'pending', // default status
        ]);

        // Create Order Items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'size'       => $item->size,
                'price'      => $item->product->price,
            ]);
        }

        // Clear Cart
        CartItem::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Your order has been placed successfully!');
    }
}
