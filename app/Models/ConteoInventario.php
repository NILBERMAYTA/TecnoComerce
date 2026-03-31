<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConteoInventario extends Model
{
    use HasFactory;

    protected $table = 'conteos_inventario';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_conteo' => 'datetime',
        ];
    }

    public function estadoConteo(): BelongsTo
    {
        return $this->belongsTo(EstadoConteoInventario::class, 'estado_conteo_inventario_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(ConteoInventarioDetalle::class, 'conteo_id');
    }
}
