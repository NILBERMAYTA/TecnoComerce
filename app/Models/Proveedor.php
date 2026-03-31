<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function tipoProveedor(): BelongsTo
    {
        return $this->belongsTo(TipoProveedor::class, 'tipo_proveedor_id');
    }

    public function cuentasPorPagar(): HasMany
    {
        return $this->hasMany(CuentaPorPagar::class, 'proveedor_id');
    }

    public function prestamosInventario(): HasMany
    {
        return $this->hasMany(PrestamoInventario::class, 'proveedor_id');
    }
}
