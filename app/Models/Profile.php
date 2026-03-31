<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $table = 'user_profiles';

    protected $fillable = [
        'user_id',

        // Profile
        'job_title',
        'phone',
        'bio',

        // Address
        'address',
        'city',
        'state',
        'country',
        'postal_code',

        // Social media
        'website',
        'github',
        'linkedin',
        'twitter',
        'instagram',
        'youtube',
        'facebook',
        'tiktok',
        'dribbble',
        'behance',

        // CV
        'cv',
    ];

    // ── Relations ─────────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getCvUrlAttribute(): ?string
    {
        return $this->cv
            ? Storage::disk('public')->url($this->cv)
            : null;
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
        ])->filter()->implode(', ');
    }

    public function getSocialLinksAttribute(): array
    {
        return collect([
            'website'   => ['label' => 'Website',    'url' => $this->website],
            'github'    => ['label' => 'GitHub',      'url' => $this->github],
            'linkedin'  => ['label' => 'LinkedIn',    'url' => $this->linkedin],
            'twitter'   => ['label' => 'Twitter / X', 'url' => $this->twitter],
            'instagram' => ['label' => 'Instagram',   'url' => $this->instagram],
            'youtube'   => ['label' => 'YouTube',     'url' => $this->youtube],
            'facebook'  => ['label' => 'Facebook',    'url' => $this->facebook],
            'tiktok'    => ['label' => 'TikTok',      'url' => $this->tiktok],
            'dribbble'  => ['label' => 'Dribbble',    'url' => $this->dribbble],
            'behance'   => ['label' => 'Behance',     'url' => $this->behance],
        ])->filter(fn($item) => !empty($item['url']))->toArray();
    }
}