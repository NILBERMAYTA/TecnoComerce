<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venta_detalle_lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_detalle_id')->constrained('venta_detalles')->cascadeOnDelete();
            $table->foreignId('lote_id')->constrained('lotes_inventario');
            $table->integer('cantidad');
            $table->decimal('costo_unitario_bs', 14, 2);
            $table->decimal('costo_total_bs', 14, 2);
            $table->timestamps();

            $table->unique(['venta_detalle_id', 'lote_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venta_detalle_lotes');
    }
};
