<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        // Basics
        'name',
        'display_line',
        'pieces',
        'collection',
        'category',
        'tags',
        'slug',

        // Details
        'top_fabric',
        'bottom_fabric',
        'material',
        'embroidery_type',
        'sizes',
        'colors',
        'description',
        'care',

        // Attributes
        'weight',
        'length',
        'width',

        // Pricing & Inventory
        'price',
        'compare_price',
        'sku',
        'stock',

        // Status
        'status',
        'published_at',

        // Media
        'img_main',
        'img_gallery',

        // SEO
        'meta_title',
        'meta_desc',
    ];

    protected $casts = [
        'tags'         => 'array',
        'sizes'        => 'array',
        'colors'       => 'array',
        'img_gallery'  => 'array',
        'published_at' => 'datetime',
        'price'        => 'integer',
        'compare_price'=> 'integer',
        'stock'        => 'integer',
        'pieces'       => 'integer',
        'weight'       => 'integer',
        'length'       => 'decimal:2',
        'width'        => 'decimal:2',
    ];

    /**
     * Scope: only active products.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Check if product is published (active + published_at set).
     */
    public function isPublished(): bool
    {
        return $this->status === 'active' && !empty($this->published_at);
    }
    public function wishlistedBy()
{
    return $this->belongsToMany(\App\Models\User::class, 'wishlists')->withTimestamps();
}

}
