@extends('layouts.app')

@section('title', 'Home')

{{-- Page-specific CSS --}}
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
                <a href="{{ route('home', ['tab' => $key]) }}"
                   class="{{ $tab === $key ? 'active' : '' }}">
                   {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="wn-mosaic">
            @forelse ($products as $i => $product)
                <a href="{{ route('products.show', $product->id) }}" class="card item-{{ $i+1 }} lift reveal">
                    <img loading="lazy"
                         alt="{{ $product->name }}"
                         src="{{ $product->img_main ? asset('storage/' . $product->img_main) : 'https://via.placeholder.com/400x500?text=No+Image' }}">
                </a>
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
                <a href="{{ route('products.show', $product->id) }}" class="ph lift reveal">
                    <img loading="lazy"
                         alt="{{ $product->name }}"
                         src="{{ $product->img_main ? asset('storage/' . $product->img_main) : 'https://via.placeholder.com/400x500?text=No+Image' }}">
                </a>
            @empty
                <p>No products to explore right now.</p>
            @endforelse
        </div>
    </div>
</section>


 

@endsection

{{-- Page-specific JS --}}
@push('scripts')
    <script src="{{ asset('assets/js/home.js') }}"></script>
@endpush
