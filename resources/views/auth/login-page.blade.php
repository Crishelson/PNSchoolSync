@extends('layouts.auth')
@section('content')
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
    <div class="w-full lg:w-1/3 flex flex-col items-center justify-center bg-base-300 p-8">
        @livewire('auth.login')
        <div class="flex justify-center inset-x-0 bottom-0 w-full">
            <div class="flex text-xs opacity-60 gap-2 mt-1">
                <span>&copy; 2026 PNSchoolSync. Todos os direitos reservados.</span> — <span>{{ config('app.version') }}</span>
            </div>
        </div>
    </div>
@endsection
