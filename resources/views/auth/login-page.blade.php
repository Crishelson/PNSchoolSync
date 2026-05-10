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
    <div class="w-full lg:w-1/3 flex items-center justify-center bg-base-300 p-8">
        @livewire('auth.login')
    </div>
@endsection
