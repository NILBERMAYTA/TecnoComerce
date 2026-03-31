<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apertura_caja_id')->constrained('aperturas_caja')->cascadeOnDelete();
            $table->dateTime('fecha_movimiento');
            $table->foreignId('tipo_movimiento_caja_id')->constrained('tipos_movimiento_caja');
            $table->foreignId('categoria_movimiento_caja_id')->constrained('categorias_movimiento_caja');
            $table->string('referencia_tipo')->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->decimal('monto_bs', 14, 2);
            $table->string('descripcion')->nullable();
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_caja');
    }
};
