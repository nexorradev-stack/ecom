<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Basics
            $table->string('name');
            $table->string('display_line')->nullable();
            // From select: "2 Piece" / "3 Piece" → store as count
            $table->unsignedTinyInteger('pieces')->nullable(); // e.g. 2 or 3

            $table->string('collection')->nullable(); // e.g. Summer / Spring / Winter
            $table->string('category')->nullable();   // e.g. Womens / Unstitched / Ready to Wear

            // Comma input on UI — store as JSON array for flexibility
            $table->json('tags')->nullable();

            $table->string('slug')->unique();

            // Details shown on product page
            $table->string('top_fabric')->nullable();
            $table->string('bottom_fabric')->nullable();
            $table->string('material')->nullable();
            $table->string('embroidery_type')->nullable();

            // Multiple select on UI — store as JSON array
            $table->json('sizes')->nullable();  // e.g. ["S","M","L"]
            // Comma input on UI — store as JSON array
            $table->json('colors')->nullable(); // e.g. ["Maroon","Beige"]

            $table->text('description')->nullable();
            $table->text('care')->nullable();

            // Physical attributes
            $table->unsignedInteger('weight')->nullable();           // grams
            $table->decimal('length', 8, 2)->nullable();             // cm
            $table->decimal('width', 8, 2)->nullable();              // cm

            // Pricing & inventory
            $table->unsignedInteger('price')->default(0);            // PKR (whole)
            $table->unsignedInteger('compare_price')->nullable();    // PKR (whole)
            $table->string('sku')->nullable()->unique();
            $table->unsignedInteger('stock')->default(0);

            // Status & publishing
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();

            // Media
            $table->string('img_main')->nullable(); // path to main image
            $table->json('img_gallery')->nullable(); // up to 3 images (paths)

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_desc')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Helpful indexes
            $table->index(['status', 'published_at']);
            $table->index('category');
            $table->index('collection');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
