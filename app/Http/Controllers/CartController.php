<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('user.cart.cart', compact('cartItems'));
    }

    public function add(Request $request)
{
    // Accept both "quantity" and "qty"
    $quantity = (int) ($request->input('quantity', $request->input('qty', 1)));

    $request->validate([
        'product_id' => ['required', 'exists:products,id'],
        'size'       => ['nullable', 'string', 'max:50'],
    ]);

    if ($quantity < 1 || $quantity > 99) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid quantity',
        ], 422);
    }

    $userId = auth()->id(); // make sure routes are inside auth middleware

    // Find existing line item for same product + (nullable) size
    $cartItemQuery = CartItem::where('user_id', $userId)
        ->where('product_id', $request->product_id)
        ->when(
            filled($request->size),
            fn($q) => $q->where('size', $request->size),
            fn($q) => $q->whereNull('size') // null-safe branch
        );

    $cartItem = $cartItemQuery->first();

    if ($cartItem) {
        $cartItem->quantity = min(99, $cartItem->quantity + $quantity);
        $cartItem->save();
    } else {
        CartItem::create([
            'user_id'    => $userId,
            'product_id' => (int) $request->product_id,
            'quantity'   => $quantity,
            'size'       => $request->size ?: null,
        ]);
    }

    // Recalculate totals for UI
    $cartCount = CartItem::where('user_id', $userId)->sum('quantity');

    return response()->json([
        'success'    => true,
        'message'    => 'Product added to cart',
        'cartCount'  => $cartCount,   // ✅ name matches your JS (window.updateCartCount)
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
