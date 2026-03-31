<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use  HasFactory, Notifiable, HasRoles, SoftDeletes, HasUlids;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_active',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // ── Relations ─────────────────────────────────────────────────────────────



    // Relasi lain (uncomment saat model dibuat)
    // public function skills()      { return $this->hasMany(Skill::class); }
    // public function projects()    { return $this->hasMany(Project::class); }
    // public function experiences() { return $this->hasMany(Experience::class); }
    // public function educations()  { return $this->hasMany(Education::class); }

    // ── Accessors ─────────────────────────────────────────────────────────────

     public function profile()
    {
        return $this->hasOne(Profile::class);
    }
 
 
 
    // ── Accessors ─────────────────────────────────────────────────────────────
 
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar
            ? Storage::disk('public')->url($this->avatar)
            : null;
    }
 
    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->name, 0, 2));
    }
 
    // ── Profile helper — auto create jika belum ada ───────────────────────────
 
    public function getOrCreateProfile(): Profile
    {
        return $this->profile ?? $this->profile()->create(['user_id' => $this->id]);
    }
}