<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('compra_detalle_id')->constrained('compra_detalles');
            $table->foreignId('proveedor_id')->constrained('proveedores');
            $table->dateTime('fecha_ingreso');
            $table->integer('cantidad_inicial');
            $table->integer('cantidad_disponible');
            $table->decimal('costo_unitario_bs', 14, 2);
            $table->foreignId('moneda_origen_id')->constrained('monedas');
            $table->decimal('costo_unitario_origen', 14, 2);
            $table->decimal('tipo_cambio_aplicado', 12, 4);
            $table->foreignId('estado_lote_id')->constrained('estados_lote');
            $table->timestamps();

            $table->index(['producto_id', 'fecha_ingreso']);
            $table->index(['producto_id', 'cantidad_disponible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes_inventario');
    }
};
