<?php

namespace App\Models;

use App\Enums\MutationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    protected $fillable = [
        'product_variant_id',
        'user_id',
        'type',
        'amount',
        'current_stock',
        'reference_id', 
        'note'
    ];

    protected $casts = [
        'type' => MutationType::class, 
        'amount' => 'decimal:2',
        'current_stock' => 'decimal:2',
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}