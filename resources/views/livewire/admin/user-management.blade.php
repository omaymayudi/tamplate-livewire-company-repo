{{-- resources/views/livewire/admin/user-management.blade.php --}}
<div>

    {{-- =========================================================================
    LIST MODE
    ========================================================================= --}}
    @if ($mode === 'list')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-base-content">User Management</h2>
            <p class="text-sm text-base-content/50 mt-0.5">{{ $totalUsers }} total users</p>
        </div>
        <button wire:click="openModal()" class="btn btn-primary btn-sm gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add User
        </button>

    </div>

    {{-- Filter --}}
    <div class="flex flex-wrap gap-3 mb-4">

        {{-- Search --}}
        <div class="relative flex-1 min-w-48">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-base-content/30" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
            </svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search name, email, username..."
                class="input input-bordered input-sm w-full pl-9" />
        </div>

        {{-- Filter Role --}}
        <select wire:model.live="roleFilter" class="select select-bordered select-sm w-36">
            <option value="">All Roles</option>
            @foreach ($roles as $role)
            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
            @endforeach
        </select>

        {{-- Filter Status --}}
        <select wire:model.live="statusFilter" class="select select-bordered select-sm w-36">
            <option value="">All Status</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>

    </div>

    {{-- Table --}}
    <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="border-b border-base-300 bg-base-200/50 text-xs uppercase text-base-content/50">
                        <th class="py-3 px-4">User</th>
                        <th class="py-3 px-4">Username</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Joined</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr class="border-b border-base-200 hover:bg-base-200/40 transition cursor-pointer"
                        wire:click="showDetail('{{ $user->id }}')">

                        {{-- Avatar + Name --}}
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full overflow-hidden shrink-0 border border-base-300">
                                    @if ($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}"
                                        class="w-full h-full object-cover" />
                                    @else
                                    <div class="w-full h-full flex items-center justify-center
                                                            font-bold text-xs text-primary-content"
                                        style="background: oklch(var(--p));">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-base-content">
                                        {{ $user->name }}
                                        @if ($user->id === auth()->id())
                                        <span class="badge badge-xs badge-primary ml-1">You</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-base-content/40">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="py-3 px-4">
                            <span class="font-mono text-xs text-base-content/60">
                                {{ $user->username ?? '—' }}
                            </span>
                        </td>

                        <td class="py-3 px-4">
                            @php $role = $user->roles->first(); @endphp
                            @if ($role)
                            <span class="badge badge-sm {{ match($role->name) {
                                    'admin'      => 'badge-error',
                                    'presdir'    => 'badge-purple',
                                    'manager'    => 'badge-warning',
                                    'purchasing' => 'badge-info',
                                    'finance'    => 'badge-success',
                                    'warehouse'  => 'badge-accent',
                                    'supplier'   => 'badge-ghost',
                                    default      => 'badge-ghost',
                                } }}">{{ ucfirst($role->name) }}</span>
                            @else
                            <span class="text-xs text-base-content/30">No role</span>
                            @endif
                        </td>

                        <td class="py-3 px-4" wire:click.stop>
                            <button wire:click="toggleActive('{{ $user->id }}')" class="badge badge-sm cursor-pointer
                                               {{ $user->is_active ? 'badge-success' : 'badge-error' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>

                        <td class="py-3 px-4 text-xs text-base-content/50">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td class="py-3 px-4" wire:click.stop>
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openModal('{{ $user->id }}')"
                                    class="btn btn-ghost btn-xs btn-square" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button wire:click="resetPassword('{{ $user->id }}')"
                                    wire:confirm="Reset password to 'password'?" class="btn btn-ghost btn-xs btn-square"
                                    title="Reset Password">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>
                                </button>
                                @if ($user->id !== auth()->id())
                                <button wire:click="confirmDelete('{{ $user->id }}')"
                                    class="btn btn-ghost btn-xs btn-square text-error" title="Delete">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12">
                            <div class="flex flex-col items-center gap-2 text-base-content/30">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-sm">No users found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
        <div class="px-4 py-3 border-t border-base-300">{{ $users->links() }}</div>
        @endif
    </div>

    @endif




    {{-- =========================================================================
    MODAL — Create / Edit (1 modal, dikondisikan dengan $modalMode)
    ========================================================================= --}}
    @if ($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeModal()"></div>

        <div class="relative bg-base-100 rounded-2xl shadow-2xl w-full max-w-lg z-10
                        max-h-[90vh] overflow-y-auto">

            {{-- Header --}}
            <div
                class="flex items-center justify-between px-6 py-4 border-b border-base-300 sticky top-0 bg-base-100 z-10">
                <div class="flex items-center gap-3">
                    {{-- Icon beda antara create & edit --}}
                    <div
                        class="w-8 h-8 rounded-lg flex items-center justify-center
                                    {{ $modalMode === 'create' ? 'bg-primary/10 text-primary' : 'bg-warning/10 text-warning' }}">
                        @if ($modalMode === 'create')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-base-content">
                            {{ $modalMode === 'create' ? 'Add New User' : 'Edit User' }}
                        </h3>
                        @if ($modalMode === 'edit')
                        <p class="text-xs text-base-content/40">{{ $form['email'] ?? '' }}</p>
                        @endif
                    </div>
                </div>
                <button wire:click="closeModal()" class="btn btn-ghost btn-sm btn-circle">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-5 space-y-4">

                {{-- ── Avatar Upload ─────────────────────────────── --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-2">
                        Avatar
                        <span class="normal-case font-normal text-base-content/30">(optional · max 1MB)</span>
                    </label>
                    <div class="flex items-center gap-4">
                        {{-- Preview --}}
                        <div class="w-16 h-16 rounded-xl overflow-hidden border-2 border-base-300
                                        shrink-0 bg-base-200 flex items-center justify-center">
                            @if ($avatarFile)
                            <img src="{{ $avatarFile->temporaryUrl() }}" class="w-full h-full object-cover" />
                            @elseif ($modalMode === 'edit' && ($form['current_avatar'] ?? null))
                            <img src="{{ asset('storage/' . $form['current_avatar']) }}"
                                class="w-full h-full object-cover" />
                            @elseif ($modalMode === 'edit' && ($form['name'] ?? null))
                            <div class="w-full h-full flex items-center justify-center
                                                font-bold text-lg text-primary-content"
                                style="background: oklch(var(--p));">
                                {{ strtoupper(substr($form['name'], 0, 2)) }}
                            </div>
                            @else
                            <svg class="w-7 h-7 text-base-content/20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            @endif
                        </div>

                        <div class="flex-1 space-y-1">
                            <input type="file" wire:model="avatarFile" accept="image/*"
                                class="file-input file-input-bordered file-input-sm w-full" />
                            @if ($modalMode === 'edit' && ($form['current_avatar'] ?? null))
                            <p class="text-xs text-base-content/40">Upload new avatar to replace current one</p>
                            @endif
                            @error('avatarFile')
                            <p class="text-error text-xs">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ── Full Name ──────────────────────────────────── --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Full Name <span class="text-error">*</span>
                    </label>
                    <input wire:model="form.name" type="text" placeholder="John Doe" class="input input-bordered input-sm w-full
                                   @error('form.name') input-error @enderror" />
                    @error('form.name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Username + Role ────────────────────────────── --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Username <span class="text-error">*</span>
                        </label>
                        <input wire:model="form.username" type="text" placeholder="johndoe" class="input input-bordered input-sm w-full
                                       @error('form.username') input-error @enderror" />
                        @error('form.username') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Role <span class="text-error">*</span>
                        </label>
                        <select wire:model="form.role" class="select select-bordered select-sm w-full
                                       @error('form.role') select-error @enderror">
                            <option value="">Select...</option>
                            @foreach ($roles as $role)
                            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        @error('form.role') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- ── Email ──────────────────────────────────────── --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Email <span class="text-error">*</span>
                    </label>
                    <input wire:model="form.email" type="email" placeholder="john@example.com" class="input input-bordered input-sm w-full
                                   @error('form.email') input-error @enderror" />
                    @error('form.email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ── Password ───────────────────────────────────── --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            {{ $modalMode === 'create' ? 'Password' : 'New Password' }}
                            @if ($modalMode === 'create') <span class="text-error">*</span> @endif
                            @if ($modalMode === 'edit')
                            <span class="normal-case font-normal text-base-content/30">(optional)</span>
                            @endif
                        </label>
                        <input wire:model="form.password" type="password" placeholder="••••••••" class="input input-bordered input-sm w-full
                                       @error('form.password') input-error @enderror" />
                        @error('form.password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Confirm Password
                        </label>
                        <input wire:model="form.password_confirmation" type="password" placeholder="••••••••"
                            class="input input-bordered input-sm w-full" />
                    </div>
                </div>

                {{-- ── Is Active ──────────────────────────────────── --}}
                <div class="flex items-center justify-between p-3 rounded-xl
                                border border-base-300 bg-base-200/40">
                    <div>
                        <p class="text-sm font-semibold text-base-content">Active User</p>
                        <p class="text-xs text-base-content/40">Users can log in to the system</p>
                    </div>
                    <input type="checkbox" wire:model.boolean="form.is_active"
                        class="toggle toggle-primary toggle-sm" />
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between px-6 py-4
                            border-t border-base-300 sticky bottom-0 bg-base-100">
                <button wire:click="closeModal()" class="btn btn-ghost btn-sm">Cancel</button>
                <button wire:click="{{ $modalMode === 'create' ? 'create' : 'update' }}" wire:loading.attr="disabled"
                    class="btn btn-sm gap-2
                               {{ $modalMode === 'create' ? 'btn-primary' : 'btn-warning' }}">
                    <span wire:loading wire:target="{{ $modalMode === 'create' ? 'create' : 'update' }}"
                        class="loading loading-spinner loading-xs"></span>
                    {{ $modalMode === 'create' ? 'Create User' : 'Save Changes' }}
                </button>
            </div>

        </div>
    </div>
    @endif


    {{-- =========================================================================
    MODAL — Delete Confirm
    ========================================================================= --}}
    @if ($deleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('deleteModal', false)"></div>
        <div class="relative bg-base-100 rounded-2xl shadow-2xl w-full max-w-sm p-6 z-10">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-error" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-base-content">Delete User</h3>
                    <p class="text-sm text-base-content/50 mt-0.5">This action cannot be undone.</p>
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <button wire:click="$set('deleteModal', false)" class="btn btn-ghost btn-sm">Cancel</button>
                <button wire:click="delete" wire:loading.attr="disabled" class="btn btn-error btn-sm">
                    <span wire:loading wire:target="delete" class="loading loading-spinner loading-xs"></span>
                    Delete
                </button>

            </div>
        </div>
    </div>
    @endif
    <script>
        document.addEventListener('livewire:init', () => {
        Livewire.on('toast', (event) => {
            console.log('Toast event received:', event);
        });
    });
    </script>
</div>