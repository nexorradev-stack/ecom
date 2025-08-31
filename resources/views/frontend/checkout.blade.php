@extends('layouts.app')

@section('title', 'Checkout')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
@endpush
@section('content')
    <div class="container py-8">
        <h2 class="text-2xl font-bold mb-6">Checkout</h2>

        <div class="grid md:grid-cols-2 gap-8">
            {{-- Left: Form --}}
            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                        class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                        class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium">Address</label>
                    <textarea name="address" rows="3" required class="w-full border rounded p-2">{{ old('address') }}</textarea>
                </div>
                <button type="submit" class="w-full bg-black text-white py-2 rounded hover:bg-gray-800">
                    Place Order
                </button>
            </form>

            {{-- Right: Cart Summary --}}
            <div class="bg-gray-50 p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-4">Your Order</h3>
                <ul class="space-y-2 mb-4">
                    @foreach ($cartItems as $item)
                        <li class="flex justify-between border-b pb-2">
                            <div>
                                <p>{{ $item->product->name }} (x{{ $item->quantity }})</p>
                                @if ($item->size)
                                    <p class="text-sm text-gray-500">Size: {{ $item->size }}</p>
                                @endif
                            </div>
                            <span>PKR {{ number_format($item->product->price * $item->quantity) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>PKR {{ number_format($subtotal) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Shipping</span>
                    <span>PKR {{ number_format($shipping) }}</span>
                </div>
                <div class="flex justify-between font-bold text-lg mt-2">
                    <span>Total</span>
                    <span>PKR {{ number_format($total) }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
 
