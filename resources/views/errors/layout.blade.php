<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $code }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-16px);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 0.6;
            }

            100% {
                transform: scale(1.6);
                opacity: 0;
            }
        }

        .float {
            animation: float 4s ease-in-out infinite;
        }

        .fade-up {
            animation: fadeUp 0.6s ease forwards;
        }

        .fade-up-1 {
            animation: fadeUp 0.6s ease 0.1s forwards;
            opacity: 0;
        }

        .fade-up-2 {
            animation: fadeUp 0.6s ease 0.2s forwards;
            opacity: 0;
        }

        .fade-up-3 {
            animation: fadeUp 0.6s ease 0.3s forwards;
            opacity: 0;
        }

        .pulse-ring {
            animation: pulse-ring 2s ease-out infinite;
        }
    </style>
</head>

<body class="min-h-screen bg-base-200 flex items-center justify-center p-6 overflow-hidden">

    {{-- Background decoration --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-secondary/5 rounded-full blur-3xl"></div>
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/3 rounded-full blur-3xl">
        </div>
    </div>

    <div class="relative text-center max-w-md w-full">

        {{-- Ilustrasi animasi --}}
        <div class="relative flex items-center justify-center mb-10">

            {{-- Pulse rings --}}
            <div class="absolute w-48 h-48 rounded-full border border-primary/20 pulse-ring"></div>
            <div class="absolute w-48 h-48 rounded-full border border-primary/10 pulse-ring"
                style="animation-delay: 0.5s;"></div>

            {{-- Icon utama --}}
            <div class="float relative z-10">
                <div class="w-36 h-36 rounded-3xl bg-base-100 shadow-2xl border border-base-300
                            flex items-center justify-center">
                    @if ($code == 404)
                    <svg class="w-16 h-16 text-primary/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    @elseif ($code == 403)
                    <svg class="w-16 h-16 text-warning/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    @elseif ($code == 500)
                    <svg class="w-16 h-16 text-error/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    @else
                    <svg class="w-16 h-16 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kode error --}}
        <p class="text-8xl font-black text-primary/20 leading-none mb-2 fade-up">
            {{ $code }}
        </p>

        {{-- Judul --}}
        <h1 class="text-2xl font-black text-base-content mb-2 fade-up-1">
            @if ($code == 404) Page Not Found
            @elseif ($code == 403) Access Denied
            @elseif ($code == 500) Server Error
            @else An Error Occurred
            @endif
        </h1>

        {{-- Pesan --}}
        <p class="text-base-content/50 text-sm leading-relaxed mb-8 fade-up-2">
            {{ $message }}
        </p>

        {{-- Tombol --}}
        <div class="flex items-center justify-center gap-3 fade-up-3">
            <button onclick="history.back()" class="btn btn-ghost btn-sm gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Previous
            </button>
            <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary btn-sm gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Back to Home
            </a>
        </div>

    </div>
</body>

</html>