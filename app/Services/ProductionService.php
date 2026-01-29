<?php

namespace App\Services;

use App\Models\ProductionOrder;
use App\Models\ProductionOrderDetail;
use Illuminate\Support\Facades\DB;
use Exception;

class ProductionService
{
    public function __construct(
        protected readonly InventoryService $inventoryService
    ) {}

    /**
     * Start production: Validate stock and mark as in progress.
     */
    public function startProduction(ProductionOrder $productionOrder): ProductionOrder
    {
        if ($productionOrder->status !== 'pending') {
            throw new Exception("Solo se pueden iniciar órdenes pendientes.");
        }

        return DB::transaction(function () use ($productionOrder) {
            // Validate Stock first
            foreach ($productionOrder->formula->details as $detail) {
                $requiredQty = (float)$detail->quantity_required * (float)$productionOrder->quantity_to_produce;
                
                if (!$this->inventoryService->hasEnoughStock($detail->warehouse_id, $detail->product_id, $requiredQty)) {
                    throw new Exception("Stock insuficiente del insumo {$detail->product->name} en el almacén {$detail->warehouse->name}.");
                }

                ProductionOrderDetail::create([
                    'production_order_id' => $productionOrder->id,
                    'product_id' => $detail->product_id,
                    'warehouse_id' => $detail->warehouse_id,
                    'quantity_required' => $requiredQty,
                ]);
            }

            $productionOrder->markAsInProgress();
            return $productionOrder;
        });
    }

    /**
     * Complete production: Deduct inputs and add finished product.
     */
    public function completeProduction(ProductionOrder $productionOrder): ProductionOrder
    {
        if ($productionOrder->status !== 'in_progress') {
            throw new Exception("Solo se pueden completar órdenes en proceso.");
        }

        return DB::transaction(function () use ($productionOrder) {
            // 2. Descontar Insumos y registrar Salidas
            foreach ($productionOrder->details as $detail) {
                $this->inventoryService->registerMovement([
                    'warehouse_id' => $detail->warehouse_id,
                    'product_id' => $detail->product_id,
                    'movement_type' => 'exit',
                    'movement_reason' => 'production',
                    'quantity' => (float)$detail->quantity_required,
                    'reference_type' => ProductionOrder::class,
                    'reference_id' => $productionOrder->id,
                    'user_id' => $productionOrder->user_id,
                    'movement_date' => now(),
                    'notes' => "Consumo de insumo para producción: {$productionOrder->order_number}",
                ]);

                $detail->quantity_consumed = $detail->quantity_required;
                $detail->save();
            }

            // 3. Registrar Entrada del Producto Terminado
            $this->inventoryService->registerMovement([
                'warehouse_id' => $productionOrder->target_warehouse_id,
                'product_id' => $productionOrder->product_id,
                'movement_type' => 'entry',
                'movement_reason' => 'production',
                'quantity' => (float)$productionOrder->quantity_to_produce,
                'reference_type' => ProductionOrder::class,
                'reference_id' => $productionOrder->id,
                'user_id' => $productionOrder->user_id,
                'movement_date' => now(),
                'notes' => "Ingreso de producto terminado: {$productionOrder->order_number}",
            ]);

            $productionOrder->markAsCompleted();
            return $productionOrder;
        });
    }

    /**
     * Process a production order: Legacy method for direct transition if needed.
     */
    public function processProduction(ProductionOrder $productionOrder): ProductionOrder
    {
        $this->startProduction($productionOrder);
        return $this->completeProduction($productionOrder);
    }
}
