@extends('layouts.app')

@section('title', 'Collection')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/collection.css') }}">
@endpush

@section('hero')
    <div class="wrap">
        <h2 class="hx reveal"><span class="b">THE</span> BRAND</h2>
        <p class="sub reveal">“FROM NEEDLE TO NEED—MADE FOR YOU.”</p>
    </div>
@endsection

@section('content')
<!-- collection -->
<section class="collection">
    <div class="container pad-inline">
        <div class="col-head">
            <div>
                <h3 class="col-title">From Our Collection</h3>
                <p class="col-sub">
                    Timeless hand embroidery meets modern design in every thoughtfully crafted piece of our collection.
                </p>
            </div>

            <!-- Season filters -->
            <div class="filters">
                <a href="{{ route('collection', ['season' => 'winter']) }}"
                   class="pill {{ request('season') === 'winter' ? 'active' : '' }}">Winter</a>
                <a href="{{ route('collection', ['season' => 'spring']) }}"
                   class="pill {{ request('season') === 'spring' ? 'active' : '' }}">Spring</a>
                <a href="{{ route('collection', ['season' => 'summer']) }}"
                   class="pill {{ request('season') === 'summer' ? 'active' : '' }}">Summer</a>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="product-grid grid-prod">
            @forelse($products as $product)
                <a href="{{ route('products.show', $product->id) }}" class="card prod-card">
                    <div class="prod-img lift reveal" aria-hidden="true">
                        <img loading="lazy"
                             alt="{{ $product->name }}"
                             src="{{ $product->img_main ? asset('storage/' . $product->img_main) : 'https://via.placeholder.com/400x500?text=No+Image' }}">
                    </div>

                    <h3 class="name">{{ $product->name }}</h3>

                    <div class="meta">
                        <span class="price">PKR {{ number_format($product->price) }}</span>
                        @if(!empty($product->compare_price))
                            <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
                        @endif
                    </div>

                    <div class="sub">
                        @php $p = $product->pieces ?? null; @endphp
                        {{ is_numeric($p) ? ($p . ' pcs') : ($p ?? '') }}
                    </div>
                </a>
            @empty
                <p>No products found in this season.</p>
            @endforelse
        </div>

        <!-- Load More Button -->
        @if($products->hasMorePages())
            <div class="more-btn-wrap">
                <a href="{{ $products->nextPageUrl() }}" class="more-btn lift">Show Me More</a>
            </div>
        @endif
    </div>
</section>

<!-- more to explore -->
<section class="more">
    <div class="container pad-inline">
        <h2>MORE TO EXPLORE</h2>
        <div class="more-grid">
            @foreach($explore as $item)
                <a href="{{ route('products.show', $item->id) }}" class="ph lift reveal" aria-hidden="true">
                    <img loading="lazy"
                         alt="{{ $item->name }}"
                         src="{{ $item->img_main ? asset('storage/' . $item->img_main) : 'https://via.placeholder.com/400x500?text=No+Image' }}">
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/collection.js') }}"></script>
@endpush
