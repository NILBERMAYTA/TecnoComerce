<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajustes_inventario', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_ajuste');
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('lote_id')->nullable()->constrained('lotes_inventario')->nullOnDelete();
            $table->foreignId('tipo_ajuste_inventario_id')->constrained('tipos_ajuste_inventario');
            $table->integer('cantidad');
            $table->decimal('costo_unitario_bs', 14, 2)->nullable();
            $table->string('motivo');
            $table->foreignId('autorizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes_inventario');
    }
};
