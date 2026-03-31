<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoteInventario extends Model
{
    use HasFactory;

    protected $table = 'lotes_inventario';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'datetime',
            'costo_unitario_bs' => 'decimal:2',
            'costo_unitario_origen' => 'decimal:2',
            'tipo_cambio_aplicado' => 'decimal:4',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function compraDetalle(): BelongsTo
    {
        return $this->belongsTo(CompraDetalle::class, 'compra_detalle_id');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function monedaOrigen(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'moneda_origen_id');
    }

    public function estadoLote(): BelongsTo
    {
        return $this->belongsTo(EstadoLote::class, 'estado_lote_id');
    }

    public function celulares(): HasMany
    {
        return $this->hasMany(CelularUnidad::class, 'lote_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'lote_id');
    }

    public function ajustes(): HasMany
    {
        return $this->hasMany(AjusteInventario::class, 'lote_id');
    }
}
