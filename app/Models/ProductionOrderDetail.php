<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionOrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_order_id',
        'product_id',
        'warehouse_id',
        'quantity_required',
        'quantity_consumed',
    ];

    protected $casts = [
        'quantity_required' => 'decimal:2',
        'quantity_consumed' => 'decimal:2',
    ];

    /**
     * Get the production order that owns the detail.
     */
    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    /**
     * Get the product (input) for the detail.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the warehouse for the detail.
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
}
