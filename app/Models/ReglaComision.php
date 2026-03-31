<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReglaComision extends Model
{
    use HasFactory;

    protected $table = 'reglas_comision';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'ganancia_min_bs' => 'decimal:2',
            'ganancia_max_bs' => 'decimal:2',
            'porcentaje' => 'decimal:2',
            'vigencia_desde' => 'date',
            'vigencia_hasta' => 'date',
            'activa' => 'boolean',
        ];
    }

    public function comisiones(): HasMany
    {
        return $this->hasMany(ComisionVendedor::class, 'regla_comision_id');
    }
}
