@extends('layouts.app')

@section('title', 'Order Details (Admin)')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/admin-order.css') }}">

<div class="order-details">
    <h1>Order #{{ $order->id }}</h1>

    <p><strong>Customer:</strong> {{ $order->user->name ?? 'Guest' }}</p>
    <p><strong>Phone:</strong> {{ $order->phone }}</p>
    <p><strong>Address:</strong> {{ $order->address }}</p>
   <p><strong>Status:</strong></p>
<form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')
    <select name="status" onchange="this.form.submit()">
        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
</form>


    <h3>Items</h3>
    <table class="orders-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->size ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>PKR {{ number_format($item->price) }}</td>
                    <td>PKR {{ number_format($item->price * $item->quantity) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="order-summary">
        <p><strong>Subtotal:</strong> PKR {{ number_format($order->subtotal) }}</p>
        <p><strong>Shipping:</strong> PKR {{ number_format($order->shipping) }}</p>
        <p><strong>Total:</strong> PKR {{ number_format($order->total) }}</p>
    </div>
</div>
@endsection
<style>
    /* ====== Layout ====== */
body {
    background: #f5f7fa;
    font-family: "Inter", "Segoe UI", sans-serif;
    color: #374151;
    margin: 0;
    padding: 0;
}

.order-details {
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}

/* ====== Headings ====== */
.order-details h1 {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 15px;
    color: #1f2937;
}

.order-details h3 {
    margin-top: 30px;
    font-size: 20px;
    font-weight: 600;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 8px;
    color: #111827;
}

/* ====== Info Section ====== */
.order-details p {
    margin: 6px 0;
    font-size: 15px;
}
.order-details strong {
    color: #111827;
}

/* ====== Status Badge ====== */
.badge {
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    text-transform: capitalize;
}
.badge.pending { background: #fef3c7; color: #92400e; }
.badge.completed { background: #dcfce7; color: #166534; }
.badge.cancelled { background: #fee2e2; color: #991b1b; }

/* ====== Table ====== */
.orders-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 15px;
}
.orders-table th {
    background: #f9fafb;
    padding: 14px 12px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
}
.orders-table td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
}
.orders-table tbody tr:hover {
    background: #f3f4f6;
}

/* ====== Order Summary ====== */
.order-summary {
    margin-top: 25px;
    padding: 20px;
    background: #f9fafb;
    border-radius: 12px;
    font-size: 16px;
}
.order-summary p {
    display: flex;
    justify-content: space-between;
    margin: 8px 0;
}
.order-summary strong {
    color: #111827;
}

</style>