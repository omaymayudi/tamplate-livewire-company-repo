<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Login')]
#[Layout('layouts.guest')]
class Login extends Component
{
    public string $login    = ''; // email atau username
    public string $password = '';
    public bool   $remember = false;

    public function render()
    {
        return view('livewire.auth.login');
    }

public function authenticate(): void
{
    $this->validate([
        'login'    => 'required|string',
        'password' => 'required|string',
    ]);

    $field = filter_var($this->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    if (!Auth::attempt([$field => $this->login, 'password' => $this->password], $this->remember)) {
        $this->addError('login', 'These credentials do not match our records.');
        return;
    }

    // ✅ Hapus session()->regenerate() dari sini
    // session()->regenerate(); ← HAPUS INI

    $user = auth()->user();

    \Log::info('Login berhasil', [
        'user_id' => $user->id,
        'hasRole' => $user->hasRole('admin'),
    ]);

    if ($user->hasRole('admin')) {
        $this->redirect(route('admin.dashboard'), navigate: true);
    } else {
        $this->addError('login', 'Anda tidak memiliki akses.');
    }
}
}