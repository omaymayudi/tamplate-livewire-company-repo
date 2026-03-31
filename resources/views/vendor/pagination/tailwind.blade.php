@if ($paginator->hasPages())

<nav class="flex items-center justify-between gap-4 flex-wrap">

    {{-- Info --}}
    <p class="text-xs text-base-content/40">
        Showing {{ $paginator->firstItem() }} – {{ $paginator->lastItem() }}
        of {{ $paginator->total() }} results
    </p>

    {{-- Buttons --}}
    <div class="join">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
        <button class="join-item btn btn-sm btn-disabled" disabled>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        @else
        <button wire:click="previousPage" wire:loading.attr="disabled" class="join-item btn btn-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)
        @if (is_string($element))
        <button class="join-item btn btn-sm btn-disabled">{{ $element }}</button>
        @endif

        @if (is_array($element))
        @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
        <button class="join-item btn btn-sm btn-neutral">{{ $page }}</button>
        @else
        <button wire:click="gotoPage({{ $page }})" class="join-item btn btn-sm">{{ $page }}</button>
        @endif
        @endforeach
        @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
        <button wire:click="nextPage" wire:loading.attr="disabled" class="join-item btn btn-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        @else
        <button class="join-item btn btn-sm btn-disabled" disabled>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        @endif

    </div>
</nav>
@endif