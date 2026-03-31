<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas_celulares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_detalle_id')->unique()->constrained('venta_detalles')->cascadeOnDelete();
            $table->foreignId('celular_unidad_id')->unique()->constrained('celulares_unidades');
            $table->string('foto_caja_venta')->nullable();
            $table->string('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas_celulares');
    }
};
