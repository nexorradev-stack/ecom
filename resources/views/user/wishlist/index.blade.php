@extends('layouts.app')

@section('title', 'My Wishlist')

@push('head')
  <link rel="stylesheet" href="{{ asset('assets/css/wishlist.css') }}">
@endpush

@section('hero')
  <div class="container wrap">
    <h2>MY WISHLIST</h2>
    <p>SAVE · COMPARE · BUY LATER</p>
  </div>
@endsection

@section('content')
<section class="page">
  <div class="container pad-inline">
    @include('layouts.alerts')

    @if($items->count() > 0)
      <div class="wl-grid">
        @foreach($items as $p) {{-- $p is a Product --}}
          <div class="card wl-card lift" id="wl-{{ $p->id }}">
            <a href="{{ route('products.show', $p->id) }}" aria-label="Open {{ $p->name }}">
              @if($p->img_main)
                <img loading="lazy" src="{{ asset('storage/'.$p->img_main) }}" alt="{{ $p->name }}">
              @else
                <img loading="lazy" src="{{ asset('assets/img/placeholder.png') }}" alt="No image">
              @endif
            </a>

            <h3>
              <a href="{{ route('products.show', $p->id) }}" style="text-decoration:none;color:inherit;">
                {{ $p->name }}
              </a>
            </h3>

            <div class="meta subline">
              @if($p->collection)<span>{{ $p->collection }}</span>@endif
              @if($p->category)<span>· {{ $p->category }}</span>@endif
            </div>

            <div class="meta price-row">
              <span class="price">PKR {{ number_format((int)($p->price ?? 0)) }}</span>
              @if(!empty($p->compare_price))
                <span class="compare">PKR {{ number_format($p->compare_price) }}</span>
              @endif

              @if(($p->stock ?? 0) > 0)
                <span class="badge-in">In stock</span>
              @else
                <span class="badge-out">Out of stock</span>
              @endif
            </div>

            <div class="wl-actions">
              @php
                $requiresSize = is_array($p->sizes ?? null) && count($p->sizes) > 0;
                $inStock = ($p->stock ?? 0) > 0;
              @endphp

              @if($requiresSize)
                {{-- Force user to pick a size on product page --}}
                <a href="{{ route('products.show', $p->id) }}" class="btn">Select Size</a>
              @else
                <button type="button"
                        class="btn add-to-cart"
                        data-action="add-to-cart"
                        data-product="{{ $p->id }}"
                        data-qty="1"
                        data-size=""
                        {{ $inStock ? '' : 'disabled' }}>
                  Add to Cart
                </button>
              @endif

              <form action="{{ route('wishlist.destroy', $p->id) }}"
                    method="POST"
                    class="wl-remove-form"
                    data-id="{{ $p->id }}">
                @csrf @method('DELETE')
                <button class="btn btn-outline" type="submit">Remove</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <div style="margin-top:16px;">
        {{ $items->links() }}
      </div>
    @else
      <div class="wl-empty">
        <div class="wl-empty-title">Your wishlist is empty</div>
        <div class="wl-empty-sub">Browse products and tap “Add to Wishlist” to save them here.</div>
        <div class="wl-empty-actions">
          <a href="{{ route('collection') }}" class="btn">Explore Products</a>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

  // Remove from wishlist (AJAX)
  document.querySelectorAll('.wl-remove-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const cardId = form.getAttribute('data-id');
      const card = document.getElementById('wl-' + cardId);
      const action = form.getAttribute('action');

      if (card) card.classList.add('fade-out');

      try {
        const res = await fetch(action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: new URLSearchParams(new FormData(form))
        });

        if (!res.ok) throw new Error();

        // remove the card after animation
        if (card) card.addEventListener('transitionend', () => card.remove(), { once:true });

        // decrement wishlist badge
        const countEl = document.getElementById('wishlistCount');
        if (countEl) {
          const current = parseInt(countEl.textContent || '0', 10);
          countEl.textContent = Math.max(0, current - 1);
        }

        // if empty, reload to show empty state
        setTimeout(() => {
          const any = document.querySelectorAll('.wl-card').length;
          if (!any) window.location.reload();
        }, 220);

      } catch (err) {
        if (card) card.classList.remove('fade-out');
        alert('Could not remove item. Please try again.');
      }
    });
  });

  // Add to Cart (works here without extra JS files)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-action="add-to-cart"], .add-to-cart');
    if (!btn) return;

    const csrf = token;
    const productId = btn.dataset.product;
    const qty  = parseInt(btn.dataset.qty || '1', 10);
    const size = btn.dataset.size || '';

    if (!productId) return;

    btn.disabled = true;
    const original = btn.textContent;
    btn.textContent = 'Adding...';

    try {
      const res = await fetch("{{ route('cart.add') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        },
        credentials: 'same-origin',
        body: JSON.stringify({ product_id: productId, quantity: qty, size: size || null })
      });

      if (res.status === 401) { window.location.href = "{{ route('login') }}"; return; }
      const data = await res.json().catch(() => ({}));

      if (res.ok && data?.success) {
        // topbar badge
        if (window.updateCartCount) window.updateCartCount(data.cartCount ?? 0);
        const cartEl = document.getElementById('cartCount');
        if (cartEl && typeof data.cartCount === 'number') cartEl.textContent = String(data.cartCount);

        btn.textContent = '✓ Added';
      } else {
        btn.textContent = original;
        btn.disabled = false;
        alert(data?.message || 'Could not add to cart');
      }
    } catch (err) {
      btn.textContent = original;
      btn.disabled = false;
      alert('Could not add to cart. Try again.');
    }
  });
})();
</script>
@endpush
