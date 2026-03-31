<?php

namespace App\Livewire\Admin;

use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Profile Settings')]
#[Layout('layouts.app')]
class ProfileSettings extends Component
{
    use WithFileUploads;

    // ── Account ───────────────────────────────────────────────────────────────
    public string $name                  = '';
    public string $username              = '';
    public string $email                 = '';
    public string $current_password      = '';
    public string $password              = '';
    public string $password_confirmation = '';

    // ── Profile ───────────────────────────────────────────────────────────────
    public string $job_title = '';
    public string $phone     = '';
    public string $bio       = '';
    public $avatarFile       = null;
    public $cvFile           = null;

    // ── Address ───────────────────────────────────────────────────────────────
    public string $address     = '';
    public string $city        = '';
    public string $state       = '';
    public string $country     = '';
    public string $postal_code = '';

    // ── Social Media ──────────────────────────────────────────────────────────
    public string $website   = '';
    public string $github    = '';
    public string $linkedin  = '';
    public string $twitter   = '';
    public string $instagram = '';
    public string $youtube   = '';
    public string $facebook  = '';
    public string $tiktok    = '';
    public string $dribbble  = '';
    public string $behance   = '';

    // ─────────────────────────────────────────────────────────────────────────

    public function mount(): void
    {
        $user    = Auth::user();
        $profile = $user->getOrCreateProfile();

        // Account
        $this->name     = $user->name;
        $this->username = $user->username ?? '';
        $this->email    = $user->email;

        // Profile
        $this->job_title = $profile->job_title ?? '';
        $this->phone     = $profile->phone ?? '';
        $this->bio       = $profile->bio ?? '';

        // Address
        $this->address     = $profile->address ?? '';
        $this->city        = $profile->city ?? '';
        $this->state       = $profile->state ?? '';
        $this->country     = $profile->country ?? '';
        $this->postal_code = $profile->postal_code ?? '';

        // Social media
        $this->website   = $profile->website ?? '';
        $this->github    = $profile->github ?? '';
        $this->linkedin  = $profile->linkedin ?? '';
        $this->twitter   = $profile->twitter ?? '';
        $this->instagram = $profile->instagram ?? '';
        $this->youtube   = $profile->youtube ?? '';
        $this->facebook  = $profile->facebook ?? '';
        $this->tiktok    = $profile->tiktok ?? '';
        $this->dribbble  = $profile->dribbble ?? '';
        $this->behance   = $profile->behance ?? '';
    }

    // ── Save Account ──────────────────────────────────────────────────────────
    public function saveAccount(): void
    {
        $user = Auth::user();

        $this->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email'    => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required'     => 'Name is required.',
            'username.required' => 'Username is required.',
            'username.unique'   => 'Username is already taken.',
            'email.required'    => 'Email is required.',
            'email.unique'      => 'Email is already registered.',
        ]);

        $user->update([
            'name'     => $this->name,
            'username' => $this->username,
            'email'    => $this->email,
        ]);

        $this->dispatch('toast', message: 'Account updated successfully.', type: 'success');
    }

    // ── Change Password ───────────────────────────────────────────────────────
    public function changePassword(): void
    {
        $this->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Current password is required.',
            'password.required'         => 'New password is required.',
            'password.confirmed'        => 'Password confirmation does not match.',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Current password is incorrect.');
            return;
        }

        $user->update(['password' => Hash::make($this->password)]);

        $this->current_password      = '';
        $this->password              = '';
        $this->password_confirmation = '';

        $this->dispatch('toast', message: 'Password changed successfully.', type: 'success');
    }

    // ── Save Profile ──────────────────────────────────────────────────────────
    public function saveProfile(): void
    {
        $this->validate([
            'job_title'   => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'bio'         => 'nullable|string|max:1000',
            'address'     => 'nullable|string|max:255',
            'city'        => 'nullable|string|max:100',
            'state'       => 'nullable|string|max:100',
            'country'     => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'website'     => 'nullable|url|max:255',
            'github'      => 'nullable|url|max:255',
            'linkedin'    => 'nullable|url|max:255',
            'twitter'     => 'nullable|url|max:255',
            'instagram'   => 'nullable|url|max:255',
            'youtube'     => 'nullable|url|max:255',
            'facebook'    => 'nullable|url|max:255',
            'tiktok'      => 'nullable|url|max:255',
            'dribbble'    => 'nullable|url|max:255',
            'behance'     => 'nullable|url|max:255',
            'avatarFile' => 'nullable|image|max:5120',
            'cvFile'      => 'nullable|mimes:pdf|max:5120',
        ], [
            'website.url'      => 'Website must be a valid URL (include https://).',
            'github.url'       => 'GitHub must be a valid URL.',
            'linkedin.url'     => 'LinkedIn must be a valid URL.',
            'twitter.url'      => 'Twitter must be a valid URL.',
            'instagram.url'    => 'Instagram must be a valid URL.',
            'youtube.url'      => 'YouTube must be a valid URL.',
            'facebook.url'     => 'Facebook must be a valid URL.',
            'tiktok.url'       => 'TikTok must be a valid URL.',
            'dribbble.url'     => 'Dribbble must be a valid URL.',
            'behance.url'      => 'Behance must be a valid URL.',
            'avatarFile.image' => 'File must be an image.',
            'avatarFile.max'   => 'Image must not exceed 1MB.',
            'cvFile.mimes'     => 'CV must be a PDF file.',
            'cvFile.max'       => 'CV must not exceed 5MB.',
        ]);

        $user    = Auth::user();
        $profile = $user->getOrCreateProfile();

        // Handle avatar — tetap di tabel users
        if ($this->avatarFile) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $this->avatarFile->store('avatars', 'public');
            $user->save();
        }

        // Handle CV
        $cvPath = $profile->cv;
        if ($this->cvFile) {
            if ($cvPath) Storage::disk('public')->delete($cvPath);
            $cvPath = $this->cvFile->store('cv', 'public');
        }

        $profile->update([
            'job_title'   => $this->job_title,
            'phone'       => $this->phone,
            'bio'         => $this->bio,
            'address'     => $this->address,
            'city'        => $this->city,
            'state'       => $this->state,
            'country'     => $this->country,
            'postal_code' => $this->postal_code,
            'website'     => $this->website,
            'github'      => $this->github,
            'linkedin'    => $this->linkedin,
            'twitter'     => $this->twitter,
            'instagram'   => $this->instagram,
            'youtube'     => $this->youtube,
            'facebook'    => $this->facebook,
            'tiktok'      => $this->tiktok,
            'dribbble'    => $this->dribbble,
            'behance'     => $this->behance,
            'cv'          => $cvPath,
        ]);

        $this->avatarFile = null;
        $this->cvFile     = null;

        $this->dispatch('toast', message: 'Profile updated successfully.', type: 'success');
    }

    // ── Delete CV ─────────────────────────────────────────────────────────────
    public function deleteCv(): void
    {
        $profile = Auth::user()->getOrCreateProfile();

        if ($profile->cv) {
            Storage::disk('public')->delete($profile->cv);
            $profile->update(['cv' => null]);
        }

        $this->dispatch('toast', message: 'CV deleted.', type: 'warning');
    }

    // ─────────────────────────────────────────────────────────────────────────

    public function render()
    {
        $user = Auth::user()->load('profile');

        return view('livewire.admin.profile-settings', [
            'user'    => $user,
            'profile' => $user->getOrCreateProfile(),
        ]);
    }
}