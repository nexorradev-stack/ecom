@extends('layouts.app')

@section('title', 'My Cart — Guley Threads')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/cart.css') }}">
@endpush

@section('content')
<section class="cart-wrap">
  <div class="container pad-inline">

    @if ($cartItems->isEmpty())
      <div class="empty">
        <p>Your cart is empty.</p>
        <a href="{{ route('admin.products.index') }}" class="btn lift">Continue Shopping</a>
      </div>
    @else
      <div class="cart-table">
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Size</th>
              <th>Price</th>
              <th style="width:160px;">Quantity</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="cart-body">
            @php $grand = 0; @endphp
            @foreach ($cartItems as $item)
              @php
                $rowTotal = $item->product->price * $item->quantity;
                $grand += $rowTotal;
              @endphp
              <tr
                data-id="{{ $item->id }}"
                data-update-url="{{ route('cart.update', $item->id) }}"
                data-remove-url="{{ route('cart.remove', $item->id) }}"
              >
                <td class="prod">
                  <img src="{{ $item->product->img_main ? asset('storage/'.$item->product->img_main) : 'https://picsum.photos/80/100?random='.$item->id }}" alt="{{ $item->product->name }}">
                  <span>{{ $item->product->name }}</span>
                </td>
                <td class="size">{{ $item->size ?? 'N/A' }}</td>
                <td class="unit" data-unit="{{ $item->product->price }}">
                  PKR {{ number_format($item->product->price) }}
                </td>
                <td>
                  <div class="qty-wrap">
                    <button class="qty-btn dec" type="button" aria-label="decrease">-</button>
                    <input type="number" class="qty" value="{{ $item->quantity }}" min="1" max="99">
                    <button class="qty-btn inc" type="button" aria-label="increase">+</button>
                  </div>
                  <div class="muted">auto-saves</div>
                </td>
                <td class="row-total">PKR {{ number_format($rowTotal) }}</td>
                <td><button class="remove">×</button></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="cart-summary" id="summary">
        <div class="line total">
          <span>Total</span>
          <span id="grand-total">PKR {{ number_format($grand) }}</span>
        </div>
        <div class="checkout-actions" style="margin-top:15px;">
          <a href="{{ route('admin.products.index') }}" class="btn lift">← Continue Shopping</a>
          <a href="{{ route('checkout.index') }}" class="btn cart lift">Proceed to Checkout</a>
        </div>
      </div>
    @endif

  </div>
</section>
@endsection
 
 @push('scripts')
     <script>
(function() {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
  const bodyEl = document.getElementById('cart-body');
  const grandEl = document.getElementById('grand-total');

  const fmt = n => 'PKR ' + Number(n).toLocaleString();

  async function sendJSON(url, method, payload) {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf
      },
      body: payload ? JSON.stringify(payload) : null,
      credentials: 'same-origin'
    });

    // Handle common errors nicely
    if (res.status === 401) { window.location.href = "{{ route('login') }}"; return; }
    if (res.status === 419) { alert('Session expired. Please refresh and try again.'); return; }
    if (res.status === 404) { alert('Item not found.'); return; }

    if (res.status === 422) {
      const j = await res.json().catch(() => ({}));
      const msg = (j && j.message) || (j?.errors && Object.values(j.errors)[0][0]) || 'Invalid data.';
      alert(msg);
      return;
    }

    if (!res.ok) {
      const text = await res.text();
      console.error('Server error:', res.status, text);
      alert('Could not save quantity. Please try again.');
      return;
    }

    return res.json();
  }

  async function saveQty(row, qty) {
    const url = row.dataset.updateUrl;
    const data = await sendJSON(url, 'PUT', { quantity: qty });
    if (!data || !data.success) return false;

    row.querySelector('.row-total').textContent = fmt(data.rowTotal);
    if (grandEl) grandEl.textContent = fmt(data.grandTotal);

    if (window.updateCartCount) window.updateCartCount(data.cartCount ?? 0);
    return true;
  }

  // Debounce for typing into <input type="number">
  function debounce(fn, ms = 250) {
    let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), ms); };
  }

  const handleQtyInput = debounce(async (input) => {
    const row = input.closest('tr');
    const unit = Number(row.querySelector('.unit').dataset.unit);
    let qty = parseInt(input.value || 1, 10);
    if (isNaN(qty) || qty < 1) qty = 1;
    if (qty > 99) qty = 99;
    input.value = qty;

    // Optimistic UI
    row.querySelector('.row-total').textContent = fmt(unit * qty);
    const ok = await saveQty(row, qty);
    if (!ok) {
      // Soft fallback: do nothing; server has already alerted.
    }
  }, 250);

  bodyEl?.addEventListener('input', (e) => {
    const input = e.target.closest('.qty');
    if (!input) return;
    handleQtyInput(input);
  });

  bodyEl?.addEventListener('click', async (e) => {
    // +/- buttons
    const btn = e.target.closest('.qty-btn');
    if (btn) {
      const row = btn.closest('tr');
      const input = row.querySelector('.qty');
      let qty = parseInt(input.value || 1, 10);
      if (btn.classList.contains('inc')) qty = Math.min(99, qty + 1);
      if (btn.classList.contains('dec')) qty = Math.max(1, qty - 1);
      input.value = qty;

      const unit = Number(row.querySelector('.unit').dataset.unit);
      row.querySelector('.row-total').textContent = fmt(unit * qty);
      await saveQty(row, qty);
      return;
    }

    // Remove
    const remove = e.target.closest('.remove');
    if (remove) {
      const row = remove.closest('tr');
      const url = row.dataset.removeUrl;
      const data = await sendJSON(url, 'DELETE');
      if (!data || !data.success) return;
      row.remove();
      if (grandEl) grandEl.textContent = fmt(data.grandTotal);
      if (!document.querySelector('#cart-body tr')) {
        const section = document.querySelector('.cart-wrap .container');
        section.innerHTML = `
          <div class="empty">
            <p>Your cart is empty.</p>
            <a href="{{ route('admin.products.index') }}" class="btn lift">Continue Shopping</a>
          </div>`;
      }
      if (window.updateCartCount) window.updateCartCount(data.cartCount ?? 0);
    }
  });
})();
</script>

 @endpush
