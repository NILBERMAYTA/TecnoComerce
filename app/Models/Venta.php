<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_venta' => 'datetime',
            'subtotal_bs' => 'decimal:2',
            'descuento_bs' => 'decimal:2',
            'total_bs' => 'decimal:2',
            'costo_total_bs' => 'decimal:2',
            'ganancia_total_bs' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    public function creadaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creada_por');
    }

    public function estadoVenta(): BelongsTo
    {
        return $this->belongsTo(EstadoVenta::class, 'estado_venta_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(VentaDetalle::class, 'venta_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(VentaPago::class, 'venta_id');
    }
}
