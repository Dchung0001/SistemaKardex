<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_type_id',
        'code',
        'name',
        'description',
        'unit_of_measure',
        'minimum_stock',
        'price',
        'is_active',
    ];

    protected $casts = [
        'minimum_stock' => 'decimal:2',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the product type that owns the product.
     */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }

    /**
     * Get the stock records for the product.
     */
    public function stock(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Get the formulas for the product (if it's a finished product).
     */
    public function formulas(): HasMany
    {
        return $this->hasMany(Formula::class);
    }

    /**
     * Get the formula details where this product is used as input.
     */
    public function formulaDetails(): HasMany
    {
        return $this->hasMany(FormulaDetail::class);
    }

    /**
     * Get the inventory movements for the product.
     */
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    /**
     * Get the production orders for the product.
     */
    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    /**
     * Scope a query to only include input products.
     */
    public function scopeInputs(Builder $query): Builder
    {
        return $query->whereHas('productType', function ($q) {
            $q->where('code', 'INPUT');
        });
    }

    /**
     * Scope a query to only include finished products.
     */
    public function scopeFinishedProducts(Builder $query): Builder
    {
        return $query->whereHas('productType', function ($q) {
            $q->where('code', 'FINISHED');
        });
    }

    /**
     * Get total stock across all warehouses.
     */
    public function getTotalStockAttribute()
    {
        return $this->stock()->sum('quantity');
    }
}
