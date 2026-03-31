<!DOCTYPE html>
<html lang="en" x-data
    x-bind:data-theme="window.matchMedia('(prefers-color-scheme: light)').matches ? 'dark' : 'light'">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'Login' }}</title>
    <title>{{ $company->name }} — {{ $title ?? 'Dashboard' }}</title>
    @if ($company->favicon_url)
    <link rel="icon" href="{{ $company->favicon_url }}" />
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>
    {{ $slot }}
    @livewireScripts
</body>

</html>