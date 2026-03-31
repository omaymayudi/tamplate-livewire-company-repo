{{-- resources/views/livewire/admin/profile.blade.php --}}
<div class="max-w-3xl space-y-6">

    {{-- =========================================================================
    CARD 1 — Account
    ========================================================================= --}}
    <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-4 border-b border-base-300 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-black text-base-content">Account</h3>
                <p class="text-xs text-base-content/40">Manage your login credentials</p>
            </div>
        </div>

        <div class="p-6 space-y-6">

            {{-- ── Basic Info ──────────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-4">
                    Basic Information
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Full Name <span class="text-error">*</span>
                        </label>
                        <input wire:model="name" type="text"
                            class="input input-bordered input-sm w-full @error('name') input-error @enderror"
                            placeholder="John Doe" />
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Username <span class="text-error">*</span>
                        </label>
                        <label class="input input-bordered input-sm flex items-center gap-1.5
                                      @error('username') input-error @enderror">
                            <span class="text-base-content/30 text-xs font-mono">@</span>
                            <input wire:model="username" type="text" class="grow" placeholder="johndoe" />
                        </label>
                        @error('username') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Email <span class="text-error">*</span>
                        </label>
                        <input wire:model="email" type="email"
                            class="input input-bordered input-sm w-full @error('email') input-error @enderror"
                            placeholder="john@example.com" />
                        @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button wire:click="saveAccount" wire:loading.attr="disabled" class="btn btn-primary btn-sm gap-2">
                        <span wire:loading wire:target="saveAccount" class="loading loading-spinner loading-xs"></span>
                        <svg wire:loading.remove wire:target="saveAccount" class="w-3.5 h-3.5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Account
                    </button>
                </div>
            </div>

            <div class="border-t border-base-300"></div>

            {{-- ── Change Password ─────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-4">
                    Change Password
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Current Password <span class="text-error">*</span>
                        </label>
                        <input wire:model="current_password" type="password" class="input input-bordered input-sm w-full
                                   @error('current_password') input-error @enderror" placeholder="••••••••" />
                        @error('current_password')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            New Password <span class="text-error">*</span>
                        </label>
                        <input wire:model="password" type="password"
                            class="input input-bordered input-sm w-full @error('password') input-error @enderror"
                            placeholder="••••••••" />
                        @error('password') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Confirm Password
                        </label>
                        <input wire:model="password_confirmation" type="password"
                            class="input input-bordered input-sm w-full" placeholder="••••••••" />
                    </div>
                </div>
                <div class="flex justify-end mt-4">
                    <button wire:click="changePassword" wire:loading.attr="disabled"
                        class="btn btn-warning btn-sm gap-2">
                        <span wire:loading wire:target="changePassword"
                            class="loading loading-spinner loading-xs"></span>
                        <svg wire:loading.remove wire:target="changePassword" class="w-3.5 h-3.5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        Change Password
                    </button>
                </div>
            </div>

        </div>
    </div>


    {{-- =========================================================================
    CARD 2 — Profile
    ========================================================================= --}}
    <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-4 border-b border-base-300 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-black text-base-content">Profile</h3>
                <p class="text-xs text-base-content/40">Public information shown on your portfolio</p>
            </div>
        </div>

        <div class="p-6 space-y-6">

            {{-- ── Avatar ──────────────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-3">
                    Avatar
                </p>
                <div class="flex items-center gap-5">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-base-300 shrink-0 bg-base-200">
                        @if ($avatarFile)
                        <img src="{{ $avatarFile->temporaryUrl() }}" class="w-full h-full object-cover" />
                        @elseif ($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover" />
                        @else
                        <div class="w-full h-full flex items-center justify-center font-black text-2xl
                                        text-primary-content" style="background: oklch(var(--p));">
                            {{ $user->initials }}
                        </div>
                        @endif
                    </div>
                    <div class="flex-1 space-y-1.5">
                        <input type="file" wire:model="avatarFile" accept="image/*"
                            class="file-input file-input-bordered file-input-sm w-full" />
                        <p class="text-xs text-base-content/40">
                            Recommended: square image, min 200×200px, max 1MB
                        </p>
                        @error('avatarFile') <p class="text-error text-xs">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-base-300"></div>

            {{-- ── Basic Profile ───────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-4">
                    Basic Profile
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Job Title
                        </label>
                        <input wire:model="job_title" type="text"
                            class="input input-bordered input-sm w-full @error('job_title') input-error @enderror"
                            placeholder="e.g. Full Stack Developer" />
                        @error('job_title') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Phone
                        </label>
                        <input wire:model="phone" type="text"
                            class="input input-bordered input-sm w-full @error('phone') input-error @enderror"
                            placeholder="+62 812 3456 7890" />
                        @error('phone') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Bio
                            <span class="normal-case font-normal text-base-content/30">(max 1000 chars)</span>
                        </label>
                        <textarea wire:model="bio" class="textarea textarea-bordered w-full text-sm leading-relaxed h-28
                                   @error('bio') textarea-error @enderror"
                            placeholder="Write a short bio about yourself..."></textarea>
                        <p class="text-xs text-base-content/30 mt-1 text-right">
                            {{ strlen($bio) }} / 1000
                        </p>
                        @error('bio') <p class="text-error text-xs">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-base-300"></div>

            {{-- ── Address ─────────────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-4">
                    Address
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Street Address
                        </label>
                        <input wire:model="address" type="text"
                            class="input input-bordered input-sm w-full @error('address') input-error @enderror"
                            placeholder="Jl. Example No. 123" />
                        @error('address') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            City
                        </label>
                        <input wire:model="city" type="text"
                            class="input input-bordered input-sm w-full @error('city') input-error @enderror"
                            placeholder="Jakarta" />
                        @error('city') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            State / Province
                        </label>
                        <input wire:model="state" type="text"
                            class="input input-bordered input-sm w-full @error('state') input-error @enderror"
                            placeholder="DKI Jakarta" />
                        @error('state') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Postal Code
                        </label>
                        <input wire:model="postal_code" type="text" class="input input-bordered input-sm w-full
                                   @error('postal_code') input-error @enderror" placeholder="10110" />
                        @error('postal_code') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Country
                        </label>
                        <input wire:model="country" type="text"
                            class="input input-bordered input-sm w-full @error('country') input-error @enderror"
                            placeholder="Indonesia" />
                        @error('country') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-base-300"></div>

            {{-- ── Social Media ─────────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-4">
                    Social Media & Links
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                    $socials = [
                    ['field' => 'website', 'label' => 'Website', 'placeholder' => 'https://yourwebsite.com'],
                    ['field' => 'github', 'label' => 'GitHub', 'placeholder' => 'https://github.com/username'],
                    ['field' => 'linkedin', 'label' => 'LinkedIn', 'placeholder' => 'https://linkedin.com/in/username'],
                    ['field' => 'twitter', 'label' => 'Twitter / X', 'placeholder' => 'https://twitter.com/username'],
                    ['field' => 'instagram', 'label' => 'Instagram', 'placeholder' => 'https://instagram.com/username'],
                    ['field' => 'youtube', 'label' => 'YouTube', 'placeholder' => 'https://youtube.com/@channel'],
                    ['field' => 'facebook', 'label' => 'Facebook', 'placeholder' => 'https://facebook.com/username'],
                    ['field' => 'tiktok', 'label' => 'TikTok', 'placeholder' => 'https://tiktok.com/@username'],
                    ['field' => 'dribbble', 'label' => 'Dribbble', 'placeholder' => 'https://dribbble.com/username'],
                    ['field' => 'behance', 'label' => 'Behance', 'placeholder' => 'https://behance.net/username'],
                    ];
                    @endphp

                    @foreach ($socials as $social)
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            {{ $social['label'] }}
                        </label>
                        <input wire:model="{{ $social['field'] }}" type="url" class="input input-bordered input-sm w-full
                                       @error($social['field']) input-error @enderror"
                            placeholder="{{ $social['placeholder'] }}" />
                        @error($social['field'])
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-base-300"></div>

            {{-- ── CV ───────────────────────────────────────────────────────── --}}
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-base-content/40 mb-4">
                    Curriculum Vitae (CV)
                </p>

                @if ($profile->cv)
                <div class="flex items-center justify-between p-3 rounded-xl bg-base-200
                                border border-base-300 mb-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-error/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-error" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-base-content">Current CV</p>
                            <p class="text-xs text-base-content/40 truncate">
                                {{ basename($profile->cv) }}
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-2 shrink-0 ml-3">
                        <a href="{{ $profile->cv_url }}" target="_blank" class="btn btn-ghost btn-xs gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            View
                        </a>
                        <button wire:click="deleteCv" wire:confirm="Delete current CV?"
                            class="btn btn-ghost btn-xs text-error gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
                @endif

                <div class="space-y-1.5">
                    <input type="file" wire:model="cvFile" accept=".pdf"
                        class="file-input file-input-bordered file-input-sm w-full" />
                    <p class="text-xs text-base-content/40">
                        PDF only, max 5MB.
                        @if ($profile->cv) Upload new file to replace current CV. @endif
                    </p>
                    @error('cvFile') <p class="text-error text-xs">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Save Button --}}
            <div class="flex justify-end pt-2 border-t border-base-300">
                <button wire:click="saveProfile" wire:loading.attr="disabled" class="btn btn-primary btn-sm gap-2">
                    <span wire:loading wire:target="saveProfile" class="loading loading-spinner loading-xs"></span>
                    <svg wire:loading.remove wire:target="saveProfile" class="w-3.5 h-3.5" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Profile
                </button>
            </div>

        </div>
    </div>

</div>