<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ $theme ?? 'pnschool' }}">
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
        <div class="flex flex-col text-start justify-end">
            <p class="text-base-content">
                O PN SchoolSync é um portal desenvolvido para centralizar a comunicação entre a escola e seus alunos.
                Aqui você encontra comunicados oficiais, materiais de apoio, boletim de notas, registros de frequência e muito mais — tudo em um só lugar,
                de forma prática e acessível.
            </p>
        </div>
    </div>
    <div class="w-full lg:w-1/3 flex items-center justify-center bg-base-300 p-8">
        <div class="w-full max-w-md">
            <h2 class="text-2xl font-medium mb-2 text-start">
                Login
            </h2>
            <form wire:submit.prevent="login">
                <div>
                    <label class="label" for="email">
                        <span class="label-text text-base-content">Email</span>
                    </label>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 absolute mt-3 ml-4">
                        <path d="M4 22C4 17.5817 7.58172 14 12 14C16.4183 14 20 17.5817 20 22H18C18 18.6863 15.3137 16 12 16C8.68629 16 6 18.6863 6 22H4ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11Z"></path>
                    </svg>
                    <input
                        wire:model="email"
                        type="email"
                        placeholder="Digite seu email"
                        id="email"
                        class="input input-primary rounded-full pl-12 w-full shadow-md"
                    />
                </div>
                <div class="mb-6">
                    <label class="label" for="password">
                        <span class="label-text text-base-content">Senha</span>
                    </label>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 absolute mt-3 ml-4">
                        <path d="M19 10H20C20.5523 10 21 10.4477 21 11V21C21 21.5523 20.5523 22 20 22H4C3.44772 22 3 21.5523 3 21V11C3 10.4477 3.44772 10 4 10H5V9C5 5.13401 8.13401 2 12 2C15.866 2 19 5.13401 19 9V10ZM5 12V20H19V12H5ZM11 14H13V18H11V14ZM17 10V9C17 6.23858 14.7614 4 12 4C9.23858 4 7 6.23858 7 9V10H17Z"></path>
                    </svg>
                    <input
                        wire:model="password"
                        type="password"
                        placeholder="Digite sua senha"
                        id="password"
                        class="input input-primary rounded-full pl-12 w-full shadow-md"
                    />
                </div>
                <button class="btn btn-primary w-full rounded-full text-base-100 shadow-md" type="submit">
                    Entrar
                </button>
                <div class="text-center mt-4 text-sm opacity-70">
                    Esqueceu sua senha?
                </div>
            </form>
        </div>
    </div>
</div>
@livewireScripts
</body>
</html>
