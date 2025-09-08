@extends('layouts.app')

@section('title', 'Home')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
@endpush

@section('hero')
    @include('layouts.hero')
@endsection

@section('content')

    <!-- WHAT'S NEW -->
    <section class="section">
        <div class="wrap">
            <nav class="wn-tabs">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('home', ['tab' => $key]) }}" class="{{ $tab === $key ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="wn-mosaic">
                @forelse ($products as $i => $product)
                    @if ($tab === 'coming')
                        {{-- Coming Soon (not clickable) --}}
                        <div class="card item-{{ $i + 1 }} reveal disabled-card">
                            <div class="coming-badge">COMING SOON</div>

                            <img loading="lazy"
                                 alt="{{ $product->name }}"
                                 src="{{ $product->img_main ? asset('storage/' . $product->img_main) : asset('assets/img/placeholder.png') }}">

                            <h3>{{ $product->name }}</h3>

                            <div class="meta">
                                <span class="price">PKR {{ number_format($product->price ?? 0) }}</span>
                                @if(!empty($product->compare_price))
                                    <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
                                @endif
                            </div>

                            <div class="meta pieces">
                                {{ ($product->pieces ?? '2') }} pcs
                            </div>
                        </div>
                    @else
                        {{-- Normal Product (clickable) --}}
                        <a href="{{ route('products.show', $product->id) }}" class="card item-{{ $i + 1 }} reveal">
                            <img loading="lazy"
                                 alt="{{ $product->name }}"
                                 src="{{ $product->img_main ? asset('storage/' . $product->img_main) : asset('assets/img/placeholder.png') }}">

                            <h3>{{ $product->name }}</h3>

                            <div class="meta">
                                <span class="price">PKR {{ number_format($product->price ?? 0) }}</span>
                                @if(!empty($product->compare_price))
                                    <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
                                @endif
                            </div>

                            <div class="meta pieces">
                                {{ ($product->pieces ?? '2') }} pcs
                            </div>
                        </a>
                    @endif
                @empty
                    <p>No products available in this section.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- MORE TO EXPLORE -->
    <section class="more">
        <div class="wrap">
            <h2>MORE TO EXPLORE</h2>
            <div class="more-grid">
                @forelse ($explore as $product)
                    <a href="{{ route('products.show', $product->id) }}" class="card reveal">
                        <img loading="lazy"
                             alt="{{ $product->name }}"
                             src="{{ $product->img_main ? asset('storage/' . $product->img_main) : asset('assets/img/placeholder.png') }}">

                        <h3>{{ $product->name }}</h3>

                        <div class="meta">
                            <span class="price">PKR {{ number_format($product->price ?? 0) }}</span>
                            @if(!empty($product->compare_price))
                                <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
                            @endif
                        </div>

                        <div class="meta pieces">
                            {{ ($product->pieces ?? '2') }} pcs
                        </div>
                    </a>
                @empty
                    <p>No products to explore right now.</p>
                @endforelse
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/home.js') }}"></script>
@endpush
