<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\StockTransaction;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'sku',
        'description',
        'purchase_price',
        'selling_price',
        'image',
        'stock',
        'minimum_stock',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function getCurrentStockAttribute(): int
    {
        $stockIn = $this->stockTransactions()->where('type', 'in')->sum('quantity');
        $stockOut = $this->stockTransactions()->where('type', 'out')->sum('quantity');

        return (int) ($stockIn - $stockOut);
    }

    // Accessor untuk menghitung sisa stok otomatis (Masuk - Keluar)
    public function getStockAttribute()
    {
        $in = $this->stockTransactions()->where('type', 'in')->sum('quantity');
        $out = $this->stockTransactions()->where('type', 'out')->sum('quantity');
        return $in - $out;
    }
}
