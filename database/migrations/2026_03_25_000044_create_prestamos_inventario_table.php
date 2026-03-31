<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_prestamo_id')->constrained('tipos_prestamo_inventario');
            $table->foreignId('tipo_tercero_id')->constrained('tipos_tercero');
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->string('nombre_tercero')->nullable();
            $table->dateTime('fecha_prestamo');
            $table->dateTime('fecha_limite')->nullable();
            $table->foreignId('estado_prestamo_id')->constrained('estados_prestamo');
            $table->text('observacion')->nullable();
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos_inventario');
    }
};
