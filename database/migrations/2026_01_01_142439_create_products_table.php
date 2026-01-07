<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->ulid('id')->primary(); 
            
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            
            $table->string('name'); 
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            
            $table->boolean('has_variant')->default(false);
            
            $table->softDeletes();
            $table->timestamps();

            $table->fullText('name');
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->ulid('id')->primary();
            
            $table->foreignUlid('product_id')->constrained('products')->cascadeOnDelete();
            
            $table->string('name')->nullable();
            $table->string('sku', 50)->unique();
            $table->string('barcode', 50)->nullable(); 
            
            $table->string('unit', 20)->default('Pcs');
            
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->decimal('price', 15, 2)->default(0); 

            $table->decimal('stock', 15, 2)->default(0); 
            $table->decimal('min_stock', 15, 2)->default(5); 
            
            $table->timestamps();
            $table->softDeletes();

            // [PERFORMANCE INDEXING]
            $table->index(['barcode', 'deleted_at']); 
            $table->index(['product_id', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
    }
};