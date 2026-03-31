<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aperturas_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas');
            $table->foreignId('usuario_id')->constrained('users');
            $table->dateTime('fecha_apertura');
            $table->decimal('monto_inicial_bs', 14, 2);
            $table->dateTime('fecha_cierre')->nullable();
            $table->decimal('monto_final_sistema_bs', 14, 2)->nullable();
            $table->decimal('monto_final_fisico_bs', 14, 2)->nullable();
            $table->decimal('diferencia_bs', 14, 2)->nullable();
            $table->foreignId('estado_apertura_id')->constrained('estados_apertura_caja');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aperturas_caja');
    }
};
