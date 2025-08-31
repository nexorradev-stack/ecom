@extends('layouts.app')

@section('title', 'Guley Threads — Products')

@push('head')
  <link rel="stylesheet" href="{{ asset('assets/css/productlist.css') }}">
@endpush

@section('hero')
  <div class="container wrap">
    <h2>PRODUCTS</h2>
    <p>MANAGE INVENTORY · PRICING · VISIBILITY</p>
  </div>
@endsection

@section('content')
<section class="page">
  <div class="container pad-inline">

    {{-- Flash / validation --}}
    @include('layouts.alerts')

    <!-- Toolbar -->
    <div class="toolbar">
      <div class="left-controls">
        <a href="{{ route('admin.products.create') }}" class="btn lift">+ Add Product</a>

        {{-- View tabs/pills --}}
        <a href="{{ route('admin.products.index') }}"
           class="btn {{ ($view ?? '') !== 'trash' ? 'alt' : '' }}"
           style="margin-left:8px;">
          All
        </a>

        <a href="{{ route('admin.products.index', ['view' => 'trash'] + request()->except('page')) }}"
           class="btn {{ ($view ?? '') === 'trash' ? 'alt' : '' }}"
           style="margin-left:6px;">
          Trash ({{ $trashCount ?? 0 }})
        </a>
      </div>

      <div class="right-controls">
        <form id="filterForm" method="GET" action="{{ route('admin.products.index') }}" style="display:flex; gap:8px;">
          @if(($view ?? '') === 'trash')
            <input type="hidden" name="view" value="trash">
          @endif

          <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search products...">

          <select class="select" name="season">
            <option value="">All Seasons</option>
            <option value="Summer" @selected(request('season')==='Summer')>Summer</option>
            <option value="Spring" @selected(request('season')==='Spring')>Spring</option>
            <option value="Winter" @selected(request('season')==='Winter')>Winter</option>
          </select>

          <select class="select" name="category">
            <option value="">All Categories</option>
            <option value="Unstitched" @selected(request('category')==='Unstitched')>Unstitched</option>
            <option value="Ready to Wear" @selected(request('category')==='Ready to Wear')>Ready to Wear</option>
            <option value="Womens" @selected(request('category')==='Womens')>Womens</option>
          </select>

          @if(($view ?? '') === 'trash')
            <select class="select" disabled title="Status filter disabled in Trash">
              <option>—</option>
            </select>
          @else
            <select class="select" name="status">
              <option value="">All Status</option>
              <option value="active" @selected(request('status')==='active')>Active</option>
              <option value="draft"  @selected(request('status')==='draft')>Hidden</option>
              <option value="out"    @selected(request('status')==='out')>Out</option>
            </select>
          @endif
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="table-wrap" style="position:relative;">
      <div class="loading-overlay" id="tableLoader" style="display:none;align-items:center;justify-content:center;position:absolute;inset:0;background:rgba(255,255,255,.6);font-weight:600;">Loading…</div>
      <table id="prodTable">
        <thead>
          <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Collection</th>
            <th>Category</th>
            <th style="text-align:right;">Price</th>
            <th style="text-align:right;">Stock</th>
            <th>Status</th>
            @if(($view ?? '') === 'trash')
              <th>Deleted</th>
              <th style="width:220px;">Actions</th>
            @else
              <th>Updated</th>
              <th style="width:120px;">Toggle</th>
              <th style="width:160px;">Actions</th>
            @endif
          </tr>
        </thead>
        <tbody id="prodRows">
          {{-- initial SSR rows (works without JS too) --}}
          @foreach($products as $p)
            <tr>
              <td>
                @if ($p->img_main)
                  <img src="{{ asset('storage/' . $p->img_main) }}" alt="{{ $p->name }}"
                       style="width:60px;height:60px;object-fit:cover;border-radius:6px;">
                @else
                  <span style="color:#aaa;">No image</span>
                @endif
              </td>
              <td>{{ $p->name }}</td>
              <td>{{ $p->collection }}</td>
              <td>{{ $p->category }}</td>
              <td style="text-align:right;">{{ number_format($p->price) }}</td>
              <td style="text-align:right;">{{ $p->stock }}</td>
              <td>
                <span class="status-badge status-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
              </td>

              @if(($view ?? '') === 'trash')
                <td>{{ optional($p->deleted_at)->diffForHumans() }}</td>
                <td>
                  <form action="{{ route('admin.products.restore', $p->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button class="btn alt">Restore</button>
                  </form>

                  <form action="{{ route('admin.products.forceDestroy', $p->id) }}"
                        method="POST"
                        style="display:inline-block;"
                        onsubmit="return confirm('Permanently delete? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn" style="background:#b91c1c;border-color:#b91c1c;">Delete</button>
                  </form>
                </td>
              @else
                <td>{{ $p->updated_at->diffForHumans() }}</td>
                <td>
                  @php $isOn = $p->status === 'active'; @endphp
                  <button class="btn alt status-toggle-btn {{ $isOn ? 'on' : 'off' }}"
                          data-url="{{ route('admin.products.status', $p) }}">
                    {{ $isOn ? 'Active' : 'Hidden' }}
                  </button>
                </td>
               <td>
  <div style="display:flex; gap:6px; align-items:center;">
    <a href="{{ route('products.show', $p) }}" class="btn">Show</a>
    <a href="{{ route('admin.products.edit', $p) }}" class="btn alt">Edit</a>
    <form action="{{ route('admin.products.destroy', $p) }}" method="POST"
          onsubmit="return confirm('Delete this product?')" style="margin:0;">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn" style="background:#ef4444;border-color:#ef4444;">
        Delete
      </button>
    </form>
  </div>
</td>

              @endif
            </tr>
          @endforeach
          @if($products->isEmpty())
            <tr>
              <td colspan="{{ ($view ?? '') === 'trash' ? 9 : 10 }}" style="text-align:center;">No products found.</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    <div id="paginationContainer" style="margin-top:16px;">
      {{ $products->onEachSide(1)->links() }}
    </div>

  </div>
</section>
@endsection

@push('scripts')
<script>
(function() {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  const rowsEl = document.getElementById('prodRows');
  const paginationContainer = document.getElementById('paginationContainer');
  const loader = document.getElementById('tableLoader');

  const searchInput = document.querySelector('input[name="q"]');
  const seasonSel   = document.querySelector('select[name="season"]');
  const categorySel = document.querySelector('select[name="category"]');
  const statusSel   = document.querySelector('select[name="status"]');
  const viewVal     = "{{ $view ?? '' }}"; // '' or 'trash'

  function setBadge(badgeEl, status){
    if (!badgeEl) return;
    badgeEl.textContent = status.charAt(0).toUpperCase() + status.slice(1);
    badgeEl.classList.remove('status-active','status-draft','status-archived');
    badgeEl.classList.add('status-' + status);
  }

  function bindToggles() {
    document.querySelectorAll('.status-toggle-btn').forEach(btn => {
      btn.addEventListener('click', async () => {
        const row        = btn.closest('tr');
        const badge      = row.querySelector('.status-badge');
        const wasActive  = btn.classList.contains('on');
        const newStatus  = wasActive ? 'draft' : 'active';

        // optimistic UI
        btn.disabled = true;
        btn.classList.toggle('on',  newStatus === 'active');
        btn.classList.toggle('off', newStatus === 'draft');
        btn.textContent = newStatus === 'active' ? 'Active' : 'Hidden';
        setBadge(badge, newStatus);

        try {
          const res = await fetch(btn.dataset.url, {
            method: 'PATCH',
            headers: {
              'X-CSRF-TOKEN': token,
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ status: newStatus })
          });
          const data = await res.json();
          if (!res.ok || !data.ok) throw new Error('Failed');
        } catch (e) {
          const revert = wasActive ? 'active' : 'draft';
          btn.classList.toggle('on',  revert === 'active');
          btn.classList.toggle('off', revert === 'draft');
          btn.textContent = revert === 'active' ? 'Active' : 'Hidden';
          setBadge(badge, revert);
          alert('Could not update status. Please try again.');
        } finally {
          btn.disabled = false;
        }
      });
    });
  }

  function buildRow(p) {
    const img = p.img_main_url
      ? `<img src="${p.img_main_url}" alt="${escapeHtml(p.name)}" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">`
      : `<span style="color:#aaa;">No image</span>`;

    const price = new Intl.NumberFormat().format(p.price);

    if (viewVal === 'trash') {
      return `
      <tr>
        <td>${img}</td>
        <td>${escapeHtml(p.name)}</td>
        <td>${escapeHtml(p.collection ?? '')}</td>
        <td>${escapeHtml(p.category ?? '')}</td>
        <td style="text-align:right;">${price}</td>
        <td style="text-align:right;">${p.stock ?? 0}</td>
        <td><span class="status-badge status-${p.status}">${ucfirst(p.status)}</span></td>
        <td>${escapeHtml(p.deleted_humans ?? '')}</td>
        <td>
          <form action="${p.restore_url}" method="POST" style="display:inline-block;">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <button class="btn alt">Restore</button>
          </form>
          <form action="${p.force_url}" method="POST" style="display:inline-block;" onsubmit="return confirm('Permanently delete? This cannot be undone.')">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
            <button class="btn" style="background:#b91c1c;border-color:#b91c1c;">Delete</button>
          </form>
        </td>
      </tr>`;
    } else {
      return `
      <tr>
        <td>${img}</td>
        <td>${escapeHtml(p.name)}</td>
        <td>${escapeHtml(p.collection ?? '')}</td>
        <td>${escapeHtml(p.category ?? '')}</td>
        <td style="text-align:right;">${price}</td>
        <td style="text-align:right;">${p.stock ?? 0}</td>
        <td><span class="status-badge status-${p.status}">${ucfirst(p.status)}</span></td>
        <td>${escapeHtml(p.updated_humans ?? '')}</td>
        <td>
          <button class="status-toggle-btn ${p.status === 'active' ? 'on' : 'off'}"
                  data-url="${p.status_url}">
            ${p.status === 'active' ? 'Active' : 'Hidden'}
          </button>
        </td>
        <td>
          <a href="${p.edit_url}" class="btn alt">Edit</a>
          <form action="${p.destroy_url}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this product?')">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
            <button class="btn" style="background:#ef4444;border-color:#ef4444;">Delete</button>
          </form>
        </td>
      </tr>`;
    }
  }

  function buildPagination(p) {
    if (!p || p.last_page <= 1) return '';
    const cur = p.current_page, last = p.last_page;
    const prev = p.prev_page_url ? `<a href="${p.prev_page_url}" class="pagebtn">Prev</a>` : `<span class="pagebtn disabled">Prev</span>`;
    const next = p.next_page_url ? `<a href="${p.next_page_url}" class="pagebtn">Next</a>` : `<span class="pagebtn disabled">Next</span>`;

    // show a compact set of pages around current
    const pages = [];
    const start = Math.max(1, cur - 2);
    const end   = Math.min(last, cur + 2);
    for (let i = start; i <= end; i++) {
      if (i === cur) pages.push(`<span class="pagebtn active">${i}</span>`);
      else pages.push(`<a href="${buildUrlWithPage(i)}" class="pagebtn">${i}</a>`);
    }
    return `<div class="pp" id="paginationWrap">${prev}${pages.join('')}${next}</div>`;
  }

  function buildUrlWithPage(page) {
    const u = new URL("{{ route('admin.products.index') }}", window.location.origin);
    const p = new URLSearchParams(u.search);
    if (viewVal === 'trash') p.set('view','trash'); else p.delete('view');
    if (searchInput && searchInput.value) p.set('q', searchInput.value); else p.delete('q');
    if (seasonSel && seasonSel.value) p.set('season', seasonSel.value); else p.delete('season');
    if (categorySel && categorySel.value) p.set('category', categorySel.value); else p.delete('category');
    if (viewVal !== 'trash' && statusSel) {
      if (statusSel.value) p.set('status', statusSel.value); else p.delete('status');
    } else {
      p.delete('status');
    }
    p.set('page', page);
    u.search = p.toString();
    return u.toString();
  }

  function currentParams(url = null) {
    const u = new URL(url || "{{ route('admin.products.index') }}", window.location.origin);
    const p = new URLSearchParams(u.search);

    if (viewVal === 'trash') p.set('view','trash'); else p.delete('view');
    if (searchInput && searchInput.value) p.set('q', searchInput.value); else p.delete('q');
    if (seasonSel && seasonSel.value) p.set('season', seasonSel.value); else p.delete('season');
    if (categorySel && categorySel.value) p.set('category', categorySel.value); else p.delete('category');
    if (viewVal !== 'trash' && statusSel) {
      if (statusSel.value) p.set('status', statusSel.value); else p.delete('status');
    } else {
      p.delete('status');
    }

    u.search = p.toString();
    return u.toString();
  }

  let t = null;
  function debounce(fn, wait=300) {
    return function(...args) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), wait);
    };
  }

  async function fetchAndRender(url = null) {
    try {
      if (loader) loader.style.display = 'flex';
      const res = await fetch(currentParams(url), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      const json = await res.json();

      // rows
      if (json.items && Array.isArray(json.items)) {
        rowsEl.innerHTML = json.items.map(buildRow).join('') || `<tr>
            <td colspan="${(json.view || '') === 'trash' ? 9 : 10}" style="text-align:center;">No products found.</td>
          </tr>`;
      }

      // pagination
      if (json.pagination) {
        paginationContainer.innerHTML = buildPagination(json.pagination);
        bindPagination();
      }

      bindToggles();
    } catch (e) {
      console.error(e);
      alert('Failed to load data.');
    } finally {
      if (loader) loader.style.display = 'none';
    }
  }

  function bindPagination() {
    paginationContainer.querySelectorAll('a.pagebtn').forEach(a => {
      a.addEventListener('click', (ev) => {
        ev.preventDefault();
        const href = a.getAttribute('href');
        fetchAndRender(href);
      });
    });
  }

  // helpers
  function escapeHtml(str) {
    if (str == null) return '';
    return String(str).replace(/[&<>"']/g, s => (
      { '&':'&nbsp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[s] || s
    ));
  }
  function ucfirst(s){ if(!s) return ''; return s.charAt(0).toUpperCase()+s.slice(1); }

  // live bindings
  if (searchInput) searchInput.addEventListener('input', debounce(() => fetchAndRender(), 300));
  if (seasonSel)   seasonSel.addEventListener('change', () => fetchAndRender());
  if (categorySel) categorySel.addEventListener('change', () => fetchAndRender());
  if (statusSel && viewVal !== 'trash') statusSel.addEventListener('change', () => fetchAndRender());

  // initial binds
  bindToggles();
  bindPagination();
})();
</script>
@endpush
