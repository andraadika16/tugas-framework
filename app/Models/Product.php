<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'supplier_id',
        'sku',
        'name',
        'description',
        'purchase_price',
        'selling_price',
        'stock',
        'unit',
        'safety_stock',
        'lead_time_days',
        'image',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock' => 'integer',
        'safety_stock' => 'integer',
        'lead_time_days' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class);
    }

    /**
     * Get stock status indicator:
     * - danger: stock <= 0 or stock <= (safety_stock / 2)
     * - warning: stock <= safety_stock
     * - safe: stock > safety_stock
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0 || $this->stock <= ($this->safety_stock * 0.5)) {
            return 'danger';
        }

        if ($this->stock <= $this->safety_stock) {
            return 'warning';
        }

        return 'safe';
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'danger' => 'Kritis / Habis',
            'warning' => 'Perlu Restock',
            default => 'Aman',
        };
    }

    public function getStockValueAttribute(): float
    {
        return (float) ($this->purchase_price * $this->stock);
    }
}

