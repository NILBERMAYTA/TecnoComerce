<?php

namespace App\Models;

use App\Services\MediaStorageService;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'telefono',
    'foto_perfil',
    'foto_perfil_disk',
    'foto_perfil_nombre_original',
    'foto_perfil_mime_type',
    'foto_perfil_tamano_bytes',
    'descripcion',
    'activo',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'activo' => 'boolean',
            'foto_perfil_tamano_bytes' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function getFotoPerfilUrlAttribute(): ?string
    {
        return app(MediaStorageService::class)->userAvatarUrl($this);
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'vendedor_id');
    }

    public function comisionesVendedor(): HasMany
    {
        return $this->hasMany(ComisionVendedor::class, 'vendedor_id');
    }

    public function auditoriaEventos(): HasMany
    {
        return $this->hasMany(AuditoriaEvento::class, 'usuario_id');
    }

    public function themePreference(): HasOne
    {
        return $this->hasOne(UserThemePreference::class);
    }
}
