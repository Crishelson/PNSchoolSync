<?php

namespace App\Livewire\Auth;

use Livewire\Component;

new class extends Component
{
    public $email;
    public $password;

    public function login()
    {
        // Implement your login logic here
        // For example, you can use Laravel's Auth facade to attempt login
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            // Login successful, redirect to dashboard or intended page
            return redirect()->intended('dashboard');
        } else {
            // Login failed, you can add error handling here
            session()->flash('error', 'Invalid email or password.');
        }
    }

    public function render()
    {
        return view('components.login-page');
    }
};
?>

<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ $theme ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PNSchoolSync</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body>
<div class="min-h-screen flex">
    <div class="hidden lg:flex flex-col w-2/3 bg-base-200 p-8">
        <div class="text-start w-full h-full">
            <h1 class="text-2xl font-bold pb-2">
                PN SchoolSync
            </h1>
        </div>
        <div class="flex  flex-col text-start justify-end">
            <p class="opacity-70">
                O PN SchoolSync é um portal desenvolvido para centralizar a comunicação entre a escola e seus alunos.
                Aqui você encontra comunicados oficiais, materiais de apoio, boletim de notas, registros de frequência e muito mais — tudo em um só lugar,
                de forma prática e acessível.
            </p>
        </div>
    </div>
    <div class="w-full lg:w-1/3 flex items-center justify-center bg-base-300 p-8">
        <div class="w-full max-w-md">
            <h2 class="text-3xl font-bold mb-6 text-start">
                Login
            </h2>
            <form class="space-y-4">
                <div>
                    <label class="label">
                        <span class="label-text text-base-content">Email</span>
                    </label>
                    <input
                        type="email"
                        placeholder="Digite seu email"
                        class="input input-bordered rounded-lg opacity-50 p-4 w-full"
                    />
                </div>
                <div>
                    <label class="label">
                        <span class="label-text text-base-content">Senha</span>
                    </label>
                    <input
                        type="password"
                        placeholder="Digite sua senha"
                        class="input input-bordered rounded-lg opacity-50 p-4 w-full"
                    />
                </div>
                <button class="btn bg-green-600 text-white shadow-lg rounded-lg w-full mt-4">
                    Entrar
                </button>
                <div class="text-center mt-4 text-sm opacity-70">
                    Esqueceu sua senha?
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

