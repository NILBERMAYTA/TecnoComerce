<?php

namespace App\Livewire\Users;

use App\Models\Role;
use App\Models\User;
use App\Services\MediaStorageService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateUser extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $telefono = '';

    public string $descripcion = '';

    public string $role = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $activo = true;

    public $avatar;

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasRole('Super Admin'), 403);

        $this->role = (string) Role::query()->orderBy('name')->value('name');
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'telefono' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'activo' => ['required', 'boolean'],
            'avatar' => ['nullable', 'image', 'max:' . config('media.max_uploads.user_avatar_kb', 5120)],
        ];
    }

    public function save(MediaStorageService $mediaStorage): void
    {
        $validated = $this->validate();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?: null,
            'descripcion' => $validated['descripcion'] ?: null,
            'activo' => $validated['activo'],
            'password' => $validated['password'],
        ]);

        $user->assignRole($validated['role']);

        if ($this->avatar) {
            $mediaStorage->storeUserAvatar($user, $this->avatar);
        }

        session()->flash('status', 'Usuario creado correctamente.');

        $this->redirectRoute('usuarios.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.users.create-user', [
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }
}
