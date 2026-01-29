<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('restrict');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->enum('movement_type', ['entry', 'exit']); // Entrada o Salida
            $table->enum('movement_reason', ['production', 'purchase', 'adjustment', 'transfer', 'return']); // Motivo
            $table->decimal('quantity', 12, 2);
            $table->decimal('previous_stock', 12, 2);
            $table->decimal('new_stock', 12, 2);
            $table->string('reference_type')->nullable(); // ProductionOrder, PurchaseOrder, etc.
            $table->unsignedBigInteger('reference_id')->nullable(); // ID del documento de referencia
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Usuario que realizó el movimiento
            $table->timestamp('movement_date');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Índices para búsquedas rápidas
            $table->index(['warehouse_id', 'product_id', 'movement_date']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
