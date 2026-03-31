<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('celulares_unidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('lote_id')->constrained('lotes_inventario');
            $table->string('imei_1')->unique();
            $table->string('imei_2')->nullable()->unique();
            $table->string('numero_serial')->nullable()->unique();
            $table->string('capacidad')->nullable();
            $table->string('color')->nullable();
            $table->foreignId('estado_equipo_id')->constrained('estados_equipo');
            $table->string('foto_caja')->nullable();
            $table->string('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('celulares_unidades');
    }
};
