<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Transactions Header
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            
            $table->decimal('total_amount', 15, 2);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            
            $table->decimal('cash_amount', 15, 2)->nullable();
            $table->decimal('change_amount', 15, 2)->nullable();
            $table->enum('payment_method', ['cash', 'qris', 'transfer']);
            
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->text('note')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index performa laporan
            $table->index(['status', 'created_at']);
        });

        // 2. Transaction Details
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            
            $table->foreignUuid('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            
            $table->string('product_name'); 
            $table->string('product_sku');
            $table->decimal('cost_price', 15, 2); 
            $table->decimal('price', 15, 2);
            
            $table->decimal('qty', 10, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });


        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('product_variant_id')->constrained('product_variants');
            $table->foreignId('user_id')->constrained();
            
            $table->enum('type', ['in', 'out', 'adjustment_plus', 'adjustment_minus']);
            $table->decimal('amount', 10, 2);
            $table->decimal('current_stock', 10, 2); // Saldo stok setelah mutasi
            
            $table->string('reference_id')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['product_variant_id', 'created_at']);
        });


        Schema::create('voucher_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained();
            $table->foreignId('transaction_id')->constrained();
            $table->foreignId('customer_id')->nullable()->constrained();
            $table->decimal('discount_value', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_usages');
        Schema::dropIfExists('stock_mutations');
        Schema::dropIfExists('transaction_details');
        Schema::dropIfExists('transactions');
    }
};