<div class="min-h-screen flex">

    {{-- ═══════════════════════════════════════════════════════════
    KIRI — BRANDING
    ═══════════════════════════════════════════════════════════ --}}
    <div
        class="hidden lg:flex w-1/2 bg-primary flex-col items-center justify-center relative overflow-hidden px-16 bg-primary">

        {{-- Background decoration --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-white/5 rounded-full"></div>
            <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-white/5 rounded-full"></div>
            <div class="absolute top-1/2 left-1/4 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2"></div>
            <div class="absolute inset-0 opacity-5"
                style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 40px 40px;">
            </div>
        </div>

        {{-- Content --}}
        <div class="relative text-center z-10">


            {{-- Logo --}}
            <div
                class="w-30 h-30 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl backdrop-blur-sm border border-white/20 overflow-hidden">
                @if ($company->logo_url)
                <img src="{{ $company->logo_url }}" class="w-full h-full object-contain p-2" />
                @else
                <span class="text-white font-black text-5xl">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
                @endif
            </div>


            <h2 class="text-4xl font-black mb-3 text-white">{{ $company->name }}</h2>
            <p class="text-white/70 text-lg mb-2">{{ $company->tagline }}</p>
            <p class="text-white/50 text-sm max-w-xs mx-auto leading-relaxed">{{ $company->description }}</p>

            {{-- Stats --}}
            {{-- Info Perusahaan --}}
            <div class="flex flex-col items-center gap-3 mt-12 text-sm">
                @if ($company->address)
                <div class="flex items-center gap-2 text-white/60">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ $company->address }}{{ $company->city ? ', ' . $company->city : '' }}</span>
                </div>
                @endif

                @if ($company->email)
                <div class="flex items-center gap-2 text-white/60">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>{{ $company->email }}</span>
                </div>
                @endif

                @if ($company->phone)
                <div class="flex items-center gap-2 text-white/60">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ $company->phone }}</span>
                </div>
                @endif
            </div>

            {{-- Social Media --}}
            @php
            $socials = [
            'instagram' => ['icon' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058
            1.265.069 1.645.069
            4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204
            0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849
            0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069
            4.849-.069zm0-2.163c-3.259
            0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072
            4.948.2 4.358
            2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618
            6.979-6.98.059-1.28.073-1.689.073-4.948
            0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0
            5.838c-3.403 0-6.162
            2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0
            10.162c-2.209
            0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441
            1.44s.645 1.44
            1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'],
            'facebook' => ['icon' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125
            11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235
            2.686.235v2.953H15.83c-1.491
            0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
            'twitter' => ['icon' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401
            6.231H2.747l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'],
            'linkedin' => ['icon' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136
            1.445-2.136
            2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267
            5.455v6.286zM5.337
            7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925
            2.065-2.064
            2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771
            24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
            'github' => ['icon' => 'M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577
            0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633
            17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305
            3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38
            1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138
            3 .405
            2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805
            5.625-5.475
            5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24
            12.297c0-6.627-5.373-12-12-12'],
            'youtube' => ['icon' => 'M23.495 6.205a3.007 3.007 0 0
            0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247
            31.247 0 0
            0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502
            9.396.502s7.506 0
            9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609
            15.601V8.408l6.264 3.602z'],
            ];
            @endphp

            @php $activeSocials = array_filter($socials, fn($k) => $company->{$k}, ARRAY_FILTER_USE_KEY); @endphp

            @if (count($activeSocials))
            <div class="flex items-center justify-center gap-3 mt-6">
                @foreach ($activeSocials as $key => $social)
                <a href="{{ $company->{$key} }}" target="_blank"
                    class="w-9 h-9 rounded-full bg-white/10 border border-white/20 flex items-center justify-center hover:bg-white/20 transition">
                    <svg class="w-4 h-4 fill-white/70" viewBox="0 0 24 24">
                        <path d="{{ $social['icon'] }}" />
                    </svg>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
    KANAN — FORM LOGIN
    ═══════════════════════════════════════════════════════════ --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-between bg-base-100 px-8 py-8 md:px-14 bg-base-200">

        {{-- Logo mobile only --}}
        <div class="flex items-center gap-2 lg:hidden">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center overflow-hidden">
                @if ($company->logo_url)
                <img src="{{ $company->logo_url }}" class="w-full h-full object-contain p-0.5" />
                @else
                <span class="text-primary-content font-black text-sm">
                    {{ strtoupper(substr($company->name, 0, 1)) }}
                </span>
                @endif
            </div>
            <span class="font-black text-base-content">{{ $company->name }}</span>
        </div>

        {{-- Form area --}}
        <div class="w-full max-w-md mx-auto py-12">

            {{-- Heading --}}
            <div class="mb-10">
                <h1 class="text-3xl font-black text-base-content mb-2">Welcome back 👋</h1>
                <p class="text-base-content/50 text-sm">Sign in to access your company dashboard and manage operations
                </p>
            </div>

            {{-- Fields --}}
            <div class="space-y-5">

                {{-- Login --}}
                <div>
                    <label class="block text-sm font-semibold text-base-content/70 mb-1.5">
                        Email or Username
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <input wire:model="login" type="text" placeholder="Email or Username" autofocus
                            wire:keydown.enter="authenticate"
                            class="input input-bordered w-full pl-10 @error('login') input-error @enderror" />
                    </div>
                    @error('login')
                    <p class="text-error text-xs mt-1.5 flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <label class="block text-sm font-semibold text-base-content/70 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input wire:model="password" :type="show ? 'text' : 'password'" placeholder="••••••••"
                            wire:keydown.enter="authenticate"
                            class="input input-bordered w-full pl-10 pr-12 @error('password') input-error @enderror" />
                        <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-base-content/30 hover:text-base-content transition">
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 4.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="text-error text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="flex items-center gap-2">
                    <input wire:model="remember" type="checkbox" id="remember"
                        class="checkbox checkbox-primary checkbox-sm" />
                    <label for="remember" class="text-sm text-base-content/60 cursor-pointer select-none">
                        Keep me signed in
                    </label>
                </div>

                {{-- Submit --}}
                <button wire:click="authenticate" wire:loading.attr="disabled"
                    class="btn btn-primary w-full text-base font-semibold mt-2">
                    <span wire:loading wire:target="authenticate" class="loading loading-spinner loading-sm"></span>
                    <svg wire:loading.remove wire:target="authenticate" class="w-4 h-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    <span wire:loading.remove wire:target="authenticate">Sign In</span>
                    <span wire:loading wire:target="authenticate">Signing in...</span>
                </button>

            </div>

            {{-- Back to portfolio --}}

        </div>

        {{-- Footer --}}
        <p class="text-xs text-base-content/30 text-center">
            © {{ now()->year }} Portfolio Admin Panel
        </p>
    </div>

</div>