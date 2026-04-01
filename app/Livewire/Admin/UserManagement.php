<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Title('User Management')]
#[Layout('layouts.app')]
class UserManagement extends Component
{
    use WithPagination, WithFileUploads;

    // ── Page mode ─────────────────────────────────────────────────────────────
    public string $mode = 'list';           // list | detail
    public ?User $selectedUser = null;

    // ── Filters ───────────────────────────────────────────────────────────────
    public string $search     = '';
    public string $roleFilter = '';
    public string $statusFilter = '';

    // ── Modal state ───────────────────────────────────────────────────────────
    public bool    $showModal = false;
    public string  $modalMode = 'create';   // create | edit
    public ?string $editId    = null;

    // ── Unified form for create & edit ────────────────────────────────────────
    public array $form = [
        'name'                  => '',
        'username'              => '',
        'email'                 => '',
        'role'                  => '',
        'password'              => '',
        'password_confirmation' => '',
        'is_active'             => true,
        'current_avatar'        => null,    // edit mode only — stores existing avatar path
    ];

    public $avatarFile = null;

    // ── Delete ────────────────────────────────────────────────────────────────
    public bool    $deleteModal = false;
    public ?string $deleteId    = null;

    // ─────────────────────────────────────────────────────────────────────────

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }
    // ── Open modal (no $id = create, with $id = edit) ─────────────────────────
    public function openModal(?string $id = null): void
    {
        $this->resetValidation();
        $this->avatarFile = null;

        if ($id) {
            $user            = User::with('roles')->findOrFail($id);
            $this->modalMode = 'edit';
            $this->editId    = $id;
            $this->form      = [
                'name'                  => $user->name,
                'username'              => $user->username ?? '',
                'email'                 => $user->email,
                'role'                  => $user->roles->first()?->name ?? '',
                'password'              => '',
                'password_confirmation' => '',
                'is_active'             => $user->is_active,
                'current_avatar'        => $user->avatar,
                'is_active'             => (bool) $user->is_active,
            ];
        } else {
            $this->modalMode = 'create';
            $this->editId    = null;
            $this->form      = [
                'name'                  => '',
                'username'              => '',
                'email'                 => '',
                'role'                  => '',
                'password'              => '',
                'password_confirmation' => '',
                'is_active'             => true,
                'current_avatar'        => null,
            ];
        }

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal  = false;
        $this->avatarFile = null;
        $this->resetValidation();
    }

    // ── Validation rules ──────────────────────────────────────────────────────
    protected function rules(): array
    {
        $uniqueEmail    = 'unique:users,email';
        $uniqueUsername = 'unique:users,username';
        $passwordRule   = 'required|min:8|confirmed';

        if ($this->modalMode === 'edit' && $this->editId) {
            $uniqueEmail    .= ',' . $this->editId;
            $uniqueUsername .= ',' . $this->editId;
            $passwordRule    = 'nullable|min:8|confirmed';
        }

        return [
            'form.name'      => 'required|string|max:255',
            'form.username'  => "required|string|max:255|{$uniqueUsername}",
            'form.email'     => "required|email|{$uniqueEmail}",
            'form.role'      => 'required|string',
            'form.password'  => $passwordRule,
            'form.is_active' => 'boolean',
            'avatarFile'     => 'nullable|image|max:1024',
        ];
    }

    protected function messages(): array
    {
        return [
            'form.name.required'      => 'Name is required.',
            'form.username.required'  => 'Username is required.',
            'form.username.unique'    => 'Username is already taken.',
            'form.email.required'     => 'Email is required.',
            'form.email.unique'       => 'Email is already registered.',
            'form.role.required'      => 'Please select a role.',
            'form.password.required'  => 'Password is required.',
            'form.password.min'       => 'Password must be at least 8 characters.',
            'form.password.confirmed' => 'Password confirmation does not match.',
            'avatarFile.image'        => 'File must be an image.',
            'avatarFile.max'          => 'Image size must not exceed 1MB.',
        ];
    }

    // ── Create ────────────────────────────────────────────────────────────────
    public function create(): void
    {
        $this->validate();

        $avatarPath = $this->avatarFile
            ? $this->avatarFile->store('avatars', 'public')
            : null;

        $user = User::create([
            'name'      => $this->form['name'],
            'username'  => $this->form['username'],
            'email'     => $this->form['email'],
            'password'  => Hash::make($this->form['password']),
            'is_active' => $this->form['is_active'],
            'avatar'    => $avatarPath,
        ]);

        $user->syncRoles([$this->form['role']]);

        $this->closeModal();
        $this->resetPage();
        $this->dispatch('toast', message: 'User created successfully.', type: 'success');
    }

    // ── Update ────────────────────────────────────────────────────────────────
    public function update(): void
    {
        $this->validate();

        $user = User::findOrFail($this->editId);

        // If new avatar uploaded, delete the old one
        $avatarPath = $user->avatar;
        if ($this->avatarFile) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $this->avatarFile->store('avatars', 'public');
        }

        $data = [
            'name'      => $this->form['name'],
            'username'  => $this->form['username'],
            'email'     => $this->form['email'],
            'is_active' => $this->form['is_active'],
            'avatar'    => $avatarPath,
        ];

        if (!empty($this->form['password'])) {
            $data['password'] = Hash::make($this->form['password']);
        }

        $user->update($data);
        $user->syncRoles([$this->form['role']]);

        // Refresh selectedUser if currently on detail page
        if ($this->mode === 'detail' && $this->selectedUser?->id === $this->editId) {
            $this->selectedUser = $user->fresh('roles');
        }

        $this->closeModal();
        $this->dispatch('toast', message: 'User updated successfully.', type: 'success');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────
    public function showDetail(string $id): void
    {
        $this->selectedUser = User::with('roles')->findOrFail($id);
        $this->mode         = 'detail';
    }

    public function backToList(): void
    {
        $this->mode         = 'list';
        $this->selectedUser = null;
    }

    public function toggleActive(string $id): void
    {
        $user            = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        $label = $user->is_active ? 'activated' : 'deactivated';
        $this->dispatch('toast', message: "User {$label}.", type: 'info');
    }

    public function resetPassword(string $id): void
    {
        User::findOrFail($id)->update(['password' => Hash::make('password')]);
        $this->dispatch('toast', message: 'Password has been reset to "password".', type: 'warning');
    }

    public function confirmDelete(string $id): void
    {
        $this->deleteId    = $id;
        $this->deleteModal = true;
    }

    public function delete(): void
    {
        $user = User::findOrFail($this->deleteId);

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        $this->deleteModal = false;
        $this->deleteId    = null;

        if ($this->mode === 'detail') {
            $this->backToList();
        }

        $this->dispatch('toast', message: 'User deleted successfully.', type: 'error');
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        $users = User::with('roles')
            ->when($this->search, fn($q) =>
                $q->where(fn($q) =>
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('username', 'like', "%{$this->search}%")
                ))
            ->when($this->roleFilter, fn($q) =>
                $q->whereHas('roles', fn($q) => $q->where('name', $this->roleFilter))
            )
            ->when($this->statusFilter !== '', fn($q) =>
            $q->where('is_active', (bool) $this->statusFilter)
)
            ->latest()
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users'      => $users,
            'roles'      => Role::all(),
            'totalUsers' => User::count(),
        ]);
    }
}