{{-- resources/views/layouts/partials/sidebar.blade.php --}}
<aside :class="[
        collapsed ? 'w-16' : 'w-64',
        mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
    ]"
    class="fixed top-0 left-0 h-full z-30 flex flex-col bg-base-100 border-r border-base-300 transition-all duration-300 ease-in-out overflow-hidden">

    {{-- ── Brand ─────────────────────────────────────────────── --}}
    <div class="flex items-center h-16 px-4 border-b border-base-300 shrink-0 overflow-hidden">
        <a href="" class="flex items-center gap-3 min-w-0">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                style="background: oklch(var(--p));">
                <span class="font-black text-sm" style="color: oklch(var(--pc));">P</span>
            </div>
            <div x-show="!collapsed" x-transition:enter="transition-opacity duration-200 delay-100"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-100" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="min-w-0" x-cloak>
                <p class="font-black text-base-content text-sm leading-none">Portfolio</p>
                <p class="text-xs text-base-content/40 mt-0.5">Admin Panel</p>
            </div>
        </a>
    </div>

    {{-- ── User info ─────────────────────────────────────────── --}}
    <div class="px-3 py-3 border-b border-base-300 shrink-0">
        {{-- Expanded --}}
        <div x-show="!collapsed" x-transition:enter="transition-opacity duration-200 delay-75"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-100" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="flex items-center gap-3" x-cloak>
            <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs shrink-0 text-primary-content"
                style="background: oklch(var(--p));">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-base-content truncate">
                    {{ auth()->user()->name ?? 'Admin' }}
                </p>
                <p class="text-xs text-base-content/40 truncate">
                    {{ auth()->user()->email ?? '' }}
                </p>
            </div>
        </div>
        {{-- Collapsed --}}
        <div x-show="collapsed" class="flex justify-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs text-primary-content"
                style="background: oklch(var(--p));">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
        </div>
    </div>

    {{-- ── Navigation ───────────────────────────────────────── --}}
    @include('layouts.partials.navigation')


    {{-- ── Collapse button ──────────────────────────────────── --}}
    <div class="px-3 py-3 border-t border-base-300 shrink-0">
        <button @click="toggle()"
            class="w-full flex items-center gap-2 px-3 py-2 rounded-xl transition-all hover:bg-base-200"
            :class="collapsed ? 'justify-center' : ''" style="color: oklch(var(--bc) / 0.4);">
            <svg class="w-4 h-4 shrink-0 transition-transform duration-300" :class="collapsed ? 'rotate-180' : ''"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
            <span x-show="!collapsed" class="text-xs whitespace-nowrap" x-cloak>
                Collapse sidebar
            </span>
        </button>
    </div>
</aside>