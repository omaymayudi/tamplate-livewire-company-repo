<?php

use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;

// ── Auth ──────────────────────────────────────────────────────────────
Route::get('/', Login::class)
    ->name('login')
    ->middleware('guest');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

// ── Admin ─────────────────────────────────────────────────────────────
$allRoles = 'admin|presdir|manager|purchasing|finance|warehouse|supplier';

Route::middleware(['auth', "role:{$allRoles}"])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/profile', \App\Livewire\Admin\ProfileSettings::class)->name('profile');

    // ── Master Data (admin only) ───────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', \App\Livewire\Admin\UserManagement::class)->name('users');
        Route::get('/settings/company', \App\Livewire\Admin\CompanySetting::class)->name('settings.company');
    });

});