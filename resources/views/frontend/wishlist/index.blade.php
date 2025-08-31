@extends('layouts.app')

@section('title', 'My Wishlist')

@push('head')
 <link rel="stylesheet" href="{{ asset('assets/css/addproduct.css')}}">
  <style>
    .wl-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
      gap:16px;
    }
    .wl-card{
      display:flex;flex-direction:column;gap:10px;
      background:#fff;border-radius:14px;padding:12px;
      box-shadow:0 8px 20px rgba(0,0,0,.06);
      transition:transform .18s ease, box-shadow .18s ease;
    }
    .wl-card:hover{ transform:translateY(-3px); box-shadow:0 12px 28px rgba(0,0,0,.12); }
    .wl-img{
      width:100%;height:230px;border-radius:10px;object-fit:cover;background:#f5f5f7;
    }
    .wl-title{ font-weight:700; line-height:1.35; }
    .wl-sub{ color:#6b7280; font-size:.92rem; display:flex; gap:8px; align-items:center; }
    .wl-price{ font-weight:700; }
    .wl-actions{ display:flex; gap:8px; margin-top:auto; }
    .btn-outline{
      background:transparent;border:1px solid #e5e7eb;color:#111827;
    }
    .badge-in{ color:#16a34a; background:#ecfdf5; padding:2px 8px; border-radius:999px; font-size:.78rem; font-weight:600; }
    .badge-out{ color:#b91c1c; background:#fef2f2; padding:2px 8px; border-radius:999px; font-size:.78rem; font-weight:600; }
    .wl-empty{
      display:flex;align-items:center;justify-content:center;flex-direction:column;
      gap:10px;background:#fff;border-radius:14px;padding:40px;border:1px dashed #e5e7eb;
    }
    .fade-out{ opacity:0; transform:scale(.98); transition:all .18s ease; }
  </style>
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
        @foreach($items as $p)
          <div class="wl-card lift" id="wl-{{ $p->id }}">
            <a href="{{ route('products.show', $p) }}" aria-label="Open {{ $p->name }}">
              @if($p->img_main)
                <img src="{{ asset('storage/'.$p->img_main) }}" alt="{{ $p->name }}" class="wl-img">
              @else
                <div class="wl-img" style="display:flex;align-items:center;justify-content:center;color:#9ca3af;">No image</div>
              @endif
            </a>

            <div class="wl-title">
              <a href="{{ route('products.show', $p) }}" style="text-decoration:none;color:inherit;">
                {{ $p->name }}
              </a>
            </div>

            <div class="wl-sub">
              @if($p->collection)<span>{{ $p->collection }}</span>@endif
              @if($p->category)<span>· {{ $p->category }}</span>@endif
            </div>

            <div class="wl-sub" style="justify-content:space-between;">
              <div class="wl-price">PKR {{ number_format((int)$p->price) }}</div>
              @if(($p->stock ?? 0) > 0)
                <span class="badge-in">In stock</span>
              @else
                <span class="badge-out">Out of stock</span>
              @endif
            </div>

            <div class="wl-actions">
              {{-- Add to cart stub (wire later) --}}
              <a href="#" class="btn cart" 
                 @if(($p->stock ?? 0) <= 0) aria-disabled="true" style="pointer-events:none;opacity:.6;" @endif>
                 Add to Cart
              </a>

              {{-- Remove (works without JS) --}}
              <form action="{{ route('wishlist.destroy', $p) }}" method="POST" class="wl-remove-form" data-id="{{ $p->id }}">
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
        <div style="font-weight:800;font-size:1.25rem;">Your wishlist is empty</div>
        <div style="color:#6b7280;">Browse products and tap “Add to Wishlist” to save them here.</div>
        <div style="display:flex;gap:8px; margin-top:6px;">
          <a href="{{ route('collection') }}" class="btn">Explore Products</a>
      
        </div>
      </div>
    @endif
  </div>
</section>
@endsection

@push('scripts')
<script>
  // Optional AJAX remove for a slick feel (fallback form still works without JS)
  document.addEventListener('DOMContentLoaded', () => {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.querySelectorAll('.wl-remove-form').forEach(form => {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const cardId = form.getAttribute('data-id');
        const card = document.getElementById('wl-' + cardId);
        const action = form.getAttribute('action');

        // graceful UI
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

          // remove card
          if (card) card.addEventListener('transitionend', () => card.remove(), { once:true });

          // update header counter if present
          const countEl = document.getElementById('wishlistCount');
          if (countEl) {
            const current = parseInt(countEl.textContent || '0', 10);
            countEl.textContent = Math.max(0, current - 1);
          }

          // if grid becomes empty, reload to show empty state
          setTimeout(() => {
            const any = document.querySelectorAll('.wl-card').length;
            if (!any) window.location.reload();
          }, 220);

        } catch (err) {
          // revert UI on error
          if (card) card.classList.remove('fade-out');
          alert('Could not remove item. Please try again.');
        }
      });
    });
  });
</script>
@endpush
