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
            <div class="navbar bg-base-100 border-b border-base-300">
                <div class="flex-1">
                    <span class="text-xl font-bold">
                        PNSchoolSync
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
