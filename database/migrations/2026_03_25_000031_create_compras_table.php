<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores');
            $table->dateTime('fecha_compra');
            $table->string('nro_documento')->nullable();
            $table->foreignId('moneda_id')->constrained('monedas');
            $table->foreignId('tipo_cambio_id')->nullable()->constrained('tipos_cambio')->nullOnDelete();
            $table->decimal('subtotal_original', 14, 2)->default(0);
            $table->decimal('subtotal_bs', 14, 2)->default(0);
            $table->decimal('descuento_bs', 14, 2)->default(0);
            $table->decimal('total_bs', 14, 2)->default(0);
            $table->foreignId('estado_compra_id')->constrained('estados_compra');
            $table->text('observacion')->nullable();
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
