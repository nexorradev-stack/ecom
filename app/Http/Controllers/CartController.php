<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('frontend.cart', compact('cartItems'));
    }

    public function add(Request $request)
{
    $quantity = $request->input('quantity', $request->input('qty', 1));

    $request->validate([
        'product_id' => 'required|exists:products,id',
        'size'       => 'nullable|string|max:50',
    ]);

    if ($quantity < 1) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid quantity'
        ], 422);
    }

    $cartItem = CartItem::where('user_id', auth()->id())
        ->where('product_id', $request->product_id)
        ->where('size', $request->size)
        ->first();

    if ($cartItem) {
        $cartItem->quantity += $quantity;
        $cartItem->save();
    } else {
        CartItem::create([
            'user_id'    => auth()->id(),
            'product_id' => $request->product_id,
            'quantity'   => $quantity,
            'size'       => $request->size,
        ]);
    }

    // 👇 calculate updated count
    $cartCount = CartItem::where('user_id', auth()->id())->sum('quantity');

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart',
        'count'   => $cartCount, // 👈 send count
    ], 200);
}



   public function update(Request $request, $id)
    {
        // If JSON, return JSON validation responses
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        // IMPORTANT: don't use findOrFail() after where(); use firstOrFail() with both conditions
        $item = CartItem::with('product')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $item->quantity = (int) $request->input('quantity');
        $item->save();

        $rowTotal = $item->product->price * $item->quantity;

        $grandTotal = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->sum(fn($ci) => $ci->product->price * $ci->quantity);

        return response()->json([
            'success'    => true,
            'rowTotal'   => $rowTotal,
            'grandTotal' => $grandTotal,
            'cartCount'  => CartItem::where('user_id', auth()->id())->sum('quantity'),
        ]);
    }

    public function remove($id)
    {
        $item = CartItem::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $item->delete();

        $grandTotal = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->sum(fn($ci) => $ci->product->price * $ci->quantity);

        return response()->json([
            'success'    => true,
            'grandTotal' => $grandTotal,
            'cartCount'  => CartItem::where('user_id', auth()->id())->sum('quantity'),
        ]);
    }
}
