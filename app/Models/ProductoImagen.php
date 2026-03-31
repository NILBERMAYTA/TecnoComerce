<?php

namespace App\Models;

use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoImagen extends Model
{
    use HasFactory;

    protected $table = 'productos_imagenes';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'es_principal' => 'boolean',
            'tamano_bytes' => 'integer',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function getUrlAttribute(): ?string
    {
        return app(MediaStorageService::class)->productImageUrl($this);
    }
}
