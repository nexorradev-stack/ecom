<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        // --- Validation
        $data = $request->validate([
            // Basics
            'name'           => ['required', 'string', 'max:255'],
            'display_line'   => ['nullable', 'string', 'max:255'],
            'pieces'         => ['nullable', 'integer', Rule::in([2, 3])],
            'collection'     => ['nullable', 'string', 'max:100'],
            'category'       => ['nullable', 'string', 'max:100'],
            'tags'           => ['nullable', 'string'],          // comma-separated in UI
            'slug'           => ['nullable', 'string', 'max:255', 'unique:products,slug'],

            // Details
            'top_fabric'     => ['nullable', 'string', 'max:255'],
            'bottom_fabric'  => ['nullable', 'string', 'max:255'],
            'material'       => ['nullable', 'string', 'max:255'],
            'embroidery_type' => ['nullable', 'string', 'max:255'],
            'sizes'          => ['nullable', 'array'],           // multiple select
            'sizes.*'        => ['string', 'max:10'],
            'colors'         => ['nullable', 'string'],          // comma-separated in UI
            'description'    => ['nullable', 'string'],
            'care'           => ['nullable', 'string'],

            // Attributes
            'weight'         => ['nullable', 'integer', 'min:0'],
            'length'         => ['nullable', 'numeric', 'min:0'],
            'width'          => ['nullable', 'numeric', 'min:0'],

            // Pricing & inventory
            'price'          => ['required', 'integer', 'min:0'],
            'compare_price'  => ['nullable', 'integer', 'min:0'],
            'sku'            => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'stock'          => ['nullable', 'integer', 'min:0'],

            // Status
            'status'         => ['required', Rule::in(['draft', 'active', 'archived'])],

            // Images
            'img_main'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'img_gallery'    => ['nullable', 'array', 'max:3'],
            'img_gallery.*'  => ['image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],

            // SEO
            'meta_title'     => ['nullable', 'string', 'max:255'],
            'meta_desc'      => ['nullable', 'string'],
        ]);

        // --- Slug (auto if empty)
        if (empty($data['slug'])) {
            $base = Str::slug($data['name']);
            $slug = $base;
            $i = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        // --- Transform comma inputs → JSON arrays
        $normalizeCommaList = function (?string $value): ?array {
            if (!$value) return null;
            $arr = array_filter(array_map(function ($v) {
                return trim(preg_replace('/\s+/', ' ', $v));
            }, explode(',', $value)));
            $arr = array_values(array_unique($arr));
            return count($arr) ? $arr : null;
        };

        $tagsArray   = $normalizeCommaList($request->input('tags'));
        $colorsArray = $normalizeCommaList($request->input('colors'));

        // --- Sizes array (already array from multi-select)
        $sizesArray  = $request->filled('sizes') ? array_values(array_unique($request->input('sizes'))) : null;

        // --- Image uploads
        $imgMainPath = null;
        if ($request->hasFile('img_main')) {
            $imgMainPath = $request->file('img_main')->store('products/main', 'public');
        }

        $galleryPaths = null;
        if ($request->hasFile('img_gallery')) {
            $galleryPaths = [];
            foreach ($request->file('img_gallery') as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }
            // Enforce max 3 just in case
            $galleryPaths = array_slice($galleryPaths, 0, 3);
        }

        // --- Publish timing
        $publishedAt = null;
        if ($data['status'] === 'active') {
            $publishedAt = now();
        }

        // --- Create product
        $product = Product::create([
            // Basics
            'name'            => $data['name'],
            'display_line'    => $data['display_line'] ?? null,
            'pieces'          => $data['pieces'] ?? null,
            'collection'      => $data['collection'] ?? null,
            'category'        => $data['category'] ?? null,
            'tags'            => $tagsArray,        // json
            'slug'            => $data['slug'],

            // Details
            'top_fabric'      => $data['top_fabric'] ?? null,
            'bottom_fabric'   => $data['bottom_fabric'] ?? null,
            'material'        => $data['material'] ?? null,
            'embroidery_type' => $data['embroidery_type'] ?? null,
            'sizes'           => $sizesArray,       // json
            'colors'          => $colorsArray,      // json
            'description'     => $data['description'] ?? null,
            'care'            => $data['care'] ?? null,

            // Attributes
            'weight'          => $data['weight'] ?? null,
            'length'          => $data['length'] ?? null,
            'width'           => $data['width'] ?? null,

            // Pricing & inventory
            'price'           => $data['price'],
            'compare_price'   => $data['compare_price'] ?? null,
            'sku'             => $data['sku'] ?? null,
            'stock'           => $data['stock'] ?? 0,

            // Status
            'status'          => $data['status'],
            'published_at'    => $publishedAt,

            // Media
            'img_main'        => $imgMainPath,
            'img_gallery'     => $galleryPaths,     // json

            // SEO
            'meta_title'      => $data['meta_title'] ?? null,
            'meta_desc'       => $data['meta_desc'] ?? null,
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Product created successfully.');
    }



    public function index(\Illuminate\Http\Request $request)
    {
        $view      = (string) $request->input('view', ''); // '' | 'trash'
        $q         = trim((string) $request->input('q', ''));
        $season    = (string) $request->input('season', '');
        $category  = (string) $request->input('category', '');
        $status    = (string) $request->input('status', '');
        if ($status === 'hidden')  $status = 'draft';

        $sort    = in_array($request->input('sort'), ['name', 'price', 'stock', 'updated_at'], true)
            ? $request->input('sort') : 'updated_at';
        $dir     = $request->input('dir') === 'asc' ? 'asc' : 'desc';
        $perPage = (int) $request->input('perPage', 10);

        $query = $view === 'trash' ? \App\Models\Product::onlyTrashed() : \App\Models\Product::query();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $like = "%{$q}%";
                $w->where('name', 'like', $like)
                    ->orWhere('display_line', 'like', $like)
                    ->orWhere('sku', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('collection', 'like', $like);
            });
        }
        if ($season !== '')   $query->where('collection', $season);
        if ($category !== '') $query->where('category', $category);
        if ($status !== '')   $query->where('status', $status);
        if ($request->input('status') === 'out') $query->where('stock', 0);

        $products   = $query->orderBy($sort, $dir)->paginate($perPage)->withQueryString();
        $trashCount = \App\Models\Product::onlyTrashed()->count();

        // AJAX → return JSON (no partial views)
        if ($request->ajax()) {
            return response()->json([
                'items' => $products->map(function ($p) use ($view) {
                    return [
                        'id'              => $p->id,
                        'name'            => $p->name,
                        'collection'      => $p->collection,
                        'category'        => $p->category,
                        'price'           => (int) $p->price,
                        'stock'           => (int) $p->stock,
                        'status'          => (string) $p->status,
                        'img_main_url'    => $p->img_main ? asset('storage/' . $p->img_main) : null,
                        'updated_humans'  => optional($p->updated_at)->diffForHumans(),
                        'deleted_humans'  => optional($p->deleted_at)->diffForHumans(),
                        'edit_url'        => route('admin.products.edit', $p),
                        'destroy_url'     => route('admin.products.destroy', $p),
                        'status_url'      => route('admin.products.status', $p),
                        'restore_url'     => route('admin.products.restore', $p->id),
                        'force_url'       => route('admin.products.forceDestroy', $p->id),
                    ];
                }),
                'pagination' => [
                    'current_page'  => $products->currentPage(),
                    'last_page'     => $products->lastPage(),
                    'next_page_url' => $products->nextPageUrl(),
                    'prev_page_url' => $products->previousPageUrl(),
                    'per_page'      => $products->perPage(),
                    'total'         => $products->total(),
                ],
                'view' => $view,
            ]);
        }

        return view('admin.products.list', compact('products', 'trashCount', 'view'));
    }



    public function edit(Product $product)
    {
        return view('admin.products.create', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            // Basics
            'name'           => ['required', 'string', 'max:255'],
            'display_line'   => ['nullable', 'string', 'max:255'],
            'pieces'         => ['nullable', 'integer', \Illuminate\Validation\Rule::in([2, 3])],
            'collection'     => ['nullable', 'string', 'max:100'],
            'category'       => ['nullable', 'string', 'max:100'],
            'tags'           => ['nullable', 'string'],
            'slug'           => ['required', 'string', 'max:255', 'unique:products,slug,' . $product->id],

            // Details
            'top_fabric'     => ['nullable', 'string', 'max:255'],
            'bottom_fabric'  => ['nullable', 'string', 'max:255'],
            'material'       => ['nullable', 'string', 'max:255'],
            'embroidery_type' => ['nullable', 'string', 'max:255'],
            'sizes'          => ['nullable', 'array'],
            'sizes.*'        => ['string', 'max:10'],
            'colors'         => ['nullable', 'string'],
            'description'    => ['nullable', 'string'],
            'care'           => ['nullable', 'string'],

            // Attributes
            'weight'         => ['nullable', 'integer', 'min:0'],
            'length'         => ['nullable', 'numeric', 'min:0'],
            'width'          => ['nullable', 'numeric', 'min:0'],

            // Pricing & inventory
            'price'          => ['required', 'integer', 'min:0'],
            'compare_price'  => ['nullable', 'integer', 'min:0'],
            'sku'            => ['nullable', 'string', 'max:100', 'unique:products,sku,' . $product->id],
            'stock'          => ['nullable', 'integer', 'min:0'],

            // Status
            'status'         => ['required', \Illuminate\Validation\Rule::in(['draft', 'active', 'archived'])],

            // Images
            'img_main'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'img_gallery'    => ['nullable', 'array', 'max:3'],
            'img_gallery.*'  => ['image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],

            // SEO
            'meta_title'     => ['nullable', 'string', 'max:255'],
            'meta_desc'      => ['nullable', 'string'],
        ]);

        // Helpers
        $normalizeCommaList = function (?string $value): ?array {
            if (!$value) return null;
            $arr = array_filter(array_map(fn($v) => trim(preg_replace('/\s+/', ' ', $v)), explode(',', $value)));
            $arr = array_values(array_unique($arr));
            return $arr ?: null;
        };

        $tagsArray   = $normalizeCommaList($request->input('tags'));
        $colorsArray = $normalizeCommaList($request->input('colors'));
        $sizesArray  = $request->filled('sizes') ? array_values(array_unique($request->input('sizes'))) : null;

        // Images
        if ($request->hasFile('img_main')) {
            // (optional) delete old image
            if ($product->img_main) \Storage::disk('public')->delete($product->img_main);
            $product->img_main = $request->file('img_main')->store('products/main', 'public');
        }

        if ($request->hasFile('img_gallery')) {
            // (optional) delete old gallery images
            if (is_array($product->img_gallery)) {
                foreach ($product->img_gallery as $old) {
                    \Storage::disk('public')->delete($old);
                }
            }
            $paths = [];
            foreach ($request->file('img_gallery') as $file) {
                $paths[] = $file->store('products/gallery', 'public');
            }
            $product->img_gallery = array_slice($paths, 0, 3);
        }

        // Publish timing
        if ($product->status !== 'active' && $data['status'] === 'active' && empty($product->published_at)) {
            $product->published_at = now();
        }
        if ($data['status'] !== 'active') {
            // optional: unset published_at when leaving active
            // $product->published_at = null;
        }

        // Assign rest
        $product->fill([
            'name'            => $data['name'],
            'display_line'    => $data['display_line'] ?? null,
            'pieces'          => $data['pieces'] ?? null,
            'collection'      => $data['collection'] ?? null,
            'category'        => $data['category'] ?? null,
            'tags'            => $tagsArray,
            'slug'            => $data['slug'],
            'top_fabric'      => $data['top_fabric'] ?? null,
            'bottom_fabric'   => $data['bottom_fabric'] ?? null,
            'material'        => $data['material'] ?? null,
            'embroidery_type' => $data['embroidery_type'] ?? null,
            'sizes'           => $sizesArray,
            'colors'          => $colorsArray,
            'description'     => $data['description'] ?? null,
            'care'            => $data['care'] ?? null,
            'weight'          => $data['weight'] ?? null,
            'length'          => $data['length'] ?? null,
            'width'           => $data['width'] ?? null,
            'price'           => $data['price'],
            'compare_price'   => $data['compare_price'] ?? null,
            'sku'             => $data['sku'] ?? null,
            'stock'           => $data['stock'] ?? 0,
            'status'          => $data['status'],
            'meta_title'      => $data['meta_title'] ?? null,
            'meta_desc'       => $data['meta_desc'] ?? null,
        ])->save();

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        // soft delete (model uses SoftDeletes)
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }


    public function show(\App\Models\Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function restore($id)
    {
        $product = \App\Models\Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return back()->with('success', 'Product restored.');
    }

    public function forceDestroy($id)
    {
        $product = \App\Models\Product::onlyTrashed()->findOrFail($id);

        // delete stored images (optional but recommended)
        if ($product->img_main) \Storage::disk('public')->delete($product->img_main);
        if (is_array($product->img_gallery)) {
            foreach ($product->img_gallery as $path) \Storage::disk('public')->delete($path);
        }

        $product->forceDelete();
        return back()->with('success', 'Product permanently deleted.');
    }







    public function updateStatus(Request $request, \App\Models\Product $product)
    {
        $data = $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(['active', 'draft'])],
        ]);

        if ($product->status !== 'active' && $data['status'] === 'active' && empty($product->published_at)) {
            $product->published_at = now();
        }

        $product->status = $data['status'];
        $product->save();

        return response()->json([
            'ok' => true,
            'status' => $product->status,
            'label' => ucfirst($product->status),
            'updated_at_humans' => optional($product->updated_at)->diffForHumans(),
        ]);
    }



  public function homepage(Request $request)
{
    $tab = $request->input('tab', 'popular'); // default tab

    // Tabs (yahan se hi labels frontend me jayenge)
    $tabs = [
        'popular'    => '✨ Trending Now',
        'new'        => '🆕 Just Arrived',
        'bestseller' => '🔥 Best Sellers',
        'offers'     => '💸 Special Offers',
        'coming'     => '⏳ Coming Soon',
    ];

    // Query logic based on tab
    switch ($tab) {
        case 'new':
            $products = Product::where('status', 'active')
                ->orderByDesc('published_at')
                ->take(6)
                ->get();
            break;

        case 'bestseller':
            // agar "sold_count" column available ho to use karo
            $products = Product::where('status', 'active')
                ->orderByDesc('stock') // TODO: replace with ->orderByDesc('sold_count')
                ->take(6)
                ->get();
            break;

        case 'offers':
            // Sabse ziada discount % wale products
            $products = Product::where('status', 'active')
                ->whereNotNull('compare_price')
                ->whereColumn('compare_price', '>', 'price') // only valid offers
                ->orderByRaw('((CAST(compare_price AS SIGNED) - CAST(price AS SIGNED)) / CAST(compare_price AS SIGNED)) DESC')
                ->take(6)
                ->get();
            break;

        case 'coming':
            $products = Product::where('status', 'draft')
                ->latest()
                ->take(6)
                ->get();
            break;

        case 'popular':
        default:
            $products = Product::where('status', 'active')
                ->inRandomOrder()
                ->take(6)
                ->get();
            break;
    }

    // More to Explore section (random 3 active products)
    $explore = Product::where('status', 'active')
        ->inRandomOrder()
        ->take(3)
        ->get();

    return view('frontend.home', compact('products', 'explore', 'tabs', 'tab'));
}


public function collection(Request $request)
{
    $query = Product::where('status', 'active');

    if ($request->filled('season')) {
        $season = strtolower($request->season);
        $query->whereRaw('LOWER(collection) = ?', [$season]);
    }

    $products = $query
        ->orderByDesc('published_at')
        ->orderByDesc('updated_at')
        ->paginate(8)
        ->withQueryString();

    $explore = Product::where('status', 'active')
        ->inRandomOrder()
        ->take(3)
        ->get();

    return view('frontend.collection', compact('products', 'explore'));
}

public function showcase()
{
    $springProducts = Product::where('collection', 'Spring')
        ->where('status', 'active')
        ->latest()
        ->take(3)
        ->get();

    $collectionProducts = Product::where('status', 'active')
        ->latest()
        ->take(8)
        ->get();

    return view('frontend.index', compact('springProducts', 'collectionProducts'));
}

public function brand()
{
     

    return view('frontend.brand');
}
 

// app/Http/Controllers/ProductController.php
public function category($slug)
{
    // yahan slug = "women" ayega
    $products = \App\Models\Product::where('category', $slug)->get();

    return view('frontend.category', compact('products', 'slug'));
}




}
