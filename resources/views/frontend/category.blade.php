@extends('layouts.app')

@section('title', ucfirst($slug))

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/category.css') }}">
@endpush

@section('content')
<section class="section">
  <div class="wrap">
    <h2 class="heading">{{ strtoupper($slug) }} COLLECTION</h2>

    <div class="product-grid">
      @forelse ($products as $product)
        <a href="{{ route('products.show', $product->id) }}" class="card">
          <img
            loading="lazy"
            src="{{ $product->img_main ? asset('storage/'.$product->img_main) : asset('assets/img/placeholder.png') }}"
            alt="{{ $product->name }}"
          >

          <h3>{{ $product->name }}</h3>

          <div class="meta">
            <span class="price">PKR {{ number_format($product->price ?? 0) }}</span>
            @if (!empty($product->compare_price))
              <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
            @endif
          </div>

          @php $p = $product->pieces ?? null; @endphp
          @if(!is_null($p))
            <div class="meta pieces">
              {{ is_numeric($p) ? ($p . ' pcs') : $p }}
            </div>
          @endif
        </a>
      @empty
        <p>No products found in this category.</p>
      @endforelse
    </div>
  </div>
</section>
@endsection
