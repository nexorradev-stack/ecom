@extends('layouts.app')

@section('title', 'Checkout')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
@endpush

@section('content')
<section class="checkout-wrapper">
    
    {{-- Billing & Shipping Form --}}
    <div class="form-box reveal">
        <h1>Billing & Shipping</h1>
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Shipping Address</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn-dark">Place Order</button>
        </form>
    </div>

    {{-- Order Summary --}}
    <div class="summary-box reveal">
        <h2>Order Summary</h2>
        @foreach($cartItems as $item)
            <div class="summary-item">
                <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                <span>PKR {{ number_format($item->product->price * $item->quantity) }}</span>
            </div>
        @endforeach

        <div class="summary-item total">
            <span>Total</span>
            <span>PKR {{ number_format($total) }}</span>
        </div>
    </div>
</section>
@endsection
