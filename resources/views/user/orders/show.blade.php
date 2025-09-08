@extends('layouts.app')

@section('title', 'Order #'.$order->id)

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/order.css') }}">

<div class="order-container">
    <div class="order-header">
        <h1>Order #{{ $order->id }}</h1>
        <p>Placed on {{ $order->created_at->format('d M, Y') }}</p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="order-grid">
        {{-- Order Summary --}}
        <div class="order-summary">
            <h2>Order Summary</h2>
            <ul>
                @foreach($order->items as $item)
                    <li class="order-item">
                        <div>
                            <p class="product-name">
                                {{ $item->product->name }} 
                                <span class="qty">x{{ $item->quantity }}</span>
                            </p>
                            @if($item->size)
                                <p class="product-size">Size: {{ $item->size }}</p>
                            @endif
                        </div>
                        <span class="price">PKR {{ number_format($item->price * $item->quantity) }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="totals">
                <p><span>Subtotal</span><span>PKR {{ number_format($order->subtotal) }}</span></p>
                <p><span>Shipping</span><span>PKR {{ number_format($order->shipping) }}</span></p>
                <p class="total"><span>Total</span><span>PKR {{ number_format($order->total) }}</span></p>
            </div>
        </div>

        {{-- Shipping Details --}}
        <div class="shipping-details">
            <h2>Shipping Details</h2>
            <p><strong>Name:</strong> {{ $order->name }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
            <p class="status">
                <strong>Status:</strong> 
                <span class="badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </p>
        </div>
    </div>
</div>
@endsection
