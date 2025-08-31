<!-- Top strip -->
<div class="strip">
  <div class="container inner topbar">
    <div class="left">Currency : PKR</div>

    <div class="right topbar-actions">

      {{-- Auth / User --}}
      @auth
        <div class="user-dropdown" data-dropdown>
          <button class="dropdown-toggle" id="userMenuBtn">
            <span class="avatar-wrap">
              @if(!empty(Auth::user()->profile_image))
                <img src="{{ asset('storage/'.Auth::user()->profile_image) }}" alt="avatar" class="avatar-img">
              @else
                <span class="avatar-fallback">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
              @endif
            </span>
            <span class="user-name">{{ Auth::user()->name }}</span>
            <svg class="chev" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
          </button>

          <div class="dropdown-menu" id="userMenu">
            <div class="menu-header">
              <div class="menu-avatar">
                @if(!empty(Auth::user()->profile_image))
                  <img src="{{ asset('storage/'.Auth::user()->profile_image) }}" alt="avatar">
                @else
                  <span>{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
                @endif
              </div>
              <div class="menu-meta">
                <div class="menu-name">{{ Auth::user()->name }}</div>
                <div class="menu-email">{{ Auth::user()->email }}</div>
              </div>
            </div>
            <ul class="menu-list">
              <li><a href="#">🔑 Change Password</a></li>

              {{-- Admin Responsibilities --}}
              @if(Auth::user()->role === 'admin')
                <li><a href="{{ route('admin.orders.index') }}">📦 Manage Orders</a></li>
                <li><a href="{{ route('admin.products.create') }}">➕ Add Product</a></li>
                <li><a href="{{ route('admin.products.index') }}">📋 Manage Products</a></li>
                <li><a href="#">📂 Manage Categories</a></li>
              @endif

              {{-- User Responsibilities --}}
              @if(Auth::user()->role === 'user')
                <li><a href="{{ route('orders.index') }}">🛒 My Orders</a></li>
                <li><a href="{{ route('wishlist.index') }}">❤️ My Wishlist</a></li>
                <li><a href="{{ route('cart.index') }}">🛍️ My Cart</a></li>
              @endif

              <li class="divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST">@csrf
                  <button type="submit">🚪 Logout</button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      @else
        <a class="top-link" href="{{ route('auth', ['show' => 'auth']) }}">Sign In</a>
        <a class="top-link" href="{{ route('auth', ['show' => 'auth']) }}">Register</a>
      @endauth

      {{-- Pills only for normal users --}}
      @if(Auth::check() && Auth::user()->role === 'user')
        {{-- Wishlist pill --}}
        <a href="{{ route('wishlist.index') }}" class="wish-pill">
          <svg viewBox="0 0 24 24" class="heart-icon">
            <path d="M12.1 21.35c-.2 0-.4-.07-.56-.2C9.1 19.2 4 15.22 2.35 11.1A5.87 5.87 0 0 1 8.2 4.1c1.5 0 2.9.6 3.9 1.6a5.52 5.52 0 0 1 3.9-1.6 5.87 5.87 0 0 1 5.86 5.86c0 4.12-4.75 8.1-9.19 10.05-.16.07-.33.1-.5.1z"/>
          </svg>
          <span class="wish-count" id="wishlistCount">
            {{ Auth::user()->wishlistProducts()->count() }}
          </span>
        </a>

        {{-- Cart pill --}}
        <div class="cart-pill">
          <a href="{{ route('cart.index') }}">
            <svg viewBox="0 0 24 24" class="cart-icon">
              <path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4m10 0a2 2 0 1 0 .001 4.001A2 2 0 0 0 17 18M7.2 6l.31 2H21l-2 7H8.5l-.2-1H18l1-3H7.3l-.8-5H3V4h3.2l1 2Z"/>
            </svg>
            <span class="cart-text" id="cartCount">0</span>
          </a>
        </div>
      @endif

    </div>
  </div>
</div>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  // Dropdown
  const dd = document.querySelector("[data-dropdown]");
  if (dd) {
    const btn = dd.querySelector(".dropdown-toggle");
    const menu = dd.querySelector(".dropdown-menu");
    btn.addEventListener("click", (e) => {
      e.stopPropagation();
      dd.classList.toggle("active");
    });
    document.addEventListener("click", (e) => {
      if (!dd.contains(e.target)) dd.classList.remove("active");
    });
  }

  // Wishlist count (AJAX)
  @if(Auth::check() && Auth::user()->role === 'user')
  fetch("{{ route('wishlist.count') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
    .then(r => r.json())
    .then(d => { if (d.count !== undefined) document.getElementById('wishlistCount').textContent = d.count; });
  @endif

  // Cart count updater
  window.updateCartCount = function(count) {
    const el = document.getElementById('cartCount');
    if (el) el.textContent = count;
  }
});
</script>
<style>
  /* === Dropdown Styles === */
.user-dropdown {
  position: relative;
  display: inline-block;
}

.user-dropdown .dropdown-toggle {
  display: flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  background: none;
  border: none;
  color: #eee;
  font-size: 14px;
  padding: 6px 8px;
  border-radius: 6px;
  transition: background 0.2s;
}
.user-dropdown .dropdown-toggle:hover {
  background: rgba(255, 255, 255, 0.1);
}

.user-dropdown .chev {
  width: 14px;
  height: 14px;
  fill: #aaa;
  transition: transform 0.2s ease;
}
.user-dropdown.active .chev {
  transform: rotate(180deg);
}

/* Dropdown menu */
.dropdown-menu {
  position: absolute;
  right: 0;
  top: 42px;
  min-width: 220px;
  background: #1f1f1f;
  border-radius: 8px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.45);
  display: none;
  flex-direction: column;
  overflow: hidden;
  z-index: 999;
  animation: fadeIn 0.25s ease;
}
.user-dropdown.active .dropdown-menu {
  display: flex;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-6px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Menu header (avatar + user info) */
.dropdown-menu .menu-header {
  display: flex;
  align-items: center;
  padding: 12px;
  border-bottom: 1px solid #333;
  background: #2a2a2a;
}
.menu-avatar {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #444;
  color: #fff;
  font-weight: bold;
  margin-right: 10px;
  font-size: 14px;
}
.menu-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.menu-meta {
  font-size: 12px;
  color: #bbb;
}
.menu-name {
  font-weight: 600;
  color: #fff;
  font-size: 14px;
}

/* Menu links */
.menu-list {
  list-style: none;
  margin: 0;
  padding: 4px;
}
.menu-list li {
  margin: 2px 0;
}
.menu-list a, 
.menu-list button {
  display: block;
  width: 100%;
  padding: 10px 14px;
  border-radius: 6px;
  color: #eee;
  text-align: left;
  background: none;
  border: none;
  cursor: pointer;
  font-size: 13px;
  transition: background 0.2s, color 0.2s;
}
.menu-list a:hover, 
.menu-list button:hover {
  background: #333;
  color: #fff;
}
.menu-list .divider {
  height: 1px;
  margin: 6px 0;
  background: #333;
}


/* ===== Topbar General ===== */
.strip {
  background: #2c2c2c; /* Dark background */
  color: #ddd;
  font-size: 14px;
}
.strip .topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 6px 15px;
}

/* Left section */
.strip .left {
  font-size: 13px;
  color: #bbb;
}

/* Right section (actions) */
.topbar-actions {
  display: flex;
  align-items: center;
  gap: 14px;
}

/* Wishlist pill */
.wish-pill {
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: #444;
  transition: background 0.2s;
}
.wish-pill:hover { background: #555; }
.heart-icon {
  width: 18px;
  height: 18px;
  fill: #e11d48;
}
.wish-count {
  position: absolute;
  top: -5px;
  right: -5px;
  background: #e11d48;
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  padding: 2px 5px;
  border-radius: 10px;
}

/* Cart pill */
.cart-pill {
  position: relative;
}
.cart-pill a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: #444;
  transition: background 0.2s;
}
.cart-pill a:hover { background: #555; }
.cart-icon {
  width: 18px;
  height: 18px;
  fill: #fbbf24;
}
.cart-text {
  position: absolute;
  top: -5px;
  right: -5px;
  background: #fbbf24;
  color: #000;
  font-size: 11px;
  font-weight: 600;
  padding: 2px 5px;
  border-radius: 10px;
}

</style>