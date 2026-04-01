<?php

namespace App\Livewire\Admin;

use App\Models\Company;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Company Setting')]
#[Layout('layouts.app')]
class CompanySetting extends Component
{
    use WithFileUploads;

    // ── Info Dasar ────────────────────────────────────────────────────────────
    public string  $name        = '';
    public ?string $tagline     = null;
    public ?string $code        = null;
    public ?string $description = null;
    public ?string $email       = null;
    public ?string $phone       = null;
    public ?string $whatsapp    = null;
    public ?string $address     = null;
    public ?string $city        = null;
    public ?string $country     = null;
    public ?string $postal_code = null;

    // ── Logo & Favicon ────────────────────────────────────────────────────────
    public $logo      = null;   // file upload sementara
    public $logo_dark = null;
    public $favicon   = null;

    // ── Social Media ──────────────────────────────────────────────────────────
    public ?string $instagram = null;
    public ?string $facebook  = null;
    public ?string $twitter   = null;
    public ?string $linkedin  = null;
    public ?string $youtube   = null;
    public ?string $github    = null;

    // ── Business Hours ────────────────────────────────────────────────────────
    public ?string $open_days      = null;
    public ?string $open_hours     = null;
    public bool    $is_open_weekend = false;

    // ─────────────────────────────────────────────────────────────────────────

    public function mount(): void
    {
        $setting = Company::instance();

        $this->fill(
            collect($setting->toArray())
                ->except(['id', 'created_at', 'updated_at', 'logo', 'logo_dark', 'favicon'])
                ->toArray()
        );
    }

    // ── Validation ────────────────────────────────────────────────────────────
    protected function rules(): array
    {
        return [
            'name'            => 'required|string|max:100',
            'tagline'         => 'nullable|string|max:150',
            'code'            => 'nullable|string|size:3|uppercase|unique:companies,code',
            'description'     => 'nullable|string|max:500',
            'email'           => 'nullable|email|max:100',
            'phone'           => 'nullable|string|max:20',
            'whatsapp'        => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:100',
            'country'         => 'nullable|string|max:100',
            'postal_code'     => 'nullable|string|max:10',
            'logo'            => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'logo_dark'       => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'favicon'         => 'nullable|image|mimes:png,jpg,jpeg,ico|max:512',
            'instagram'       => 'nullable|url|max:255',
            'facebook'        => 'nullable|url|max:255',
            'twitter'         => 'nullable|url|max:255',
            'linkedin'        => 'nullable|url|max:255',
            'youtube'         => 'nullable|url|max:255',
            'github'          => 'nullable|url|max:255',
            'open_days'       => 'nullable|string|max:100',
            'open_hours'      => 'nullable|string|max:100',
            'is_open_weekend' => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Company name is required.',
            'email.email'   => 'Invalid email format.',
            'logo.image'    => 'The logo must be an image.',
            'logo.max'      => 'The logo size must not exceed 2MB.',
            'favicon.max'   => 'The favicon size must not exceed 512KB.',
        ];
    }

    // ── Save ──────────────────────────────────────────────────────────────────
    public function save(): void
    {
        $this->validate();

        $setting = Company::instance();

        $data = collect($this->all())
            ->except(['logo', 'logo_dark', 'favicon'])
            ->toArray();

        // Handle file uploads
        foreach (['logo', 'logo_dark', 'favicon'] as $field) {
            if ($this->{$field} && is_object($this->{$field})) {
                if ($setting->{$field}) {
                    Storage::disk('public')->delete($setting->{$field});
                }
                $data[$field]    = $this->{$field}->store('company', 'public');
                $this->{$field}  = null;
            }
        }

        $setting->update($data);

        $this->dispatch('toast', message: 'Company setting has been successfully saved.', type: 'success');
    }

    // ── Remove file ───────────────────────────────────────────────────────────
    public function removeFile(string $field): void
    {
        abort_unless(in_array($field, ['logo', 'logo_dark', 'favicon']), 404);

        $setting = Company::instance();

        if ($setting->{$field}) {
            Storage::disk('public')->delete($setting->{$field});
            $setting->update([$field => null]);
        }

        $this->dispatch('toast', message: ucfirst(str_replace('_', ' ', $field)) . ' has been successfully deleted.', type: 'info');
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.company-setting', [
            'setting' => Company::instance(),
        ]);
    }
}