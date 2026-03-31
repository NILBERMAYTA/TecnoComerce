<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_venta');
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->foreignId('vendedor_id')->constrained('users');
            $table->decimal('subtotal_bs', 14, 2)->default(0);
            $table->decimal('descuento_bs', 14, 2)->default(0);
            $table->decimal('total_bs', 14, 2)->default(0);
            $table->decimal('costo_total_bs', 14, 2)->default(0);
            $table->decimal('ganancia_total_bs', 14, 2)->default(0);
            $table->foreignId('estado_venta_id')->constrained('estados_venta');
            $table->text('observacion')->nullable();
            $table->foreignId('creada_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
