<!DOCTYPE html>
<html lang="en" id="html-root">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $company->name }} — {{ $title ?? 'Dashboard' }}</title>
    @if ($company->favicon_url)
    <link rel="icon" href="{{ $company->favicon_url }}" />
    @endif
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script>
        (function() {
            const saved = localStorage.getItem('portfolio-theme');
            const osDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.getElementById('html-root')
                .setAttribute('data-theme', saved ?? (osDark ? 'dark' : 'light'));
        })();
    </script>
</head>

<body class="min-h-screen overflow-x-hidden">

    <div x-data="{
        collapsed: false,
        mobileOpen: false,
        init() {
            const saved = localStorage.getItem('sidebar-collapsed');
            if (saved !== null) this.collapsed = saved === 'true';
        },
        toggle() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('sidebar-collapsed', this.collapsed);
        }
    }" class="flex min-h-screen">

        {{-- Mobile overlay --}}
        <div x-show="mobileOpen" x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="mobileOpen = false"
            class="fixed inset-0 bg-black/50 z-20 lg:hidden" x-cloak></div>

        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')

        {{-- Main --}}
        <div class="flex-1 flex flex-col min-h-screen min-w-0 overflow-x-hidden transition-all duration-300"
            :class="collapsed ? 'lg:ml-16' : 'lg:ml-64'">

            {{-- Header --}}
            @include('layouts.partials.header')

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-6 bg-base-200 overflow-auto">
                {{ $slot }}
            </main>

        </div>
    </div>
    @livewireSortableScripts
    @livewireScripts

    {{-- Theme toggle --}}
    <script>
        function toggleTheme() {
            const html = document.getElementById('html-root');
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('portfolio-theme', next);
            updateThemeIcons(next);
        }

        function updateThemeIcons(theme) {
            document.getElementById('icon-sun')?.classList.toggle('hidden', theme !== 'dark');
            document.getElementById('icon-moon')?.classList.toggle('hidden', theme === 'dark');
        }

        updateThemeIcons(document.getElementById('html-root').getAttribute('data-theme'));
    </script>

    {{-- Toast --}}
    <div id="toast-container"
        style="position:fixed; top:1rem; right:1rem; z-index:9999; display:flex; flex-direction:column; gap:0.5rem; max-width: calc(100vw - 2rem);">
    </div>
    <script>
        function showToast(message, type = 'success') {
            const colors = {
                success: 'alert-success',
                error:   'alert-error',
                warning: 'alert-warning',
                info:    'alert-info',
            };
            const container = document.getElementById('toast-container');
            if (!container) return;
            const el = document.createElement('div');
            el.className = `alert ${colors[type] ?? 'alert-info'} text-sm shadow-lg max-w-xs`;
            el.innerHTML = `<span>${message}</span>`;
            container.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }

        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', (...args) => {
                showToast(args[0]?.message, args[0]?.type);
            });
        });
    </script>

</body>

</html>