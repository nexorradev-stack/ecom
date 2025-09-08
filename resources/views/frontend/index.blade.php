<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Home – Pixel Match</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
</head>
<body>

<!-- TOP BAR -->
<!-- TOP BAR -->
<div class="right">
  <a class="icon" href="#" aria-label="Facebook">
    <svg viewBox="0 0 24 24" fill="#ffffff"><path d="M13.5 22v-8h2.4l.6-3h-3V9.6c0-.9.3-1.6 1.7-1.6H17V5.2c-.3 0-1.2-.2-2.3-.2-2.7 0-4.2 1.6-4.2 4.2V11H8v3h2.5v8h3z"/></svg>
  </a>
  <a class="icon" href="#" aria-label="Instagram">
    <svg viewBox="0 0 24 24" fill="#ffffff"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5-5 0 0 1 5-5m5 5.5A5.5 5.5 0 1 1 6.5 13 5.5 5.5 0 0 1 12 7.5"/></svg>
  </a>
  <a class="icon" href="#" aria-label="Google Plus">
    <svg viewBox="0 0 24 24" fill="#ffffff"><path d="M10.5 10.2v2.4h3.9c-.2 1-.4 1.6-1.1 2.3-.7.7-1.9 1.5-3.8 1.5A5.5 5.5 0 1 1 10 4.5c1.6 0 2.7.6 3.6 1.4l1.6-1.6C14 2.8 12.4 2 10 2a8 8 0 1 0 0 16c2.4 0 4.2-.8 5.6-2.3 1.4-1.4 1.8-3.4 1.8-4.9 0-.5 0-.9-.1-1.2h-6.8Z"/><path d="M22 11h-2v-2h-2v2h-2v2h2v2h2v-2h2v-2z"/></svg>
  </a>
  <span class="sep">•</span>

  @auth
      <!-- If logged in, show dropdown -->
      <div class="dropdown" style="display:inline-block; position:relative;">
        <a href="#" class="dropdown-toggle" onclick="event.preventDefault(); this.nextElementSibling.classList.toggle('show');">
          {{ Auth::user()->name }}
          <svg style="width:12px; height:12px; margin-left:4px;" viewBox="0 0 24 24" fill="#ffffff"><path d="M7 10l5 5 5-5z"/></svg>
        </a>
        <ul class="dropdown-menu">
          <li><a href=" ">My Profile</a></li>
          <li><a href=" ">My Orders</a></li>
          <li><a href=" ">Change Password</a></li>
          <li>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit">Logout</button>
            </form>
          </li>
        </ul>
      </div>
  @else
      <!-- If not logged in, show login/register -->
      <a href="{{ route('auth', ['show' => 'login']) }}">Login</a>
      <span class="sep">|</span>
      <a href="{{ route('auth', ['show' => 'register']) }}">Register</a>
  @endauth
</div>

<!-- Small CSS for dropdown -->
<style>
  .dropdown-menu {
    display:none;
    position:absolute;
    right:0;
    background:#fff;
    color:#333;
    padding:8px 0;
    border-radius:6px;
    box-shadow:0 4px 6px rgba(0,0,0,0.1);
    min-width:180px;
    z-index:99;
  }
  .dropdown-menu li { list-style:none; }
  .dropdown-menu a, .dropdown-menu button {
    display:block;
    padding:8px 16px;
    text-decoration:none;
    color:#333;
    width:100%;
    text-align:left;
    background:none;
    border:none;
    cursor:pointer;
  }
  .dropdown-menu li:hover { background:#f5f5f5; }
  .dropdown-menu.show { display:block !important; }
</style>


<!-- Small CSS to toggle dropdown -->
<style>
  .dropdown-menu li:hover {
    background:#f5f5f5;
  }
  .dropdown-menu.show {
    display:block !important;
  }
</style>


<!-- LAVENDER STRIP -->
<div class="mid">
  <div class="container inner">
    <div class="logo"><div class="mark" aria-hidden="true"></div></div>
    <nav class="seasons" aria-label="Seasons">
      <a href="#">Spring</a>
      <a href="#">Summer</a>
      <a href="#">Winter</a>
    </nav>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-wrap" aria-hidden="true">
    <div class="hero-left"></div>
    <div class="hero-mid"></div>
    <div class="hero-right"></div>
  </div>
  <div class="hero-content container">
    <div class="col-left">
      <div class="hero-inner reveal">
        <h1 class="script">
          <span class="line">Stitched by Hand,</span>
          <span class="line">Worn with Grace.”</span>
        </h1>
        <p class="hero-text">
          Guley threads blends modern style with timeless hand embroidery. Each piece is
          handcrafted by skilled artisans, turning tradition into wearable art. Thoughtfully made.
        </p>
        <a class="cta" href="#">SHOP NOW</a>
      </div>
    </div>
  </div>
</section>

<!-- BOTTOM NAV -->
<div class="bottom">
  <div class="container inner">
    <div class="quick">
      <a href="#">Shopping Cart</a>
      <a href="#">WishList (7)</a>
      <a href="#">Checkout</a>
    </div>
    <div class="controls-row">
      <div class="search-group">
        <input type="search" placeholder="Search" aria-label="Search" />
        <button aria-label="Search">
          <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.71.71l.27.28v.79l5 5 1.5-1.5-5-5m-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14Z"/></svg>
        </button>
      </div>
      <div class="cart-pill">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4m10 0a2 2 0 1 0 .001 4.001A2 2 0 0 0 17 18M7.2 6l.31 2H21l-2 7H8.5l-.2-1H18l1-3H7.3l-.8-5H3V4h3.2l1 2Z"/></svg>
        PKR 4000
      </div>
    </div>
  </div>
</div>

<!-- ===== New Spring Collection ===== -->
<section class="spring-sec">
  <div class="wrap">
    <div class="spring-head reveal">
      <h2 class="spring-title">New Spring Collection</h2>
      <p class="spring-sub">Introducing our latest collection — a celebration of artistry, tradition, and timeless design.</p>
      <a class="spring-cta" href="{{ route('collection') }}">All collection</a>
    </div>

    <div class="product-grid stagger">
      @foreach($springProducts as $product)
        <a href="{{ route('products.show', $product->id) }}" class="card">
          <img loading="lazy"
               alt="{{ $product->name ?? 'Product' }}"
               src="{{ $product->img_main ? asset('storage/'.$product->img_main) : asset('assets/img/placeholder.png') }}">
          
          <h3>{{ $product->name }}</h3>
          
          <div class="meta">
            <span class="price">PKR {{ number_format($product->price ?? 0) }}</span>
            @if(!empty($product->compare_price))
              <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
            @endif
          </div>

          <div class="meta pieces">
            {{ $product->pieces ?? '2' }} pcs
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>


<!-- ===== Launch Banner ===== -->
<section class="promo-sec">
  <div class="wrap">
    <h2 class="promo-head reveal">“Let Your Style Bloom.”</h2>
    <div class="promo-body reveal">
      <p class="promo-sub">🎉 Exclusive Launch Offer!</p>
      <p class="promo-text">Be among the first to shop our hand-embroidered collection and enjoy 10%–20% off your first order.</p>
    </div>
  </div>
</section>


<!-- ===== From Our Collection ===== -->


<section class="collection-sec">
  <div class="wrap">
    <h2 class="collection-head reveal">From Our Collection</h2>
    <p class="collection-sub reveal">
      Timeless hand embroidery meets modern design in every thoughtfully crafted piece of our collection.
    </p>

    <div class="filter-row reveal">
      <button>Winter</button>
      <button>Spring</button>
      <button>Summer</button>
    </div>

    <div class="collection-grid stagger">
      @foreach($collectionProducts->take(8) as $product)
        <a href="{{ route('products.show', $product->id) }}" class="card">
          <img loading="lazy"
               alt="{{ $product->name }}"
               src="{{ $product->img_main ? asset('storage/'.$product->img_main) : asset('assets/img/placeholder.png') }}">

          <div class="card-body">
            <h3 class="product-name">{{ $product->display_line ?? $product->name }}</h3>

            <div class="meta">
              <span class="price">PKR {{ number_format($product->price ?? 0) }}</span>
              @if(!empty($product->compare_price))
                <span class="compare">PKR {{ number_format($product->compare_price) }}</span>
              @endif
            </div>

            <div class="meta pieces">
              {{ $product->pieces ?? '2' }} pcs
            </div>
          </div>
        </a>
      @endforeach

      @for($i = $collectionProducts->count(); $i < 8; $i++)
        <div class="card">
          <img loading="lazy" alt="Coming soon" src="{{ asset('assets/img/placeholder.png') }}">
          <div class="card-body">
            <h3 class="product-name">Coming Soon</h3>
            <div class="meta">
              <span class="price">PKR —</span>
            </div>
            <div class="meta pieces">—</div>
          </div>
        </div>
      @endfor
    </div>

    <div class="showmore reveal">
      <a href="{{ route('collection') }}"><button>Show Me More</button></a>
    </div>
  </div>
</section>



<!-- ===== Story Behind ===== -->
<section class="story-sec">
  <div class="story-left" aria-hidden="true">
    <img loading="lazy" alt="Artisan embroidering fabric by hand"
         src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?q=80&w=1600&auto=format&fit=crop">
  </div>
  <div class="story-right">
    <div class="story-content reveal">
      <h2>Story Behind</h2>
      <p>Born from a passion for the art of embroidery, Guley threads was created with a single vision: to bring timeless craftsmanship into the modern wardrobe. What started as a love for hand-stitching has evolved into a celebration of culture, tradition, and artistry. Each piece meticulously handcrafted by skilled artisans who pour their heart into every stitch. We believe in the beauty of slow fashion, where every garment tells a unique story, and every thread is woven with purpose.</p>
      <a href="#" class="btn">Live Chat</a>
    </div>
  </div>
</section>

<!-- ===== Footer ===== -->
<footer class="site-footer">
  <div class="wrap">
    <div class="grid">
      <div>
        <div class="brand">
          <div class="logo" aria-hidden="true"></div>
          <div class="brand-text">
            <p>We’d love to hear from you! Whether you have questions about our collections, need assistance with an order, or simply want to share your thoughts, feel free to reach out.</p>
          </div>
        </div>
        <div class="brand-footer">
          <p>Created by Graphberry, Belgrade, Serbia</p>
          <p>© 2025 – GulMaryam Inc</p>
        </div>
      </div>
      <div class="links">
        <h4>Links</h4>
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="#">Sign in</a></li>
          <li><a href="#">Track Order</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Support</a></li>
          <li><a href="#">Terms and Conditions</a></li>
          <li><a href="#">Winter</a></li>
          <li><a href="#">Spring</a></li>
          <li><a href="#">Summer</a></li>
          <li><a href="#">Collection</a></li>
        </ul>
      </div>
      <div class="contact">
        <p>Get in touch with us via mail or phone. We are waiting for your call or message</p>
        <div class="row">
          <div class="bar"></div>
          <div class="email-box">gullmaryam1@gmail.com</div>
          <div class="bar"></div>
        </div>
        <div class="social">
          <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M13.5 22v-8h2.4l.6-3h-3V9.6c0-.9.3-1.6 1.7-1.6H17V5.2c-.3 0-1.2-.2-2.3-.2-2.7 0-4.2 1.6-4.2 4.2V11H8v3h2.5v8h3z"/></svg></a>
          <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5m5 5.5A5.5 5.5 0 1 1 6.5 13 5.5 5.5 0 0 1 12 7.5"/></svg></a>
          <a href="#" aria-label="Google Plus"><svg viewBox="0 0 24 24"><path d="M10.5 10.2v2.4h3.9c-.2 1-.4 1.6-1.1 2.3-.7.7-1.9 1.5-3.8 1.5A5.5 5.5 0 1 1 10 4.5c1.6 0 2.7.6 3.6 1.4l1.6-1.6C14 2.8 12.4 2 10 2a8 8 0 1 0 0 16c2.4 0 4.2-.8 5.6-2.3 1.4-1.4 1.8-3.4 1.8-4.9 0-.5 0-.9-.1-1.2h-6.8Z"/><path d="M22 11h-2v-2h-2v2h-2v2h2v2h2v-2h2v-2z"/></svg></a>
        </div>
      </div>
    </div>
    <div class="footerbottom"><span></span><span></span></div>
  </div>
</footer>

<!-- ===== Reveal on scroll (tiny helper) ===== -->
<script src="{{ asset('assets/js/index.js') }}"></script>

</body>
</html>
