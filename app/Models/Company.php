<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        // Info Dasar
        'name', 'tagline', 'description',
        'email', 'phone', 'whatsapp',
        'address', 'city', 'country', 'postal_code',
        // Logo & Favicon
        'logo', 'logo_dark', 'favicon',
        // Social Media
        'instagram', 'facebook', 'twitter',
        'linkedin', 'youtube', 'github',
        // Business Hours
        'open_days', 'open_hours', 'is_open_weekend',
    ];
 
    protected $casts = [
        'is_open_weekend' => 'boolean',
    ];
 
    // ── Singleton helper ──────────────────────────────
    public static function instance(): static
    {
        return static::firstOrCreate(
            ['id' => 1],
            ['name' => config('app.name', 'My Company')]
        );
    }
 
    // ── Accessors ─────────────────────────────────────
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }
 
    public function getLogoDarkUrlAttribute(): ?string
    {
        return $this->logo_dark
            ? asset('storage/' . $this->logo_dark)
            : $this->logo_url;
    }
 
    public function getFaviconUrlAttribute(): ?string
    {
        return $this->favicon ? asset('storage/' . $this->favicon) : null;
    }
}
