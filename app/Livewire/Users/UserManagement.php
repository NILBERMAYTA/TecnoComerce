<?php

namespace App\Livewire\Users;

use App\Models\Role;
use App\Models\User;
use App\Services\MediaStorageService;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public ?int $pendingDeleteId = null;

    public string $search = '';

    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasRole('Super Admin'), 403);
    }

    public function confirmDelete(int $userId): void
    {
        $this->pendingDeleteId = $userId;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deleteUser(MediaStorageService $mediaStorage): void
    {
        $user = User::query()->findOrFail($this->pendingDeleteId);

        if ($user->is(auth()->user())) {
            session()->flash('status', 'No puedes eliminar tu propio usuario desde esta pantalla.');
            $this->dispatch('toast', message: 'No puedes eliminar tu propio usuario desde esta pantalla.', type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $mediaStorage->deleteUserAvatar($user);
        $user->delete();

        session()->flash('status', 'Usuario eliminado correctamente.');
        $this->dispatch('toast', message: 'Usuario eliminado correctamente.', type: 'success');
        $this->pendingDeleteId = null;
    }

    public function render()
    {
        $query = User::query()
            ->with('roles')
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('telefono', 'like', $term)
                        ->orWhere('descripcion', 'like', $term);
                });
            })
            ->orderBy('name');

        $statsQuery = clone $query;

        return view('livewire.users.user-management', [
            'roles' => Role::query()->orderBy('name')->get(),
            'users' => $query->paginate($this->perPage),
            'totalUsers' => (clone $statsQuery)->count(),
            'activeUsers' => (clone $statsQuery)->where('activo', true)->count(),
        ]);
    }
}
