<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuentas_por_pagar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores');
            $table->foreignId('compra_id')->nullable()->constrained('compras')->nullOnDelete();
            $table->dateTime('fecha_origen');
            $table->decimal('monto_total_bs', 14, 2);
            $table->decimal('saldo_bs', 14, 2);
            $table->date('fecha_vencimiento')->nullable();
            $table->foreignId('estado_cuenta_por_pagar_id')->constrained('estados_cuenta_por_pagar');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuentas_por_pagar');
    }
};
