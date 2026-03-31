{{-- resources/views/layouts/partials/header.blade.php --}}
<header class="sticky top-0 z-10 h-16 flex items-center justify-between px-4 sm:px-6
               bg-base-100 border-b border-base-300 shrink-0 w-full overflow-visible">

    {{-- Left: hamburger + breadcrumb --}}
    <div class="flex items-center gap-2 min-w-0 flex-1">

        {{-- Mobile hamburger --}}
        <button @click="mobileOpen = !mobileOpen"
            class="lg:hidden p-2 rounded-xl hover:bg-base-200 transition shrink-0 text-base-content/60">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-1.5 text-sm min-w-0">
            <span class="text-base-content/40 shrink-0">{{ ucfirst(auth()->user()->getRoleNames()->first() ?? 'User')
                }}</span>
            <svg class="w-3 h-3 text-base-content/30 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="font-semibold text-base-content truncate">
                {{ $title }}
            </span>
        </div>
    </div>

    {{-- Right: actions --}}
    <div class="flex items-center gap-1 shrink-0 ml-2">

        {{-- Theme toggle --}}
        <button onclick="toggleTheme()"
            class="p-2 rounded-xl hover:bg-base-200 transition text-base-content/50 shrink-0" title="Toggle theme">
            <svg id="icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg id="icon-moon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>

        {{-- Notification --}}
        <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open"
                class="relative p-2 rounded-xl hover:bg-base-200 transition text-base-content/50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                {{-- Badge --}}
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-error"></span>
            </button>

            {{-- Dropdown --}}
            <div x-show="open" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1"
                class="absolute right-0 top-full mt-2 w-72 sm:w-80 rounded-2xl shadow-lg border border-base-300
       overflow-hidden z-50 bg-base-100" x-cloak>

                {{-- Header --}}
                <div class="flex items-center justify-between px-4 py-3 border-b border-base-300">
                    <p class="text-sm font-black text-base-content">Notifications</p>
                    <button class="text-xs text-primary hover:underline">Mark all read</button>
                </div>

                {{-- Items --}}
                <div class="divide-y divide-base-200 max-h-72 overflow-y-auto">

                    {{-- Unread item --}}
                    <div class="flex items-start gap-3 px-4 py-3 hover:bg-base-200/50 transition cursor-pointer">
                        <div
                            class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-base-content">New user registered</p>
                            <p class="text-xs text-base-content/50 truncate">John Doe just created an account</p>
                            <p class="text-xs text-base-content/30 mt-0.5">2 minutes ago</p>
                        </div>
                        <div class="w-2 h-2 rounded-full bg-primary shrink-0 mt-2"></div>
                    </div>

                    {{-- Unread item --}}
                    <div class="flex items-start gap-3 px-4 py-3 hover:bg-base-200/50 transition cursor-pointer">
                        <div
                            class="w-8 h-8 rounded-full bg-success/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-base-content">Profile updated</p>
                            <p class="text-xs text-base-content/50 truncate">Your profile has been saved successfully
                            </p>
                            <p class="text-xs text-base-content/30 mt-0.5">1 hour ago</p>
                        </div>
                        <div class="w-2 h-2 rounded-full bg-primary shrink-0 mt-2"></div>
                    </div>

                    {{-- Read item --}}
                    <div
                        class="flex items-start gap-3 px-4 py-3 hover:bg-base-200/50 transition cursor-pointer opacity-60">
                        <div class="w-8 h-8 rounded-full bg-base-300 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-base-content/40" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-base-content">System update</p>
                            <p class="text-xs text-base-content/50 truncate">Portfolio system has been updated to v2.0
                            </p>
                            <p class="text-xs text-base-content/30 mt-0.5">Yesterday</p>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-4 py-3 border-t border-base-300">
                    <a href="#" class="text-xs text-primary hover:underline w-full text-center block">
                        View all notifications
                    </a>
                </div>

            </div>
        </div>

        {{-- Divider — hidden di mobile --}}
        <div class="w-px h-5 mx-1 hidden sm:block bg-base-content/10 shrink-0"></div>

        {{-- User dropdown --}}
        <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open"
                class="flex items-center gap-2 px-2 py-1.5 rounded-xl hover:bg-base-200 transition">

                {{-- Avatar --}}
                <div class="w-7 h-7 rounded-full overflow-hidden shrink-0 border border-base-300">
                    @if (auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover" />
                    @else
                    <div class="w-full h-full flex items-center justify-center font-bold text-xs text-primary-content"
                        style="background: oklch(var(--p));">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                    </div>
                    @endif
                </div>

                {{-- Nama — hidden di mobile --}}
                <span class="text-sm font-medium text-base-content hidden sm:block">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <svg class="w-3 h-3 text-base-content/40 transition-transform duration-200 hidden sm:block"
                    :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {{-- Dropdown --}}
            <div x-show="open" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1"
                class="absolute right-0 top-full mt-2 w-52 rounded-xl shadow-lg border border-base-300
                       overflow-hidden z-50 bg-base-100" x-cloak>

                {{-- User info --}}
                <div class="px-4 py-3 border-b border-base-300">
                    <p class="text-sm font-semibold text-base-content truncate">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>
                    <p class="text-xs mt-0.5 text-base-content/40 truncate">
                        {{ auth()->user()->email ?? '' }}
                    </p>
                </div>

                {{-- Items --}}
                <div class="py-1">
                    <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-base-content/70
                               transition hover:bg-base-200">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profile
                    </a>

                    <div class="mx-3 my-1 border-t border-base-300"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-error
                                   transition hover:bg-error/10">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>