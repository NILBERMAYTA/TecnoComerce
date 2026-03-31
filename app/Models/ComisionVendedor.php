<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComisionVendedor extends Model
{
    use HasFactory;

    protected $table = 'comisiones_vendedores';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'ganancia_base_bs' => 'decimal:2',
            'porcentaje_aplicado' => 'decimal:2',
            'monto_comision_bs' => 'decimal:2',
            'fecha_calculo' => 'datetime',
            'fecha_pago' => 'datetime',
        ];
    }

    public function ventaDetalle(): BelongsTo
    {
        return $this->belongsTo(VentaDetalle::class, 'venta_detalle_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    public function reglaComision(): BelongsTo
    {
        return $this->belongsTo(ReglaComision::class, 'regla_comision_id');
    }

    public function estadoComision(): BelongsTo
    {
        return $this->belongsTo(EstadoComision::class, 'estado_comision_id');
    }
}
