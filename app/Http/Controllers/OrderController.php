<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
     
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('frontend.orders.index', compact('orders'));
    }
 
    public function show(Order $order)
    {
        // Prevent users from seeing others' orders
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        return view('frontend.orders.show', compact('order'));
    }

    
    public function adminIndex()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

     
    public function adminShow(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

  public function adminUpdate(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,completed,cancelled',
    ]);

    $order->update([
        'status' => $request->status,
    ]);

    return redirect()->route('admin.orders.show', $order->id)
                     ->with('success', 'Order status updated successfully!');
}

public function adminDestroy(Order $order)
{
    try {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to delete order.');
    }
}

}
