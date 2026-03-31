<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PrestamoInventario extends Model
{
    use HasFactory;

    protected $table = 'prestamos_inventario';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_prestamo' => 'datetime',
            'fecha_limite' => 'datetime',
        ];
    }

    public function tipoPrestamo(): BelongsTo
    {
        return $this->belongsTo(TipoPrestamoInventario::class, 'tipo_prestamo_id');
    }

    public function tipoTercero(): BelongsTo
    {
        return $this->belongsTo(TipoTercero::class, 'tipo_tercero_id');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function estadoPrestamo(): BelongsTo
    {
        return $this->belongsTo(EstadoPrestamo::class, 'estado_prestamo_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(PrestamoInventarioDetalle::class, 'prestamo_id');
    }
}
