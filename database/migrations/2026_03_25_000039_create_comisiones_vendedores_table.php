<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comisiones_vendedores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_detalle_id')->unique()->constrained('venta_detalles')->cascadeOnDelete();
            $table->foreignId('vendedor_id')->constrained('users');
            $table->foreignId('regla_comision_id')->nullable()->constrained('reglas_comision')->nullOnDelete();
            $table->decimal('ganancia_base_bs', 14, 2);
            $table->decimal('porcentaje_aplicado', 5, 2);
            $table->decimal('monto_comision_bs', 14, 2);
            $table->foreignId('estado_comision_id')->constrained('estados_comision');
            $table->dateTime('fecha_calculo');
            $table->dateTime('fecha_pago')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comisiones_vendedores');
    }
};
