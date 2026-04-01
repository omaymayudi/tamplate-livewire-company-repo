@php
/**
* ─────────────────────────────────────────────
* NAV ITEMS ARRAY
* roles → user harus punya SALAH SATU role ini
* Kosong [] berarti semua role boleh akses
* ─────────────────────────────────────────────
*/
$navItems = [
// ── Primary ───────────────────────────────────
'primary' => [
[
'label' => 'Dashboard',
'route' => 'admin.dashboard',
'roles' => [], // semua role
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2
                                2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0
                                011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />',
],
[
'label' => 'Master Data',
'roles' => ['admin'],
'icon' => 'database', // special key untuk icon ellipse
'children' => [
[
'label' => 'User Management',
'route' => 'admin.users',
'roles' => ['admin'],
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0
                                        00-7 7h14a7 7 0 00-7-7z" />',
],
[
'label' => 'Department',
'route' => 'admin.departments',
'roles' => ['admin'],
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
',
],
],
],
],

// ── Secondary (bawah divider) ─────────────────
'secondary' => [
[
'label' => 'Settings',
'roles' => ['admin'],
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724
                                    1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724
                                    1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724
                                    1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724
                                    1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724
                                    1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724
                                    1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724
                                    1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608
                                    2.296.07 2.572-1.065z" />
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />',
'children' => [
[
'label' => 'Company Setting',
'route' => 'admin.settings.company',
'roles' => ['admin'],
'icon' => '
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14
                                        0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1
                                        4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />',
],
],
],
],
];

// ── Filter helper ─────────────────────────────────
$user = auth()->user();
$canAccess = fn(array $roles) => empty($roles) || $user->hasAnyRole($roles);

$filterItems = function (array $items) use ($canAccess, &$filterItems): array {
return collect($items)
->filter(fn($item) => $canAccess($item['roles']))
->map(function ($item) use ($canAccess, &$filterItems) {
if (!empty($item['children'])) {
$item['children'] = $filterItems($item['children']);
// Sembunyikan parent kalau semua children tidak bisa diakses
if (empty($item['children'])) return null;
}
return $item;
})
->filter()
->values()
->toArray();
};

$primaryMenu = $filterItems($navItems['primary']);
$secondaryMenu = $filterItems($navItems['secondary']);
@endphp

<div>
    <aside :class="[
            collapsed ? 'w-16' : 'w-64',
            mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
        ]"
        class="fixed top-0 left-0 h-full z-30 flex flex-col bg-base-100 border-r border-base-300 transition-all duration-300 ease-in-out overflow-hidden">

        {{-- Brand --}}
        <div class="flex items-center gap-3 min-w-0 justify-center w-full h-16  border-b border-base-300">

            {{-- Logo --}}
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 overflow-hidden"
                style="background: oklch(var(--p));">
                @if ($company->logo_url)
                <img src="{{ $company->logo_url }}" class="w-full h-full object-contain p-0.5" />
                @else
                <span class="font-black text-sm" style="color: oklch(var(--pc));">
                    {{ strtoupper(substr($company->name, 0, 1)) }}
                </span>
                @endif
            </div>

            {{-- Name & Tagline --}}
            <div x-show="!collapsed" x-transition:enter="transition-opacity duration-200 delay-100"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-100" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="min-w-0" x-cloak>
                <p class="font-black text-base-content text-sm leading-none truncate">{{ $company->name }}</p>
                <p class="text-xs text-base-content/40 mt-0.5 truncate">{{ $company->tagline ?: 'Admin Panel' }}</p>
            </div>

        </div>

        {{-- Nav --}}
        <nav class="flex-1 py-3 overflow-y-auto overflow-x-hidden">

            {{-- ── Primary Menu ───────────────────────────── --}}
            <ul class="menu menu-sm gap-0.5 px-2">
                @foreach ($primaryMenu as $item)

                @if (empty($item['children']))
                {{-- ── Item tanpa children ──────────── --}}
                <li>
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium relative group"
                        :class="collapsed ? 'justify-center px-3' : 'px-3'" style="color: oklch(var(--bc) / 0.6);">

                        {{-- Icon --}}
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $item['icon'] !!}
                        </svg>

                        <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>
                            {{ $item['label'] }}
                        </span>

                        {{-- Tooltip collapsed --}}
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>
                            {{ $item['label'] }}
                        </div>
                    </a>
                </li>

                @else
                {{-- ── Item dengan submenu ──────────── --}}
                <li x-data="{ open: false }">

                    <a href="javascript:void(0)" @click="if (!collapsed) open = !open"
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium relative group" :class="[
                                    collapsed ? 'justify-center px-3' : 'justify-between px-3',
                                    open && !collapsed ? 'bg-primary/10' : 'hover:bg-base-200'
                                ]" :style="open && !collapsed
                                    ? 'color: oklch(var(--p));'
                                    : 'color: oklch(var(--bc) / 0.6);'">

                        <div class="flex items-center gap-3">
                            {{-- Icon database (ellipse) --}}
                            @if ($item['icon'] === 'database')
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <ellipse cx="12" cy="5" rx="9" ry="3" stroke-width="2"></ellipse>
                                <path stroke-width="2" d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5"></path>
                                <path stroke-width="2" d="M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"></path>
                            </svg>
                            @else
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $item['icon'] !!}
                            </svg>
                            @endif

                            <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>
                                {{ $item['label'] }}
                            </span>
                        </div>

                        {{-- Chevron --}}
                        <svg x-show="!collapsed" class="w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>

                        {{-- Tooltip collapsed --}}
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>
                            {{ $item['label'] }}
                        </div>
                    </a>

                    {{-- Submenu --}}
                    <ul x-show="open && !collapsed" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="ml-4 pl-3 border-l-2 border-base-300 mt-1 space-y-0.5" x-cloak>

                        @foreach ($item['children'] as $child)
                        <li>
                            <a href="{{ route($child['route']) }}"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all hover:bg-base-200"
                                style="color: oklch(var(--bc) / 0.6);">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $child['icon'] !!}
                                </svg>
                                {{ $child['label'] }}
                            </a>
                        </li>
                        @endforeach

                    </ul>
                </li>
                @endif

                @endforeach
            </ul>

            {{-- Divider --}}
            <div class="divider mx-3 my-1 text-xs before:bg-base-300 after:bg-base-300">
                <span x-show="!collapsed" class="text-base-content/30 text-xs" x-cloak>other</span>
            </div>

            {{-- ── Secondary Menu ──────────────────────────── --}}
            <ul class="menu menu-sm gap-0.5 px-2">

                @foreach ($secondaryMenu as $item)

                @if (empty($item['children']))
                {{-- Item tanpa children --}}
                <li>
                    <a href="{{ $item['url'] ?? '#' }}" @if (!empty($item['target'])) target="{{ $item['target'] }}"
                        @endif
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium hover:bg-base-200 relative group"
                        :class="collapsed ? 'justify-center px-3' : 'px-3'" style="color: oklch(var(--bc) / 0.5);">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $item['icon'] !!}
                        </svg>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>
                            {{ $item['label'] }}
                        </span>
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>
                            {{ $item['label'] }}
                        </div>
                    </a>
                </li>

                @else
                {{-- Item dengan submenu --}}
                <li x-data="{ open: false }">
                    <a href="javascript:void(0)" @click="if (!collapsed) open = !open"
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium relative group" :class="[
                                    collapsed ? 'justify-center px-3' : 'justify-between px-3',
                                    open && !collapsed ? 'bg-primary/10' : 'hover:bg-base-200'
                                ]" :style="open && !collapsed
                                    ? 'color: oklch(var(--p));'
                                    : 'color: oklch(var(--bc) / 0.6);'">

                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $item['icon'] !!}
                            </svg>
                            <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>
                                {{ $item['label'] }}
                            </span>
                        </div>

                        {{-- Chevron --}}
                        <svg x-show="!collapsed" class="w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>

                        {{-- Tooltip collapsed --}}
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>
                            {{ $item['label'] }}
                        </div>
                    </a>

                    {{-- Submenu --}}
                    <ul x-show="open && !collapsed" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="ml-4 pl-3 border-l-2 border-base-300 mt-1 space-y-0.5" x-cloak>

                        @foreach ($item['children'] as $child)
                        <li>
                            <a href="{{ route($child['route']) }}"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all hover:bg-base-200"
                                style="color: oklch(var(--bc) / 0.6);">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $child['icon'] !!}
                                </svg>
                                {{ $child['label'] }}
                            </a>
                        </li>
                        @endforeach

                    </ul>
                </li>
                @endif

                @endforeach

                {{-- Logout (selalu tampil, tidak perlu role check) --}}
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 rounded-xl py-2.5 font-medium hover:bg-error/10 relative group"
                            :class="collapsed ? 'justify-center px-3' : 'px-3'" style="color: oklch(var(--er) / 0.7);">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>Logout</span>
                            <div x-show="collapsed"
                                class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                                style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>Logout</div>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>

        {{-- Collapse button --}}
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
</div>