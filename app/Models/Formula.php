<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formula extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'code',
        'name',
        'description',
        'yield_quantity',
        'is_active',
    ];

    protected $casts = [
        'yield_quantity' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the product that owns the formula (finished product).
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the formula details for the formula.
     */
    public function details(): HasMany
    {
        return $this->hasMany(FormulaDetail::class);
    }

    /**
     * Get the production orders for the formula.
     */
    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    /**
     * Calculate required inputs for a given quantity.
     */
    public function calculateRequiredInputs(float $quantity): array
    {
        $required = [];
        
        foreach ($this->details as $detail) {
            $required[] = [
                'product_id' => $detail->product_id,
                'product_name' => $detail->product->name,
                'warehouse_id' => $detail->warehouse_id,
                'warehouse_name' => $detail->warehouse->name,
                'quantity_required' => $detail->quantity_required * $quantity,
                'unit_of_measure' => $detail->product->unit_of_measure,
            ];
        }
        
        return $required;
    }

    /**
     * Validate if there's enough stock to produce a given quantity.
     */
    public function validateStock(float $quantity): array
    {
        $validation = [
            'valid' => true,
            'errors' => [],
            'details' => [],
        ];

        foreach ($this->details as $detail) {
            $requiredQty = $detail->quantity_required * $quantity;
            
            $stock = Stock::where('warehouse_id', $detail->warehouse_id)
                ->where('product_id', $detail->product_id)
                ->first();

            $available = $stock ? $stock->quantity : 0;
            $sufficient = $available >= $requiredQty;

            if (!$sufficient) {
                $validation['valid'] = false;
                $validation['errors'][] = sprintf(
                    'Stock insuficiente de %s en %s. Requerido: %.2f, Disponible: %.2f',
                    $detail->product->name,
                    $detail->warehouse->name,
                    $requiredQty,
                    $available
                );
            }

            $validation['details'][] = [
                'product' => $detail->product->name,
                'warehouse' => $detail->warehouse->name,
                'required' => $requiredQty,
                'available' => $available,
                'sufficient' => $sufficient,
            ];
        }

        return $validation;
    }
}
