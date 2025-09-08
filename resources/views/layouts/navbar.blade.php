<!-- Top strip -->
<div class="strip">
    <div class="container inner topbar">
        <div class="left">Currency : PKR</div>

        <div class="right topbar-actions">
            {{-- Auth / User --}}
            @auth
                <div class="user-dropdown" data-dropdown>
                    <button class="dropdown-toggle" id="userMenuBtn" type="button" aria-haspopup="menu" aria-expanded="false">
                        <span class="avatar-wrap">
                            @if (!empty(Auth::user()->profile_image))
                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="avatar"
                                    class="avatar-img">
                            @else
                                <span class="avatar-fallback">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            @endif
                        </span>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <svg class="chev" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M7 10l5 5 5-5z" />
                        </svg>
                    </button>

                    <div class="dropdown-menu" id="userMenu" role="menu" aria-hidden="true">
                        <div class="menu-header">
                            <div class="menu-avatar">
                                @if (!empty(Auth::user()->profile_image))
                                    <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="avatar">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div class="menu-meta">
                                <div class="menu-name">{{ Auth::user()->name }}</div>
                                <div class="menu-email">{{ Auth::user()->email }}</div>
                            </div>
                        </div>
                        <ul class="menu-list">
                            <li><a href="{{ route('password.change') }}" role="menuitem">🔑 Change Password</a></li>

                            {{-- Admin --}}
                            @if (Auth::user()->role === 'admin')
                                <li><a href="{{ route('admin.orders.index') }}" role="menuitem">📦 Manage Orders</a></li>
                                <li><a href="{{ route('admin.products.create') }}" role="menuitem">➕ Add Product</a></li>
                                <li><a href="{{ route('admin.products.index') }}" role="menuitem">📋 Manage Products</a>
                                </li>
                                <li><a href="#" role="menuitem">📂 Manage Categories</a></li>
                            @endif

                            {{-- User --}}
                            @if (Auth::user()->role === 'user')
                                <li><a href="{{ route('orders.index') }}" role="menuitem">🛒 My Orders</a></li>
                                <li><a href="{{ route('wishlist.index') }}" role="menuitem">❤️ My Wishlist</a></li>
                                <li><a href="{{ route('cart.index') }}" role="menuitem">🛍️ My Cart</a></li>
                            @endif

                            <li class="divider" aria-hidden="true"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">@csrf
                                    <button type="submit">🚪 Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @else
                <a class="top-link" href="{{ route('login', ['show' => 'login']) }}">Sign In</a>
                <a class="top-link" href="{{ route('signup', ['show' => 'signup']) }}">Register</a>
            @endauth

            {{-- Pills for users --}}
            @if (Auth::check() && Auth::user()->role === 'user')
                <!-- Wishlist pill -->
                <a href="{{ route('wishlist.index') }}" class="pill wish-pill" aria-label="Open wishlist">
                    <svg viewBox="0 0 24 24" class="pill-icon heart-icon" aria-hidden="true">
                        <path
                            d="M12.1 21.35c-.2 0-.4-.07-.56-.2C9.1 19.2 4 15.22 2.35 11.1A5.87 5.87 0 0 1 8.2 4.1c1.5 0 2.9.6 3.9 1.6a5.52 5.52 0 0 1 3.9-1.6 5.87 5.87 0 0 1 5.86 5.86c0 4.12-4.75 8.1-9.19 10.05-.16.07-.33.1-.5.1z" />
                    </svg>
                    <span class="pill-count" id="wishlistCount">{{ Auth::user()->wishlistProducts()->count() }}</span>
                </a>

                <!-- Cart pill (same look as wishlist) -->
                <a href="{{ route('cart.index') }}" class="pill cart-pill" aria-label="Open cart" id="cartBtn"
                    data-initial-count="{{ $cartCount ?? (session('cart.items_count') ?? 0) }}">
                    <svg viewBox="0 0 24 24" class="pill-icon cart-icon" aria-hidden="true">
                        <path
                            d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4m10 0a2 2 0 1 0 .001 4.001A2 2 0 0 0 17 18M7.2 6l.31 2H21l-2 7H8.5l-.2-1H18l1-3H7.3l-.8-5H3V4h3.2l1 2Z" />
                    </svg>
                    <span class="pill-count" id="cartCount">0</span>
                </a>
            @endif
        </div>
    </div>
</div>

<style>
    /* ===== Base focus & motion ===== */
    :where(.dropdown-toggle, .menu-list a, .menu-list button, .pill) {
        outline: none
    }

    :where(.dropdown-toggle, .menu-list a, .menu-list button, .pill):focus-visible {
        outline: 2px solid #9db4ff;
        outline-offset: 2px;
        border-radius: 8px;
    }

    @media (prefers-reduced-motion: reduce) {

        .dropdown-menu,
        .user-dropdown .chev,
        .pill,
        .menu-list a,
        .menu-list button {
            transition: none !important
        }
    }

    /* ===== Topbar ===== */
    .strip {
        background: #2c2c2c;
        color: #ddd;
        font-size: 14px;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale
    }

    .strip .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 16px;
        gap: 10px
    }

    .strip .left {
        font-size: 13px;
        color: #c9c9c9;
        letter-spacing: .01em
    }

    .topbar-actions {
        display: flex;
        align-items: center;
        gap: 14px
    }

    /* ===== Dropdown ===== */
    .user-dropdown {
        position: relative;
        display: inline-block
    }

    .user-dropdown .dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        background: none;
        border: none;
        color: #eee;
        font-size: 14px;
        padding: 6px 10px;
        border-radius: 8px;
        transition: background .2s ease
    }

    .user-dropdown .dropdown-toggle:hover {
        background: rgba(255, 255, 255, .08)
    }

    .avatar-wrap {
        display: inline-flex;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #3a3a3a;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0
    }

    .avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block
    }

    .avatar-fallback {
        line-height: 1
    }

    .user-dropdown .chev {
        width: 14px;
        height: 14px;
        fill: #aaa;
        transition: transform .2s ease
    }

    /* Flicker-free menu: visibility + opacity */
    .dropdown-menu {
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        min-width: 240px;
        background: #1f1f1f;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .45);
        display: block;
        visibility: hidden;
        opacity: 0;
        transform: translateY(-6px);
        transition: opacity .18s ease, transform .18s ease, visibility 0s linear .18s;
        overflow: hidden;
        z-index: 999;
        border: 1px solid rgba(255, 255, 255, .06);
        backdrop-filter: saturate(120%) blur(4px);
        pointer-events: none
    }

    .user-dropdown.active .dropdown-menu {
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
        transition-delay: 0s;
        pointer-events: auto
    }

    .user-dropdown.active .chev {
        transform: rotate(180deg)
    }

    .dropdown-menu .menu-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        border-bottom: 1px solid #2d2d2d;
        background: #252525
    }

    .menu-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #3f3f3f;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0
    }

    .menu-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block
    }

    .menu-meta {
        font-size: 12px;
        color: #bdbdbd;
        overflow: hidden
    }

    .menu-name {
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        line-height: 1.2
    }

    .menu-email {
        color: #9d9d9d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis
    }

    .menu-list {
        list-style: none;
        margin: 0;
        padding: 6px
    }

    .menu-list li {
        margin: 2px 0
    }

    .menu-list .divider {
        height: 1px;
        margin: 6px 0;
        background: #2d2d2d;
        border-radius: 1px
    }

    .menu-list a,
    .menu-list button {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        color: #eaeaea;
        text-align: left;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
        transition: background .16s ease, color .16s ease, transform .1s ease
    }

    .menu-list a:hover,
    .menu-list button:hover {
        background: #2b2b2b;
        color: #fff
    }

    .menu-list a:active,
    .menu-list button:active {
        transform: translateY(1px)
    }

    /* ===== Pills (shared for wishlist + cart) ===== */
    .pill {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #3f3f3f;
        transition: background .2s, transform .2s, box-shadow .2s
    }

    .pill:hover {
        background: #4a4a4a;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, .25)
    }

    .pill-icon {
        width: 18px;
        height: 18px;
        transition: transform .2s
    }

    .pill:hover .pill-icon {
        transform: scale(1.05)
    }

    .pill-count {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        box-shadow: 0 1px 0 rgba(0, 0, 0, .18), 0 4px 10px rgba(0, 0, 0, .18)
    }

    /* Specific colors */
    .heart-icon {
        fill: #e11d48
    }

    .wish-pill .pill-count {
        background: #e11d48;
        color: #fff
    }

    .cart-icon {
        fill: #fbbf24
    }

    .cart-pill .pill-count {
        background: #fbbf24;
        color: #000
    }

    /* Small screens */
    @media (max-width:520px) {
        .strip .topbar {
            padding: 8px 12px
        }

        .topbar-actions {
            gap: 10px
        }

        .user-dropdown .dropdown-toggle .user-name {
            display: none
        }
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
  /* ============== User menu dropdown (accessible + safe nav) ============== */
  const dropdowns = document.querySelectorAll("[data-dropdown]");

  dropdowns.forEach(dd => {
    const btn  = dd.querySelector(".dropdown-toggle");
    const menu = dd.querySelector(".dropdown-menu");
    if (!btn || !menu) return;

    // ARIA
    btn.setAttribute("aria-haspopup", "menu");
    btn.setAttribute("aria-expanded", "false");
    menu.setAttribute("role", "menu");
    menu.setAttribute("aria-hidden", "true");

    let lastFocus = null;

    const focusables = () =>
      menu.querySelectorAll('a[href],button:not([disabled]),[tabindex]:not([tabindex="-1"])');

    const open = () => {
      // close any other open dropdowns
      document.querySelectorAll(".user-dropdown.active").forEach(other => {
        if (other !== dd) {
          other.classList.remove("active");
          const ob = other.querySelector(".dropdown-toggle");
          const om = other.querySelector(".dropdown-menu");
          ob?.setAttribute("aria-expanded","false");
          om?.setAttribute("aria-hidden","true");
        }
      });
      lastFocus = document.activeElement;
      dd.classList.add("active");
      btn.setAttribute("aria-expanded", "true");
      menu.setAttribute("aria-hidden", "false");
      focusables()[0]?.focus();
    };

    const close = () => {
      dd.classList.remove("active");
      btn.setAttribute("aria-expanded", "false");
      menu.setAttribute("aria-hidden", "true");
      lastFocus?.focus?.();
    };

    const toggle = () => dd.classList.contains("active") ? close() : open();

    // Toggle button (do NOT prevent default on links)
    btn.addEventListener("click", (e) => {
      e.stopPropagation();
      toggle();
    });
    btn.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") { e.preventDefault(); toggle(); }
      if (e.key === "ArrowDown") { e.preventDefault(); open(); }
    });

    // Let anchors navigate normally; just close the menu after click
    menu.addEventListener("click", (e) => {
      const targetLink = e.target.closest('a[href]');
      if (!targetLink) return;
      // ignore dummy links
      const href = targetLink.getAttribute("href");
      if (!href || href === "#" || href.trim() === "") return;
      // close AFTER the browser starts navigation
      setTimeout(close, 0);
    });

    // Trap focus in menu
    menu.addEventListener("keydown", (e) => {
      if (e.key !== "Tab") return;
      const f = Array.from(focusables());
      if (!f.length) return;
      const first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    // Close on outside click (bubble phase so we don't cancel link default)
    document.addEventListener("click", (e) => {
      if (!dd.contains(e.target)) close();
    });

    // Close on ESC
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && dd.classList.contains("active")) close();
    });
  });

  /* ============== Wishlist count (AJAX refresh; silent fail) ============== */
  @if(Auth::check() && Auth::user()->role === 'user')
  fetch("{{ route('wishlist.count') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
    .then(r => r.ok ? r.json() : Promise.reject())
    .then(d => {
      const el = document.getElementById('wishlistCount');
      if (el && typeof d?.count === "number") el.textContent = String(d.count);
    })
    .catch(() => {});
  @endif

  /* ============== Cart count (init + optional live fetch + API) ============== */
  (function initCartCount(){
    const cartBtn = document.getElementById('cartBtn');
    const cartEl  = document.getElementById('cartCount');
    if(!cartBtn || !cartEl) return;

    // initial from server/session
    const initial = Number(cartBtn.getAttribute('data-initial-count')) || 0;
    cartEl.textContent = String(initial);

    @php use Illuminate\Support\Facades\Route; @endphp
    @if (Route::has('cart.count'))
    fetch("{{ route('cart.count') }}", { headers: { 'X-Requested-With':'XMLHttpRequest' }})
      .then(r => r.ok ? r.json() : Promise.reject())
      .then(d => { if (typeof d?.count === "number") cartEl.textContent = String(d.count); })
      .catch(() => {});
    @endif

    // public helpers
    window.updateCartCount = function(count){
      const n = Number(count);
      cartEl.textContent = String(Number.isFinite(n) ? n : 0);
    };
    document.addEventListener('cart:count', (e) => {
      const n = Number(e.detail?.count);
      if (Number.isFinite(n)) cartEl.textContent = String(n);
    });
  })();
});
</script>

