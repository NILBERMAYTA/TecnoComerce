<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_cambio', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('moneda_origen_id')->constrained('monedas');
            $table->foreignId('moneda_destino_id')->constrained('monedas');
            $table->decimal('valor', 12, 4);
            $table->string('observacion')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['fecha', 'moneda_origen_id', 'moneda_destino_id'], 'tipos_cambio_fecha_origen_destino_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_cambio');
    }
};
