<div x-data="{ open: false }" class="relative z-50">

    <div
        @click="open = true"
        class="btn btn-primary btn-ghost btn-circle"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-content" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </div>

    <div
        x-show="open"
        x-transition.opacity
        @click="open = false"
        class="fixed inset-0 bg-black/65 backdrop-blur-sm"
    ></div>

    <aside
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed top-0 left-0 h-screen w-72 bg-primary shadow-2xl p-6"
    >

        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl text-primary-content font-bold">
                PNSchoolSync
            </h2>

            <button
                @click="open = false"
                class="btn btn-sm btn-circle text-primary-content btn-ghost"
            >
                ✕
            </button>
        </div>

        <nav class="flex flex-col gap-2">

            @foreach (config('modules') as $module)
                @if(auth()->user()->hasRole($module['roles']))

                    <a
                        href="{{ route($module['route']) }}"
                        class="flex items-center gap-3 py-2 text-primary-content rounded-lg hover:bg-primary/10 transition-colors"
                    >

                        <x-dynamic-component :component="'icons.' . $module['icon']"/>

                        <span class="text-sm font-medium">
                        {{ $module['name'] }}
                        </span>
                    </a>
                @endif
            @endforeach

        </nav>
        <div class="flex justify-end relative ">
            <livewire:components.logout/>
        </div>
    </aside>

</div>
