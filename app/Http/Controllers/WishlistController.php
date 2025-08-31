<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()
            ->wishlistProducts()
            ->latest('wishlists.created_at')
            ->paginate(12);

        return view('frontend.wishlist.index', compact('items'));
    }

    public function store(Request $request, Product $product)
    {
        $request->user()->wishlistProducts()->syncWithoutDetaching([$product->id]);
        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'added' => true]);
        }
        return back()->with('success', 'Added to wishlist.');
    }

    public function destroy(Request $request, Product $product)
    {
        $request->user()->wishlistProducts()->detach($product->id);
        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'removed' => true]);
        }
        return back()->with('success', 'Removed from wishlist.');
    }

   // app/Http/Controllers/WishlistController.php
public function toggle(Product $product)
{
    $user = auth()->user();

    if ($user->wishlistProducts()->where('product_id', $product->id)->exists()) {
        $user->wishlistProducts()->detach($product->id);
        $state = 'removed';
    } else {
        $user->wishlistProducts()->syncWithoutDetaching([$product->id]);
        $state = 'added';
    }

    return response()->json([
        'ok'    => true,
        'state' => $state, // <-- match what JS expects
        'count' => $user->wishlistProducts()->count()
    ]);
}




    public function count(Request $request)
    {
        $count = Wishlist::where('user_id', $request->user()->id)->count();
        return response()->json(['count' => $count]);
    }
}
