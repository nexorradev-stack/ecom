@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/order.css') }}">

<div class="orders-container">
    <h1>My Orders</h1>

    @if($orders->isEmpty())
        <p class="empty">You have no orders yet.</p>
    @else
        <table class="orders-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d M, Y') }}</td>
                        <td>PKR {{ number_format($order->total) }}</td>
                        <td>
                            <span class="badge {{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn-view">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
<style>
    .orders-container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
    color: #333;
}

.orders-container h1 {
    font-size: 24px;
    margin-bottom: 20px;
}

.empty {
    background: #f9f9f9;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    text-align: center;
    color: #666;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.orders-table th,
.orders-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.orders-table th {
    background: #f5f5f5;
    font-weight: bold;
}

.orders-table tr:hover {
    background: #fafafa;
}

.btn-view {
    padding: 6px 12px;
    background: #111;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    border-radius: 4px;
    transition: background 0.3s;
}

.btn-view:hover {
    background: #444;
}

/* Status badges */
.badge {
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 13px;
    text-transform: capitalize;
}

.badge.pending {
    background: #fff4e5;
    color: #d97706;
    border: 1px solid #fbbf24;
}

.badge.completed {
    background: #e6f9ed;
    color: #1e7a33;
    border: 1px solid #34a853;
}

.badge.cancelled {
    background: #fdecea;
    color: #b91c1c;
    border: 1px solid #ef4444;
}

</style>