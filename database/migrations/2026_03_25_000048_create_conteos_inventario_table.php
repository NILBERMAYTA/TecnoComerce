<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conteos_inventario', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_conteo');
            $table->string('nombre');
            $table->foreignId('estado_conteo_inventario_id')->constrained('estados_conteo_inventario');
            $table->text('observacion')->nullable();
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conteos_inventario');
    }
};
