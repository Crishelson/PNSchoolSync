<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ $theme ?? 'pnschool' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">

    <title>{{ $title ?? 'PNSchoolSync' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="min-h-screen bg-base-200">
    <div class="drawer lg:drawer-open">
        <input id="sidebar" type="checkbox" class="drawer-toggle" />
        <div class="drawer-content flex flex-col">
            <div class="navbar bg-primary text-primary-content border-b border-base-300">
                <x-sidebar />
                <div class="flex-1 flex justify-between gap-4">
                    <span class="text-md md:text-lg lg:text-xl font-bold">
                        PNSchoolSync
                    </span>
                    <span class="text-xs text-primary-content sm:text-sm md:text-md text-medium pr-6">
                        Bem-vindo, <span class="font-semibold">{{ auth()->user()->name }}</span>!
                    </span>
                </div>
            </div>
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
