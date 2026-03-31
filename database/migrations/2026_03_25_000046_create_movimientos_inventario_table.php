<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_movimiento');
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('lote_id')->nullable()->constrained('lotes_inventario')->nullOnDelete();
            $table->foreignId('tipo_movimiento_inventario_id')->constrained('tipos_movimiento_inventario');
            $table->integer('cantidad');
            $table->string('referencia_tipo')->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->string('observacion')->nullable();
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();

            $table->index('producto_id');
            $table->index('lote_id');
            $table->index('fecha_movimiento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
