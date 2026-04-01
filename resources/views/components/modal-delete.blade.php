@props([
'title' => 'Delete Data',
'body' => 'This action cannot be undone.',
'target' => 'delete',
])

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
                <h3 class="font-bold text-base-content">{{ $title }}</h3>
                <p class="text-sm text-base-content/50 mt-0.5">{{ $body }}</p>
            </div>
        </div>
        <div class="flex justify-end gap-2">
            <button wire:click="$set('deleteModal', false)" class="btn btn-ghost btn-sm">Cancel</button>
            <button wire:click="{{ $target }}" wire:loading.attr="disabled" class="btn btn-error btn-sm">
                <span wire:loading wire:target="{{ $target }}" class="loading loading-spinner loading-xs"></span>
                Delete
            </button>
        </div>
    </div>
</div>