<div>

    {{-- ── Header ─────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-base-content">Department</h2>
            <p class="text-sm text-base-content/50 mt-0.5">{{ $total }} total department</p>
        </div>
        <button wire:click="openModal()" class="btn btn-primary btn-sm gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add new department
        </button>
    </div>

    {{-- ── Filter ───────────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap gap-3 mb-4">
        <div class="relative flex-1 min-w-48">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-base-content/30" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
            </svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search for a code or name..."
                class="input input-bordered input-sm w-full pl-9" />
        </div>
        <select wire:model.live="statusFilter" class="select select-bordered select-sm w-36">
            <option value="">All Status</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    {{-- ── Table ───────────────────────────────────────────────────────────── --}}
    <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="border-b border-base-300 bg-base-200/50 text-xs uppercase text-base-content/50">
                        <th class="py-3 px-4">Kode</th>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $dept)
                    <tr class="border-b border-base-200 hover:bg-base-200/40 transition">

                        {{-- Kode --}}
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-sm text-primary">
                                {{ $dept->code }}
                            </span>
                        </td>

                        {{-- Nama --}}
                        <td class="py-3 px-4">
                            <p class="font-semibold text-sm text-base-content">{{ $dept->name }}</p>
                        </td>

                        {{-- Deskripsi --}}
                        <td class="py-3 px-4">
                            <p class="text-xs text-base-content/50 max-w-xs truncate">
                                {{ $dept->description ?? '—' }}
                            </p>
                        </td>

                        {{-- Status --}}
                        <td class="py-3 px-4">
                            <button wire:click="toggleActive('{{ $dept->id }}')" class="badge badge-sm cursor-pointer
                                           {{ $dept->is_active ? 'badge-success' : 'badge-error' }}">
                                {{ $dept->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>

                        {{-- Actions --}}
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openModal('{{ $dept->id }}')"
                                    class="btn btn-ghost btn-xs btn-square" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button wire:click="confirmDelete('{{ $dept->id }}')"
                                    class="btn btn-ghost btn-xs btn-square text-error" title="Hapus">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12">
                            <div class="flex flex-col items-center gap-2 text-base-content/30">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <p class="text-sm">No department found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($departments->hasPages())
        <div class="px-4 py-3 border-t border-base-300">{{ $departments->links() }}</div>
        @endif
    </div>

    {{-- ── Modal Create / Edit ─────────────────────────────────────────────── --}}
    @if ($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeModal()"></div>

        <div class="relative bg-base-100 rounded-2xl shadow-2xl w-full max-w-md z-10">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-base-300">
                <div class="flex items-center gap-3">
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
                    <h3 class="text-sm font-black text-base-content">
                        {{ $modalMode === 'create' ? 'Add New Department' : 'Edit Department' }}
                    </h3>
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

                {{-- Kode --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Code <span class="text-error">*</span>
                        <span class="normal-case font-normal text-base-content/30">(max 10 uppercase letters)</span>
                    </label>
                    <input wire:model="form.code" type="text" maxlength="10"
                        oninput="this.value = this.value.toUpperCase()" placeholder="PRC" class="input input-bordered input-sm w-full font-mono tracking-widest uppercase
                                   @error('form.code') input-error @enderror" />
                    @error('form.code') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Department Name <span class="text-error">*</span>
                    </label>
                    <input wire:model="form.name" type="text" placeholder="Purchasing"
                        class="input input-bordered input-sm w-full @error('form.name') input-error @enderror" />
                    @error('form.name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Description
                    </label>
                    <textarea wire:model="form.description" rows="3"
                        placeholder="Brief description of the department..."
                        class="textarea textarea-bordered textarea-sm w-full"></textarea>
                </div>

                {{-- Status --}}
                <div class="flex items-center justify-between p-3 rounded-xl border border-base-300 bg-base-200/40">
                    <div>
                        <p class="text-sm font-semibold text-base-content">Active Status</p>
                        <p class="text-xs text-base-content/40">Department can be used</p>
                    </div>
                    <input type="checkbox" wire:model.boolean="form.is_active"
                        class="toggle toggle-primary toggle-sm" />
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between px-6 py-4 border-t border-base-300">
                <button wire:click="closeModal()" class="btn btn-ghost btn-sm">Cancel</button>
                <button wire:click="{{ $modalMode === 'create' ? 'create' : 'update' }}" wire:loading.attr="disabled"
                    class="btn btn-sm gap-2 {{ $modalMode === 'create' ? 'btn-primary' : 'btn-warning' }}">
                    <span wire:loading wire:target="{{ $modalMode === 'create' ? 'create' : 'update' }}"
                        class="loading loading-spinner loading-xs"></span>
                    {{ $modalMode === 'create' ? 'Save' : 'Update' }}
                </button>
            </div>

        </div>
    </div>
    @endif

    {{-- ── Modal Delete ─────────────────────────────────────────────────────── --}}
    @if ($deleteModal)
    <x-modal-delete title="Delete Department" body="Department and all its data will be permanently deleted." />
    @endif


</div>