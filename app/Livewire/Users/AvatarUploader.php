<?php

namespace App\Livewire\Users;

use App\Models\User;
use App\Services\MediaStorageService;
use Livewire\Component;
use Livewire\WithFileUploads;

class AvatarUploader extends Component
{
    use WithFileUploads;

    public User $user;

    public ?string $currentAvatarUrl = null;

    public string $initials = '';

    public $avatar;

    public function mount(User $user): void
    {
        $this->user = $user;
        $this->syncPresentationState();
    }

    public function save(MediaStorageService $mediaStorage): void
    {
        $this->validate([
            'avatar' => ['required', 'image', 'max:' . config('media.max_uploads.user_avatar_kb', 5120)],
        ]);

        $mediaStorage->storeUserAvatar($this->user, $this->avatar);
        $this->user->refresh();
        $this->syncPresentationState();

        $this->reset('avatar');
        $this->dispatch('profile-avatar-updated', avatarUrl: $this->currentAvatarUrl, initials: $this->initials);
        $this->dispatch('toast', message: 'Foto de perfil actualizada correctamente.', type: 'success');
    }

    public function remove(MediaStorageService $mediaStorage): void
    {
        $mediaStorage->deleteUserAvatar($this->user);
        $this->user->refresh();
        $this->syncPresentationState();
        $this->dispatch('profile-avatar-updated', avatarUrl: $this->currentAvatarUrl, initials: $this->initials);
        $this->dispatch('toast', message: 'Foto de perfil eliminada correctamente.', type: 'success');
    }

    protected function syncPresentationState(): void
    {
        $this->currentAvatarUrl = $this->user->foto_perfil_url;
        $this->initials = $this->user->initials();
    }

    public function render()
    {
        return view('livewire.users.avatar-uploader');
    }
}
