@extends('layouts.app')

@php
  /** @var \App\Models\Product|null $product */
  $isEdit = isset($product) && $product?->exists;
  $title  = $isEdit ? 'Edit Product' : 'Add Product';
@endphp

@section('title', $title)

@push('head')
  <link rel="stylesheet" href="{{ asset('assets/css/addproduct.css') }}">
@endpush

@section('content')
<section class="page">
  @include('layouts.alerts')

  <div class="container pad-inline">
    <form class="panel"
          action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">
      @csrf
      @if($isEdit) @method('PUT') @endif

      <!-- hidden status controlled by buttons -->
      <input type="hidden" name="status" id="statusField"
             value="{{ old('status', $isEdit ? $product->status : 'draft') }}">

      <!-- LEFT: Main form -->
      <div class="stack">
        <div class="card">
          <h3>PRODUCT BASICS</h3>

          <label for="name">Product Name</label>
          <input id="name" name="name" type="text" placeholder="Summer Collection" required
                 value="{{ old('name', $isEdit ? $product->name : '') }}">
          @error('name') <div class="field-error">{{ $message }}</div> @enderror

          <div class="row">
            <div>
              <label for="display_line">Display Line (under title)</label>
              <input id="display_line" name="display_line" type="text" placeholder="Embroidered | Cotton"
                     value="{{ old('display_line', $isEdit ? $product->display_line : '') }}">
              <div class="hint">Shown under product name on the product page.</div>
              @error('display_line') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div>
              <label for="pieces">Pieces</label>
              <select id="pieces" name="pieces">
                @php $piecesVal = old('pieces', $isEdit ? $product->pieces : ''); @endphp
                <option value="">Select</option>
                <option value="2" @selected($piecesVal==2)>2 Piece</option>
                <option value="3" @selected($piecesVal==3)>3 Piece</option>
              </select>
              @error('pieces') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row">
            <div>
              <label for="collection">Collection / Season</label>
              @php $collectionVal = old('collection', $isEdit ? $product->collection : ''); @endphp
              <select id="collection" name="collection">
                <option value="Summer"  @selected($collectionVal==='Summer')>Summer</option>
                <option value="Spring"  @selected($collectionVal==='Spring')>Spring</option>
                <option value="Winter"  @selected($collectionVal==='Winter')>Winter</option>
              </select>
              @error('collection') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div>
              <label for="category">Category</label>
              @php $categoryVal = old('category', $isEdit ? $product->category : ''); @endphp
              <select id="category" name="category">
                <option value="Womens"         @selected($categoryVal==='Womens')>Womens</option>
                <option value="Unstitched"     @selected($categoryVal==='Unstitched')>Unstitched</option>
                <option value="Ready to Wear"  @selected($categoryVal==='Ready to Wear')>Ready to Wear</option>
              </select>
              @error('category') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row">
            <div>
              <label for="tags">Tags</label>
              <input id="tags" name="tags" type="text" placeholder="lawn, embroidered, 2-piece"
                     value="{{ old('tags', $isEdit ? (is_array($product->tags)? implode(', ', $product->tags) : ($product->tags ?? '')) : '') }}">
              <div class="hint">Comma separated.</div>
              @error('tags') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div>
              <label for="slug">Slug</label>
              <input id="slug" name="slug" type="text" placeholder="summer-collection-embroidered-cotton"
                     value="{{ old('slug', $isEdit ? $product->slug : '') }}">
              <div class="hint">Auto-filled from name. You can edit.</div>
              @error('slug') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        <div class="card">
          <h3>DETAILS (as shown on the product page)</h3>

          <div class="row">
            <div>
              <label for="top_fabric">Top Fabric</label>
              <input id="top_fabric" name="top_fabric" type="text" placeholder="Printed Lawn | 3m"
                     value="{{ old('top_fabric', $isEdit ? $product->top_fabric : '') }}">
              @error('top_fabric') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="bottom_fabric">Bottom Fabric</label>
              <input id="bottom_fabric" name="bottom_fabric" type="text" placeholder="Printed Cambric | 2.5m"
                     value="{{ old('bottom_fabric', $isEdit ? $product->bottom_fabric : '') }}">
              @error('bottom_fabric') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row">
            <div>
              <label for="material">Material</label>
              <input id="material" name="material" type="text" placeholder="Lawn"
                     value="{{ old('material', $isEdit ? $product->material : '') }}">
              @error('material') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="embroidery_type">Embroidery Type</label>
              <input id="embroidery_type" name="embroidery_type" type="text" placeholder="Hand Embroidery"
                     value="{{ old('embroidery_type', $isEdit ? $product->embroidery_type : '') }}">
              @error('embroidery_type') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row">
            <div>
              <label for="sizes">Sizes</label>
              @php
                $sizesOld = old('sizes', $isEdit ? ($product->sizes ?? []) : []);
                $sizesOld = is_array($sizesOld) ? $sizesOld : [];
              @endphp
              <select id="sizes" name="sizes[]" multiple>
                @foreach(['XS','S','M','L','XL'] as $sz)
                  <option value="{{ $sz }}" @selected(in_array($sz, $sizesOld, true))>{{ $sz }}</option>
                @endforeach
              </select>
              <div class="hint">Hold Ctrl/Cmd to select multiple.</div>
              @error('sizes') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="colors">Colors</label>
              <input id="colors" name="colors" type="text" placeholder="Maroon, Beige"
                     value="{{ old('colors', $isEdit ? (is_array($product->colors)? implode(', ', $product->colors) : ($product->colors ?? '')) : '') }}">
              @error('colors') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <label for="description">Description</label>
          <textarea id="description" name="description" placeholder="Write a concise description...">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
          @error('description') <div class="field-error">{{ $message }}</div> @enderror

          <label for="care">Care Instructions</label>
          <textarea id="care" name="care" placeholder="Hand wash cold, do not bleach...">{{ old('care', $isEdit ? $product->care : '') }}</textarea>
          @error('care') <div class="field-error">{{ $message }}</div> @enderror

          <div class="row3">
            <div>
              <label for="weight">Weight (g)</label>
              <input id="weight" name="weight" type="number" min="0" step="1" placeholder="450"
                     value="{{ old('weight', $isEdit ? $product->weight : '') }}">
              @error('weight') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="length">Length (cm)</label>
              <input id="length" name="length" type="number" min="0" step="0.1" placeholder="38"
                     value="{{ old('length', $isEdit ? $product->length : '') }}">
              @error('length') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="width">Width (cm)</label>
              <input id="width" name="width" type="number" min="0" step="0.1" placeholder="28"
                     value="{{ old('width', $isEdit ? $product->width : '') }}">
              @error('width') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="submit" class="btn alt" data-status="draft">{{ $isEdit ? 'Save as Draft' : 'Save Draft' }}</button>
          <button type="submit" class="btn" data-status="active">{{ $isEdit ? 'Save Changes' : 'Publish Product' }}</button>
        </div>
      </div>

      <!-- RIGHT: Sidebar -->
      <aside class="stack">
        <div class="card">
          <h3>PRICING & INVENTORY</h3>
          <div class="row">
            <div>
              <label for="price">Price (PKR)</label>
              <input id="price" name="price" type="number" min="0" step="1" placeholder="3500" required
                     value="{{ old('price', $isEdit ? $product->price : '') }}">
              @error('price') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="compare_price">Compare-at</label>
              <input id="compare_price" name="compare_price" type="number" min="0" step="1" placeholder="4000"
                     value="{{ old('compare_price', $isEdit ? $product->compare_price : '') }}">
              @error('compare_price') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>
          <div class="row">
            <div>
              <label for="sku">SKU</label>
              <input id="sku" name="sku" type="text" placeholder="GT-SUM-001"
                     value="{{ old('sku', $isEdit ? $product->sku : '') }}">
              @error('sku') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div>
              <label for="stock">Stock</label>
              <input id="stock" name="stock" type="number" min="0" step="1" placeholder="25"
                     value="{{ old('stock', $isEdit ? $product->stock : '') }}">
              @error('stock') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>
          <label class="switch">
            <input type="checkbox" id="activeToggle"
                   {{ old('status', $isEdit ? $product->status : 'draft') === 'active' ? 'checked' : '' }}>
            Active (visible on store)
          </label>
        </div>

        <div class="card">
          <h3>MAIN IMAGE</h3>
          <div class="uploader">
            @if($isEdit && $product->img_main)
              <div class="preview main-preview" id="preview_main_existing" style="margin-bottom:8px;">
                <img src="{{ asset('storage/'.$product->img_main) }}" alt="Current" style="width:100%;max-width:220px;border-radius:10px;object-fit:cover;">
              </div>
            @endif
            <input id="img_main" name="img_main" type="file" accept="image/*">
            <div class="hint">Upload a portrait image (4:5)</div>
            <div class="preview main-preview" id="preview_main"></div>
            @error('img_main') <div class="field-error">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="card">
          <h3>GALLERY (3)</h3>
          <div class="uploader">
            <input id="img_gallery" name="img_gallery[]" type="file" accept="image/*" multiple>
            <div class="hint">Up to 3 images</div>
            <div class="preview" id="preview_gallery"></div>
            @error('img_gallery') <div class="field-error">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="card">
          <h3>SEO</h3>
          <label for="meta_title">Meta Title</label>
          <input id="meta_title" name="meta_title" type="text"
                 value="{{ old('meta_title', $isEdit ? $product->meta_title : '') }}"
                 placeholder="Summer Collection — Embroidered Cotton (2 Piece)">
          @error('meta_title') <div class="field-error">{{ $message }}</div> @enderror

          <label for="meta_desc">Meta Description</label>
          <textarea id="meta_desc" name="meta_desc"
                    placeholder="Hand-embroidered cotton two-piece with printed lawn top and cambric bottom...">{{ old('meta_desc', $isEdit ? $product->meta_desc : '') }}</textarea>
          @error('meta_desc') <div class="field-error">{{ $message }}</div> @enderror
        </div>
      </aside>
    </form>
  </div>
</section>

{{-- inline error style (tiny) --}}
<style>
  .field-error { color:#b91c1c; font-size:12px; margin-top:4px; }
</style>
@endsection

@push('scripts')
<script>
  (function(){
    const statusField = document.getElementById('statusField');
    const toggle      = document.getElementById('activeToggle');

    // Buttons set status (draft / active)
    document.querySelectorAll('button[data-status]').forEach(btn => {
      btn.addEventListener('click', () => {
        statusField.value = btn.getAttribute('data-status');
        if (toggle) toggle.checked = (statusField.value === 'active');
      });
    });

    // Toggle also sets status
    toggle?.addEventListener('change', () => {
      statusField.value = toggle.checked ? 'active' : 'draft';
    });

    // Live preview main image
    const mainInput = document.getElementById('img_main');
    const mainPrev  = document.getElementById('preview_main');
    mainInput?.addEventListener('change', () => {
      mainPrev.innerHTML = '';
      const f = mainInput.files?.[0]; if(!f) return;
      const url = URL.createObjectURL(f);
      const img = document.createElement('img');
      img.src = url; img.style.width='100%'; img.style.maxWidth='220px'; img.style.borderRadius='10px'; img.style.objectFit='cover';
      mainPrev.appendChild(img);
    });

    // Live preview gallery (max 3)
    const galInput = document.getElementById('img_gallery');
    const galPrev  = document.getElementById('preview_gallery');
    galInput?.addEventListener('change', () => {
      galPrev.innerHTML = '';
      const files = Array.from(galInput.files).slice(0,3);
      files.forEach(f => {
        const url = URL.createObjectURL(f);
        const wrap = document.createElement('div');
        wrap.style.width='90px'; wrap.style.height='112px'; wrap.style.borderRadius='10px';
        wrap.style.overflow='hidden'; wrap.style.border='1px solid #eee';
        const img = document.createElement('img');
        img.src = url; img.style.width='100%'; img.style.height='100%'; img.style.objectFit='cover';
        wrap.appendChild(img);
        galPrev.appendChild(wrap);
      });
    });

    // Slug auto-fill if empty
    const nameEl = document.getElementById('name');
    const slugEl = document.getElementById('slug');
    const slugify = s => s.toString().toLowerCase().trim()
                      .replace(/[\s_]+/g,'-').replace(/[^a-z0-9\-]/g,'').replace(/\-+/g,'-');
    nameEl?.addEventListener('input', () => {
      if (!slugEl.value) slugEl.value = slugify(nameEl.value);
    });
  })();
</script>
@endpush
