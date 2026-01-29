<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ProductionOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'formula_id',
        'product_id',
        'quantity_to_produce',
        'target_warehouse_id',
        'status',
        'user_id',
        'production_date',
        'notes',
        'completed_at',
    ];

    protected $casts = [
        'quantity_to_produce' => 'decimal:2',
        'production_date' => 'date',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the formula for the production order.
     */
    public function formula(): BelongsTo
    {
        return $this->belongsTo(Formula::class);
    }

    /**
     * Get the product (finished) for the production order.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the target warehouse for the production order.
     */
    public function targetWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'target_warehouse_id');
    }

    /**
     * Get the user who created the production order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the production order details.
     */
    public function details(): HasMany
    {
        return $this->hasMany(ProductionOrderDetail::class);
    }

    /**
     * Get the inventory movements for the production order.
     */
    public function inventoryMovements(): MorphMany
    {
        return $this->morphMany(InventoryMovement::class, 'reference');
    }

    /**
     * Generate a unique order number.
     */
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $lastOrder = self::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastOrder ? (int) substr($lastOrder->order_number, -4) + 1 : 1;

        return sprintf('PO-%s-%04d', $date, $sequence);
    }

    public function canBeProcessed(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Mark the order as in progress.
     */
    public function markAsInProgress(): void
    {
        $this->status = 'in_progress';
        $this->save();
    }

    /**
     * Mark the order as completed.
     */
    public function markAsCompleted(): void
    {
        $this->status = 'completed';
        $this->completed_at = now();
        $this->save();
    }

    /**
     * Cancel the order.
     */
    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->save();
    }
}
