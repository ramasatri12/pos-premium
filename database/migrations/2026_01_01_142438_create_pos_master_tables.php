<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->fullText('name');
            $table->timestamps();
        });

        // 2. Customers (Member)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable()->index();
            $table->text('address')->nullable();
            $table->boolean('is_member')->default(false);
            $table->timestamps();
        });

        // 3. Vouchers
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percent']);
            $table->decimal('amount', 15, 2);
            $table->decimal('min_spend', 15, 2)->default(0);
            $table->decimal('max_discount', 15, 2)->nullable();

            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_member_only')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('usage_limit')->default(0);
            $table->integer('used_count')->default(0);
            $table->timestamps();
        });

        // 4. Settings
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('categories');
    }
};