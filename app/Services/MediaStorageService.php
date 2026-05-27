<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\ProductoImagen;
use App\Models\User;
use App\Models\UserThemePreference;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MediaStorageService
{
    public function storeUserAvatar(User $user, UploadedFile $file): User
    {
        $disk = config('media.disks.users');
        $directory = trim(config('media.directories.users').'/'.$user->getKey(), '/');
        $previousDisk = $user->foto_perfil_disk;
        $previousPath = $user->foto_perfil;
        $path = $file->store($directory, $disk);

        if ($previousDisk && $previousPath && ($previousDisk !== $disk || $previousPath !== $path)) {
            Storage::disk($previousDisk)->delete($previousPath);
        }

        $user->forceFill([
            'foto_perfil' => $path,
            'foto_perfil_disk' => $disk,
            'foto_perfil_nombre_original' => $file->getClientOriginalName(),
            'foto_perfil_mime_type' => $file->getClientMimeType(),
            'foto_perfil_tamano_bytes' => $file->getSize(),
        ])->save();

        return $user->refresh();
    }

    public function deleteUserAvatar(User $user): void
    {
        if ($user->foto_perfil_disk && $user->foto_perfil) {
            Storage::disk($user->foto_perfil_disk)->delete($user->foto_perfil);
        }

        $user->forceFill([
            'foto_perfil' => null,
            'foto_perfil_disk' => null,
            'foto_perfil_nombre_original' => null,
            'foto_perfil_mime_type' => null,
            'foto_perfil_tamano_bytes' => null,
        ])->save();
    }

    public function storeThemeLogo(UserThemePreference $preference, UploadedFile $file): UserThemePreference
    {
        $disk = config('media.disks.logos');
        $directory = trim(config('media.directories.logos').'/'.$preference->user_id, '/');
        $previousDisk = $preference->logo_disk;
        $previousPath = $preference->logo_path;
        $path = $file->store($directory, $disk);

        if ($previousDisk && $previousPath && ($previousDisk !== $disk || $previousPath !== $path)) {
            Storage::disk($previousDisk)->delete($previousPath);
        }

        $preference->forceFill([
            'logo_path' => $path,
            'logo_disk' => $disk,
            'logo_original_name' => $file->getClientOriginalName(),
            'logo_mime_type' => $file->getClientMimeType(),
            'logo_size_bytes' => $file->getSize(),
        ])->save();

        return $preference->refresh();
    }

    public function deleteThemeLogo(UserThemePreference $preference): void
    {
        if ($preference->logo_disk && $preference->logo_path) {
            Storage::disk($preference->logo_disk)->delete($preference->logo_path);
        }

        $preference->forceFill([
            'logo_path' => null,
            'logo_disk' => null,
            'logo_original_name' => null,
            'logo_mime_type' => null,
            'logo_size_bytes' => null,
        ])->save();
    }

    public function storeProductImage(Producto $producto, UploadedFile $file, bool $principal = false, ?string $descripcion = null): ProductoImagen
    {
        $disk = config('media.disks.products');
        $directory = trim(config('media.directories.products').'/'.$producto->getKey(), '/');
        $path = $file->store($directory, $disk);
        $existingImages = $producto->imagenes();
        $shouldBePrincipal = $principal || ! $existingImages->exists();

        if ($shouldBePrincipal) {
            $existingImages->update(['es_principal' => false]);
        }

        return $existingImages->create([
            'disk' => $disk,
            'ruta_imagen' => $path,
            'nombre_archivo' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'tamano_bytes' => $file->getSize(),
            'extension' => $file->extension(),
            'checksum' => hash_file('sha256', $file->getRealPath()),
            'es_principal' => $shouldBePrincipal,
            'orden' => ((int) $existingImages->max('orden')) + 1,
            'descripcion' => $descripcion,
        ]);
    }

    public function deleteProductImage(ProductoImagen $image): void
    {
        if ($image->disk && $image->ruta_imagen) {
            Storage::disk($image->disk)->delete($image->ruta_imagen);
        }

        $wasPrincipal = $image->es_principal;
        $producto = $image->producto;
        $image->delete();

        if ($wasPrincipal && $producto) {
            $producto->imagenes()->orderBy('orden')->first()?->update(['es_principal' => true]);
        }
    }

    public function resolveUrl(?string $disk, ?string $path, bool $temporary = false): ?string
    {
        if (! $disk || ! $path) {
            return null;
        }

        $filesystem = Storage::disk($disk);

        if ($temporary) {
            try {
                return $filesystem->temporaryUrl($path, now()->addMinutes((int) config('media.temporary_url_expiration', 15)));
            } catch (Throwable) {
            }
        }

        return $filesystem->url($path);
    }

    public function userAvatarUrl(User $user, bool $temporary = false): ?string
    {
        return $this->resolveUrl($user->foto_perfil_disk, $user->foto_perfil, $temporary);
    }

    public function productImageUrl(ProductoImagen $image, bool $temporary = false): ?string
    {
        return $this->resolveUrl($image->disk, $image->ruta_imagen, $temporary);
    }
}
