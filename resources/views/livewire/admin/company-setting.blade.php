{{-- resources/views/livewire/admin/settings/company-setting.blade.php --}}
<div>

    {{-- ── Header ──────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-base-content">Company Setting</h2>
            <p class="text-sm text-base-content/50 mt-0.5">Manage company information and identity.</p>
        </div>
        <button wire:click="save" wire:loading.attr="disabled" class="btn btn-primary btn-sm gap-2">
            <svg wire:loading.remove wire:target="save" class="w-4 h-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span wire:loading wire:target="save" class="loading loading-spinner loading-xs"></span>
            <span wire:loading.remove wire:target="save">Save Changes</span>
            <span wire:loading wire:target="save">Saving...</span>
        </button>
    </div>

    <div class="space-y-6">

        {{-- ── 1. Info Dasar ───────────────────────────────────────────────── --}}
        <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">

            <div class="flex items-center gap-3 px-6 py-4 border-b border-base-300 bg-base-200/50">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-primary/10">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-sm font-black text-base-content">Basic Information</h3>
            </div>

            <div class="px-6 py-5 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Nama --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Company Name <span class="text-error">*</span>
                        </label>
                        <input wire:model="name" type="text" placeholder="My Company"
                            class="input input-bordered input-sm w-full @error('name') input-error @enderror" />
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tagline --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Tagline
                        </label>
                        <input wire:model="tagline" type="text" placeholder="Building something great"
                            class="input input-bordered input-sm w-full" />
                    </div>


                    {{-- Email --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Email
                        </label>
                        <input wire:model="email" type="email" placeholder="hello@company.com"
                            class="input input-bordered input-sm w-full @error('email') input-error @enderror" />
                        @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Phone
                        </label>
                        <input wire:model="phone" type="text" placeholder="+62 21 1234 5678"
                            class="input input-bordered input-sm w-full" />
                    </div>

                    {{-- WhatsApp --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            WhatsApp
                        </label>
                        <input wire:model="whatsapp" type="text" placeholder="+62 812 3456 7890"
                            class="input input-bordered input-sm w-full" />
                    </div>

                    {{-- Kota --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            City
                        </label>
                        <input wire:model="city" type="text" placeholder="Jakarta"
                            class="input input-bordered input-sm w-full" />
                    </div>
                    {{-- code --}}
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Company Code
                            <span class="normal-case font-normal text-base-content/30">(3 characters)</span>
                        </label>
                        <input wire:model="code" type="text" maxlength="3" placeholder="ABC"
                            oninput="this.value = this.value.toUpperCase()" class="input input-bordered input-sm w-32 tracking-widest font-mono uppercase
                                                                           @error('code') input-error @enderror" />
                        @error('code') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Address
                    </label>
                    <textarea wire:model="address" rows="2" placeholder="Jl. Contoh No. 1"
                        class="textarea textarea-bordered textarea-sm w-full"></textarea>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                        Short Description
                    </label>
                    <textarea wire:model="description" rows="3" placeholder="Company description..."
                        class="textarea textarea-bordered textarea-sm w-full"></textarea>
                </div>

            </div>
        </div>

        {{-- ── 2. Logo & Favicon ────────────────────────────────────────────── --}}
        <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">

            <div class="flex items-center gap-3 px-6 py-4 border-b border-base-300 bg-base-200/50">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-secondary/10">
                    <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-black text-base-content">Logo & Favicon</h3>
            </div>

            <div class="px-6 py-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    @foreach ([
                    ['field' => 'logo', 'label' => 'Logo (Light)', 'bg' => 'bg-base-200', 'accept' =>
                    'image/png,image/jpeg,image/svg+xml,image/webp', 'hint' => 'PNG / SVG · maks 2MB'],
                    ['field' => 'logo_dark', 'label' => 'Logo (Dark)', 'bg' => 'bg-neutral', 'accept' =>
                    'image/png,image/jpeg,image/svg+xml,image/webp', 'hint' => 'Opsional, fallback ke logo light'],
                    ['field' => 'favicon', 'label' => 'Favicon', 'bg' => 'bg-base-200', 'accept' =>
                    'image/png,image/x-icon,image/jpeg', 'hint' => 'PNG / ICO · maks 512KB'],
                    ] as $item)
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide">
                            {{ $item['label'] }}
                        </label>

                        {{-- Preview existing --}}
                        @php $currentPath = $setting->{$item['field']}; $uploadProp = $this->{$item['field']}; @endphp
                        @if ($currentPath && !$uploadProp)
                        <div class="relative w-full h-28 rounded-xl border border-base-300
                                        flex items-center justify-center {{ $item['bg'] }} overflow-hidden">
                            <img src="{{ asset('storage/' . $currentPath) }}"
                                class="max-h-20 max-w-full object-contain p-2" />
                            <button type="button" wire:click="removeFile('{{ $item['field'] }}')"
                                wire:confirm="Hapus {{ $item['label'] }}?"
                                class="absolute top-2 right-2 btn btn-xs btn-error btn-circle opacity-70 hover:opacity-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        @endif

                        {{-- Preview upload baru --}}
                        @if ($uploadProp)
                        <div class="w-full h-28 rounded-xl border-2 border-primary
                                        flex items-center justify-center {{ $item['bg'] }} overflow-hidden">
                            <img src="{{ $uploadProp->temporaryUrl() }}"
                                class="max-h-20 max-w-full object-contain p-2" />
                        </div>
                        @endif

                        <input type="file" wire:model="{{ $item['field'] }}" accept="{{ $item['accept'] }}"
                            class="file-input file-input-bordered file-input-sm w-full" />
                        <p class="text-xs text-base-content/30">{{ $item['hint'] }}</p>
                        @error($item['field']) <p class="text-error text-xs">{{ $message }}</p> @enderror
                    </div>
                    @endforeach

                </div>
            </div>
        </div>

        {{-- ── 3. Social Media ──────────────────────────────────────────────── --}}
        <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">

            <div class="flex items-center gap-3 px-6 py-4 border-b border-base-300 bg-base-200/50">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-info/10">
                    <svg class="w-4 h-4 text-info" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                </div>
                <h3 class="text-sm font-black text-base-content">Social Media</h3>
            </div>

            <div class="px-6 py-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ([
                    'instagram' => 'Instagram',
                    'facebook' => 'Facebook',
                    'twitter' => 'Twitter / X',
                    'linkedin' => 'LinkedIn',
                    'youtube' => 'YouTube',
                    'github' => 'GitHub',
                    ] as $field => $label)
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            {{ $label }}
                        </label>
                        <input wire:model="{{ $field }}" type="url" placeholder="https://"
                            class="input input-bordered input-sm w-full @error($field) input-error @enderror" />
                        @error($field) <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── 4. Business Hours ────────────────────────────────────────────── --}}
        <div class="bg-base-100 rounded-2xl border border-base-300 overflow-hidden">

            <div class="flex items-center gap-3 px-6 py-4 border-b border-base-300 bg-base-200/50">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-warning/10">
                    <svg class="w-4 h-4 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-sm font-black text-base-content">Hours of Operation</h3>
            </div>

            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Hari Buka
                        </label>
                        <input wire:model="open_days" type="text" placeholder="Senin - Jumat"
                            class="input input-bordered input-sm w-full" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-base-content/50 uppercase tracking-wide mb-1.5">
                            Jam Buka
                        </label>
                        <input wire:model="open_hours" type="text" placeholder="08:00 - 17:00"
                            class="input input-bordered input-sm w-full" />
                    </div>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl border border-base-300 bg-base-200/40">
                    <div>
                        <p class="text-sm font-semibold text-base-content">Open on Weekends</p>
                        <p class="text-xs text-base-content/40">Saturday and Sunday</p>
                    </div>
                    <input type="checkbox" wire:model.boolean="is_open_weekend"
                        class="toggle toggle-primary toggle-sm" />
                </div>
            </div>
        </div>

    </div>

    {{-- Toast script (sama seperti UserManagement) --}}
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', (event) => {
                console.log('Toast event received:', event);
            });
        });
    </script>

</div>