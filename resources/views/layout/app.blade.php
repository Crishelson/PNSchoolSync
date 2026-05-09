<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'PNSchoolSync' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="min-h-screen bg-base-200">

    <div class="drawer lg:drawer-open">

        <input id="sidebar" type="checkbox" class="drawer-toggle" />


        <div class="drawer-content flex flex-col">


            <div class="navbar bg-base-100 border-b border-base-300">

                <div class="flex-none lg:hidden">
                    <label for="sidebar" class="btn btn-square btn-ghost">
                        ☰
                    </label>
                </div>

                <div class="flex-1">
                    <span class="text-xl font-bold">
                        PNSchoolSync
                    </span>
                </div>

            </div>


            <main class="p-6">
                {{ $slot }}
            </main>

        </div>

        
        <div class="drawer-side">

            <label for="sidebar" class="drawer-overlay"></label>

            <aside class="w-64 min-h-full bg-base-100 border-r border-base-300">

                <div class="p-4 text-2xl font-bold">
                    PNSchoolSync
                </div>

                <ul class="menu p-4">

                    <li>
                        <a href="/">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="/students">
                            Alunos
                        </a>
                    </li>

                    <li>
                        <a href="/teachers">
                            Professores
                        </a>
                    </li>

                </ul>

            </aside>

        </div>

    </div>

    @livewireScripts
</body>

</html>
