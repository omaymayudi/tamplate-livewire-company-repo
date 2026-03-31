<?php


use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;




Route::get('/', Login::class)
    ->name('login')
    ->middleware('guest');
 
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');
 
// ── ADMIN ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('/admin/users', \App\Livewire\Admin\UserManagement::class)->name('admin.users');
    Route::get('/admin/company', \App\Livewire\Admin\CompanySetting::class)->name('admin.settings.company');
    Route::get('/admin/profile', \App\Livewire\Admin\ProfileSettings::class)->name('admin.profile');
    // Route::get('/admin', fn() => redirect()->route('admin.portfolio'));

});
