<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conteos_inventario_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conteo_id')->constrained('conteos_inventario')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('lote_id')->nullable()->constrained('lotes_inventario')->nullOnDelete();
            $table->integer('stock_sistema');
            $table->integer('stock_fisico');
            $table->integer('diferencia');
            $table->string('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conteos_inventario_detalles');
    }
};
