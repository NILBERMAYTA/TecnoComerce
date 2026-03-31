<?php

namespace App\Livewire\Users;

use App\Models\Role;
use App\Models\User;
use App\Services\MediaStorageService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditUser extends Component
{
    use WithFileUploads;

    public User $user;

    public string $name = '';

    public string $email = '';

    public string $telefono = '';

    public string $descripcion = '';

    public string $role = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $activo = true;

    public $avatar;

    public function mount(User $user): void
    {
        abort_unless(auth()->user()?->hasRole('Super Admin'), 403);

        $this->user = $user->load('roles');
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->telefono = $this->user->telefono ?? '';
        $this->descripcion = $this->user->descripcion ?? '';
        $this->role = (string) $this->user->getRoleNames()->first();
        $this->activo = (bool) $this->user->activo;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user->id)],
            'telefono' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')],
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
            'activo' => ['required', 'boolean'],
            'avatar' => ['nullable', 'image', 'max:' . config('media.max_uploads.user_avatar_kb', 5120)],
        ];
    }

    public function save(MediaStorageService $mediaStorage): void
    {
        $validated = $this->validate();

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?: null,
            'descripcion' => $validated['descripcion'] ?: null,
            'activo' => $validated['activo'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $this->user->update($payload);
        $this->user->syncRoles([$validated['role']]);

        if ($this->avatar) {
            $mediaStorage->storeUserAvatar($this->user, $this->avatar);
            $this->reset('avatar');
            $this->user->refresh();
        }

        session()->flash('status', 'Usuario actualizado correctamente.');

        $this->redirectRoute('usuarios.index', navigate: true);
    }

    public function removeAvatar(MediaStorageService $mediaStorage): void
    {
        $mediaStorage->deleteUserAvatar($this->user);
        $this->user->refresh();
        session()->flash('status', 'Avatar eliminado correctamente.');
    }

    public function render()
    {
        return view('livewire.users.edit-user', [
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }
}
