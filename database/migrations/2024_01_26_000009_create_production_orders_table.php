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
        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->foreignId('formula_id')->constrained('formulas')->onDelete('restrict');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict'); // Producto terminado
            $table->decimal('quantity_to_produce', 10, 2);
            $table->foreignId('target_warehouse_id')->constrained('warehouses')->onDelete('restrict'); // Almacén destino del producto terminado
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Usuario que creó la orden
            $table->date('production_date');
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_orders');
    }
};
