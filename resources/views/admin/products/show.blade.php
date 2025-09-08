@extends('layouts.app')

@section('title', 'Guley Threads — Product View')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/viewpage.css') }}">
@endpush

@section('hero')
    <div class="wrap">
        <h2 class="hx reveal">PRODUCT <span class="light">VIEW</span></h2>
        <div class="subline sub reveal">
            {{ $product->category ?? '—' }}
            @if (!empty($product->embroidery_type))
                · {{ $product->embroidery_type }}
            @endif
            @if (!empty($product->collection))
                · {{ $product->collection }}
            @endif
        </div>
        <div class="divider reveal" style="transition-delay:.12s"></div>
    </div>
@endsection

@section('content')
    <section class="product-wrap">
        <div class="container pad-inline">
            <div class="panel reveal stagger" data-stagger>

                {{-- LEFT: Gallery --}}
                <div>
                    @php
                        $main = $product->img_main
                            ? asset('storage/' . $product->img_main)
                            : 'https://picsum.photos/1000/1250?random=10';
                        $gallery = is_array($product->img_gallery) ? $product->img_gallery : [];
                    @endphp

                    <div class="main-img lift" id="mainImg" style="background-image:url('{{ $main }}');"
                        role="img" aria-label="Product image"></div>

                    <div class="thumbs">
                        <button class="thumb lift" type="button" aria-label="View main" aria-current="true"
                            style="background-image:url('{{ $main }}')" data-src="{{ $main }}"></button>

                        @foreach ($gallery as $idx => $path)
                            @php $src = asset('storage/'.$path); @endphp
                            <button class="thumb lift" type="button" aria-label="View variant {{ $idx + 1 }}"
                                style="background-image:url('{{ $src }}')" data-src="{{ $src }}"></button>
                        @endforeach
                    </div>
                </div>

                {{-- RIGHT: Purchase box --}}
                <div class="pbox">
                    <h3 class="reveal">{{ $product->name }}</h3>

                    <div class="line reveal">
                        <span>{{ $product->display_line ?? '' }}</span>
                        <span class="price">PKR {{ number_format((int) $product->price) }}</span>
                    </div>

                    <div class="line reveal" style="margin-top:-2px;">
                        <span>
                            @if ($product->pieces)
                                {{ $product->pieces }} Piece
                            @endif
                            @if ($product->material)
                                · {{ $product->material }}
                            @endif
                        </span>
                        <span>
                            @if ($product->stock > 0)
                                <span style="color:#16a34a;">In stock</span>
                            @else
                                <span style="color:#ef4444;">Out of stock</span>
                            @endif
                        </span>
                    </div>

                    {{-- ✅ Options: size + qty (only users, not admins) --}}
                    @auth
                        @if (auth()->user()->role !== 'admin')
                            <div class="opt-row reveal">
                                @php $sizes = is_array($product->sizes) ? $product->sizes : []; @endphp
                                <select id="size" aria-label="Select size" {{ empty($sizes) ? 'disabled' : '' }}>
                                    <option value="">SIZE</option>
                                    @foreach ($sizes as $s)
                                        <option value="{{ $s }}">{{ $s }}</option>
                                    @endforeach
                                </select>

                                <div class="qty-stepper" role="group" aria-label="Quantity">
                                    <button type="button" class="qty-dec" aria-label="Decrease quantity">−</button>
                                    <input id="qty" class="qty-input" type="number" inputmode="numeric" value="1"
                                        min="1" max="99" aria-live="polite" aria-label="Quantity">
                                    <button type="button" class="qty-inc" aria-label="Increase quantity">+</button>
                                </div>
                            </div>
                        @endif
                    @endauth

                    {{-- ✅ Add to Cart --}}
                    @auth
                        @if (auth()->user()->role !== 'admin')
                            @php
                                $inCart = auth()->user()->cartItems()->where('product_id', $product->id)->exists();
                            @endphp

                            @if ($inCart)
                                <button class="btn cart lift reveal added" disabled>
                                    ✓ Added to Cart
                                </button>
                            @else
                                <button class="btn cart lift reveal add-to-cart" data-url="{{ route('cart.add') }}"
                                    data-id="{{ $product->id }}">
                                    Add To Cart
                                </button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('auth', ['show' => 'login']) }}" class="btn cart lift reveal">
                            Sign in to Add to Cart
                        </a>
                    @endauth

                    {{-- ✅ Wishlist --}}
                    @auth
                        @if (auth()->user()->role !== 'admin')
                            @php
                                $isWished = auth()->user()->wishlistProducts->contains($product->id);
                            @endphp

                            <button class="btn wish lift reveal wishlist-toggle {{ $isWished ? 'on' : 'off' }}"
                                data-url="{{ route('wishlist.toggle', $product) }}">
                                {{ $isWished ? '♥ In Wishlist' : '♡ Add To Wishlist' }}
                            </button>
                        @endif
                    @else
                        <a href="{{ route('auth', ['show' => 'login']) }}" class="btn wish lift reveal">
                            Sign in to Wishlist
                        </a>
                    @endauth

                    {{-- Details --}}
                    <div class="details reveal">
                        <h4>DETAILS</h4>
                        <div class="hr"></div>
                        <div class="spec">
                            @if ($product->top_fabric)
                                <p><b>Top Fabric:</b> {{ $product->top_fabric }}</p>
                            @endif
                            @if ($product->bottom_fabric)
                                <p><b>Bottom Fabric:</b> {{ $product->bottom_fabric }}</p>
                            @endif
                            @if ($product->material)
                                <p><b>Material:</b> {{ $product->material }}</p>
                            @endif
                            @if ($product->embroidery_type)
                                <p><b>Embroidery:</b> {{ $product->embroidery_type }}</p>
                            @endif
                            @if ($product->colors && is_array($product->colors))
                                <p><b>Colors:</b> {{ implode(', ', $product->colors) }}</p>
                            @endif
                        </div>

                        @if ($product->description)
                            <div style="margin-top:12px;">
                                <p>{{ $product->description }}</p>
                            </div>
                        @endif

                        @if ($product->care)
                            <div style="margin-top:12px;">
                                <h4>CARE</h4>
                                <div class="hr"></div>
                                <p>{{ $product->care }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/viewpage.js') }}"></script>

    {{-- Gallery thumbs --}}
    <script>
        (function() {
            const main = document.getElementById('mainImg');
            const thumbs = document.querySelectorAll('.thumbs .thumb');
            if (main && thumbs.length) {
                thumbs.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const src = this.dataset.src;
                        if (!src) return;
                        main.style.backgroundImage = `url('${src}')`;
                        thumbs.forEach(b => b.removeAttribute('aria-current'));
                        this.setAttribute('aria-current', 'true');
                    }, {capture: true});
                });
            }
        })();
    </script>

    {{-- Page-specific JS (qty + wishlist + cart) --}}
    <script>
        (function() {
            const CSRF = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // ===== Quantity Stepper =====
            const qtyInput = document.getElementById('qty');
            const incBtn = document.querySelector('.qty-inc');
            const decBtn = document.querySelector('.qty-dec');

            function clampQty(n) {
                n = parseInt(n, 10);
                if (isNaN(n)) n = 1;
                if (n < 1) n = 1;
                if (n > 99) n = 99;
                return n;
            }

            if (qtyInput && incBtn && decBtn && !qtyInput.dataset.bound) {
                qtyInput.dataset.bound = '1';
                incBtn.addEventListener('click', e => {
                    e.preventDefault();
                    qtyInput.value = clampQty((parseInt(qtyInput.value, 10) || 1) + 1);
                }, {capture: true});
                decBtn.addEventListener('click', e => {
                    e.preventDefault();
                    qtyInput.value = clampQty((parseInt(qtyInput.value, 10) || 1) - 1);
                }, {capture: true});
                qtyInput.addEventListener('input', () => {
                    qtyInput.value = clampQty(qtyInput.value);
                });
            }

            // ===== Wishlist =====
            const setWishBtnState = (btn, on) => {
                btn.classList.toggle('on', on);
                btn.classList.toggle('off', !on);
                btn.textContent = on ? '♥ In Wishlist' : '♡ Add To Wishlist';
            };
            const setWishCount = (n) => {
                const el = document.getElementById('wishlistCount');
                if (el && typeof n === 'number') el.textContent = n;
            };

            document.addEventListener('click', async (e) => {
                const btn = e.target.closest('.wishlist-toggle');
                if (!btn) return;

                e.preventDefault();
                const url = btn.dataset.url;
                const wasOn = btn.classList.contains('on');

                btn.disabled = true;
                setWishBtnState(btn, !wasOn);

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (!res.ok || !data.ok) throw new Error();
                    setWishBtnState(btn, data.state === 'added');
                    setWishCount(data.count);
                } catch (err) {
                    setWishBtnState(btn, wasOn);
                    alert('Could not update wishlist. Please try again.');
                } finally {
                    btn.disabled = false;
                }
            });

            // ===== Add to Cart =====
            document.addEventListener('click', async (e) => {
                const btn = e.target.closest('.add-to-cart');
                if (!btn) return;

                e.preventDefault();
                const url = btn.dataset.url;
                const productId = btn.dataset.id;
                const qtyEl = document.getElementById('qty');
                const sizeEl = document.getElementById('size');
                const qty = clampQty(qtyEl ? qtyEl.value : 1);
                const size = sizeEl ? (sizeEl.value || '').trim() : '';

                if (sizeEl && sizeEl.options.length > 1 && !size) {
                    alert('Please select a size.');
                    return;
                }

                btn.disabled = true;
                const orig = btn.textContent;
                btn.textContent = 'Adding...';

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ product_id: productId, qty: qty, size: size || null })
                    });

                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.success) throw new Error(data.message || 'Request failed');

                    const cartEl = document.getElementById('cartCount');
                    if (cartEl && typeof data.count === 'number') cartEl.textContent = data.count;

                    btn.textContent = '✓ Added';
                    btn.classList.add('added');
                    btn.disabled = true;
                } catch (err) {
                    alert('Could not add to cart. Try again.');
                    btn.textContent = orig;
                    btn.disabled = false;
                }
            });
        })();
    </script>
@endpush
