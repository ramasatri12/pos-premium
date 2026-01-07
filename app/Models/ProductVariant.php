<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasUlids, SoftDeletes;

    protected $fillable = [
        'product_id',
        'name',       // Nullable (kalau produk simple)
        'sku',
        'barcode',
        'unit',       // Pcs, Kg, Box
        'cost_price', // HPP
        'price',      // Harga Jual
        'stock',
        'min_stock'
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'price' => 'decimal:2',
        'stock' => 'decimal:2',
        'min_stock' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }
    
    public function getFullNameAttribute(): string
    {
        return $this->name 
            ? "{$this->product->name} - {$this->name}" 
            : $this->product->name;
    }
}