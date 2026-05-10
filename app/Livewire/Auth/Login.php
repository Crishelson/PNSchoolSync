<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public ?string $email = '';
    public ?string $password = '';

    public function login()
    {
        if (Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {

            request()->session()->regenerate();

            $this->reset();

            return redirect()->intended('/app/dashboard');
        }

        $this->addError('email', 'Credenciais inválidas');
        $this->reset('password');
        
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
