<?php

namespace App\Livewire\Users;

use App\Actions\Users\CreateUser;
use App\Actions\Users\ResetUserPassword;
use App\Actions\Users\UpdateUser;
use App\Enums\Role;
use App\Livewire\Forms\UserForm;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen Pengguna')]
class UserIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $role = '';

    #[Url(except: '')]
    public string $status = '';

    public UserForm $form;

    public bool $showForm = false;

    /**
     * Temporary password shown once after creating a user or resetting a password.
     *
     * @var array{name: string, username: string, password: string}|null
     */
    public ?array $issuedCredentials = null;

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'role', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', User::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('update', $user);

        $this->form->resetValidation();
        $this->form->fillFrom($user);
        $this->showForm = true;
    }

    public function save(CreateUser $createUser, UpdateUser $updateUser): void
    {
        $data = $this->form->validate();

        if ($this->form->userId === null) {
            $this->authorize('create', User::class);

            $result = $createUser->handle($data);
            $this->showCredentials($result['user'], $result['password']);
            $message = 'Pengguna berhasil ditambahkan.';
        } else {
            $user = User::findOrFail($this->form->userId);
            $this->authorize('update', $user);

            $updateUser->handle($user, $data);
            $message = 'Data pengguna berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function resetPassword(int $userId, ResetUserPassword $resetUserPassword): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('resetPassword', $user);

        $this->showCredentials($user, $resetUserPassword->handle($user));
    }

    public function toggleActive(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('toggleActive', $user);

        $user->update(['is_active' => ! $user->is_active]);

        $this->dispatch('notify', message: $user->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    public function closeCredentials(): void
    {
        $this->issuedCredentials = null;
    }

    public function render(): View
    {
        $users = User::query()
            ->with('roles')
            ->search($this->search)
            ->when($this->role !== '', fn ($query) => $query->role($this->role))
            ->when($this->status !== '', fn ($query) => $query->where('is_active', $this->status === 'active'))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15);

        return view('livewire.users.user-index', [
            'users' => $users,
            'roleOptions' => Role::options(),
            'assignableRoleOptions' => Role::options(manuallyAssignableOnly: true),
        ]);
    }

    private function showCredentials(User $user, string $password): void
    {
        $this->issuedCredentials = [
            'name' => $user->name,
            'username' => $user->username,
            'password' => $password,
        ];
    }
}
