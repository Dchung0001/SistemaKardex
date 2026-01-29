<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Register a movement and update stock.
     */
    public function registerMovement(array $data): InventoryMovement
    {
        return DB::transaction(function () use ($data) {
            $stock = Stock::where('warehouse_id', $data['warehouse_id'])
                ->where('product_id', $data['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$stock) {
                $stock = Stock::create([
                    'warehouse_id' => $data['warehouse_id'],
                    'product_id' => $data['product_id'],
                    'quantity' => 0,
                ]);
            }

            $data['previous_stock'] = $stock->quantity;
            
            if ($data['movement_type'] === 'entry') {
                $stock->quantity += $data['quantity'];
            } else {
                $stock->quantity -= $data['quantity'];
            }

            $stock->last_movement_date = now();
            $stock->save();

            $data['new_stock'] = $stock->quantity;
            
            return InventoryMovement::create($data);
        });
    }

    /**
     * Check if product has enough stock in a warehouse.
     */
    public function hasEnoughStock(int $warehouseId, int $productId, float $requiredQuantity): bool
    {
        $stock = Stock::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->first();

        return $stock && (float)$stock->quantity >= $requiredQuantity;
    }

    /**
     * Get stock for a product across all warehouses.
     */
    public function getProductTotalStock(int $productId): float
    {
        return (float) Stock::where('product_id', $productId)->sum('quantity');
    }

    /**
     * Register a transfer between two warehouses.
     */
    public function registerTransfer(array $data): array
    {
        return DB::transaction(function () use ($data) {
            // 1. Register Exit from source
            $sourceMovement = $this->registerMovement([
                'warehouse_id' => $data['source_warehouse_id'],
                'product_id' => $data['product_id'],
                'movement_type' => 'exit',
                'movement_reason' => 'transfer',
                'quantity' => $data['quantity'],
                'user_id' => $data['user_id'],
                'movement_date' => now(),
                'notes' => "Transferencia a: " . Warehouse::find($data['target_warehouse_id'])->name . ". " . ($data['notes'] ?? ''),
            ]);

            // 2. Register Entry to target
            $targetMovement = $this->registerMovement([
                'warehouse_id' => $data['target_warehouse_id'],
                'product_id' => $data['product_id'],
                'movement_type' => 'entry',
                'movement_reason' => 'transfer',
                'quantity' => $data['quantity'],
                'user_id' => $data['user_id'],
                'movement_date' => now(),
                'notes' => "Transferencia desde: " . Warehouse::find($data['source_warehouse_id'])->name . ". " . ($data['notes'] ?? ''),
            ]);

            return [
                'source' => $sourceMovement,
                'target' => $targetMovement
            ];
        });
    }
}
