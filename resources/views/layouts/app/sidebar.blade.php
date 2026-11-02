
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-[#f3f7f2] text-[#17251c]">

    {{-- Navbar principal --}}
    <header class="sticky top-0 z-50 border-b border-[#dce7dc] bg-white/95 backdrop-blur">

        <div class="mx-auto flex min-h-[72px] max-w-[1400px] items-center gap-6 px-5 lg:px-8">

            {{-- Logo --}}
            <a
                href="{{ route('dashboard') }}"
                class="flex shrink-0 items-center gap-2"
            >
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#087f3e] text-xl text-white shadow-sm"
                >
                    🛒
                </div>

                <span class="text-xl font-bold tracking-tight text-[#101b14]">
                    Compara<span class="text-[#087f3e]">Market</span>
                </span>
            </a>


            {{-- Navegación escritorio --}}
            <nav class="hidden items-center gap-1 lg:flex">

                {{-- Inicio --}}
                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition
                    {{ request()->routeIs('dashboard')
                        ? 'bg-[#e8f4eb] text-[#087f3e]'
                        : 'text-[#536158] hover:bg-[#f1f5f1] hover:text-[#087f3e]' }}"
                >
                    Inicio
                </a>

                {{-- Productos --}}
                <a
                    href="{{ route('productos.index') }}"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition
                    {{ request()->routeIs('productos.*')
                        ? 'bg-[#e8f4eb] text-[#087f3e]'
                        : 'text-[#536158] hover:bg-[#f1f5f1] hover:text-[#087f3e]' }}"
                >
                    Productos
                </a>

                {{-- Sucursales --}}
                <a
                    href="{{ route('sucursales.index') }}"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition
                    {{ request()->routeIs('sucursales.*')
                        ? 'bg-[#e8f4eb] text-[#087f3e]'
                        : 'text-[#536158] hover:bg-[#f1f5f1] hover:text-[#087f3e]' }}"
                >
                    Sucursales
                </a>

            </nav>


            {{-- Espacio --}}
            <div class="flex-1"></div>


            {{-- Favoritos --}}
            <button
                type="button"
                class="hidden h-10 w-10 items-center justify-center rounded-full text-xl text-[#536158] transition hover:bg-[#f1f5f1] hover:text-[#087f3e] sm:flex"
                title="Favoritos"
            >
                ♡
            </button>


            {{-- Usuario autenticado / visitante --}}
            @auth

                <details class="relative">

                    <summary
                        class="flex cursor-pointer list-none items-center gap-2 rounded-full p-1 pr-2 transition hover:bg-[#f1f5f1]"
                    >

                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-[#087f3e] text-sm font-bold text-white"
                        >
                            {{ auth()->user()->initials() }}
                        </div>

                        <span class="hidden max-w-[150px] truncate text-sm font-semibold text-[#26352c] md:block">
                            {{ auth()->user()->correo }}
                        </span>

                        <span class="text-xs text-[#68756c]">
                            ▼
                        </span>

                    </summary>


                    {{-- Menú usuario --}}
                    <div
                        class="absolute right-0 mt-3 w-64 rounded-xl border border-[#dce7dc] bg-white p-2 shadow-xl"
                    >

                        <div class="border-b border-[#e8eee8] px-3 py-3">

                            <p class="truncate text-sm font-semibold text-[#17251c]">
                                {{ auth()->user()->correo }}
                            </p>

                            <p class="mt-1 text-xs text-[#68756c]">
                                {{ auth()->user()->rol?->nombre ?? 'usuario' }}
                            </p>

                        </div>


                        {{-- Configuración --}}
                        <a
                            href="{{ route('profile.edit') }}"
                            class="mt-1 block rounded-lg px-3 py-2 text-sm font-medium text-[#536158] hover:bg-[#f1f5f1] hover:text-[#087f3e]"
                        >
                            ⚙ Configuración
                        </a>


                        {{-- Cerrar sesión --}}
                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="mt-1 w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-[#9a4542] hover:bg-[#fff1ef]"
                            >
                                ↪ Cerrar sesión
                            </button>

                        </form>

                    </div>

                </details>

            @else

                {{-- Acceso para visitantes --}}
                <div class="flex items-center gap-2">

                    <a
                        href="{{ route('login') }}"
                        class="rounded-xl border border-[#d9e3d5] bg-white px-3 py-2 text-sm font-semibold text-[#34402b] transition hover:bg-[#f1f6ee] sm:px-4"
                    >
                        Iniciar sesión
                    </a>

                    @if (Route::has('register'))

                        <a
                            href="{{ route('register') }}"
                            class="rounded-xl bg-[#087f3e] px-3 py-2 text-sm font-semibold text-white transition hover:bg-[#066d35] sm:px-4"
                        >
                            Registrarse
                        </a>

                    @endif

                </div>

            @endauth

        </div>


        {{-- Navegación móvil --}}
        <div class="border-t border-[#edf2ed] bg-white lg:hidden">

            <nav class="mx-auto flex max-w-[1400px] gap-1 overflow-x-auto px-5 py-2">

                {{-- Inicio --}}
                <a
                    href="{{ route('dashboard') }}"
                    class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition
                    {{ request()->routeIs('dashboard')
                        ? 'bg-[#e8f4eb] text-[#087f3e]'
                        : 'text-[#536158] hover:bg-[#f1f5f1]' }}"
                >
                    Inicio
                </a>


                {{-- Productos --}}
                <a
                    href="{{ route('productos.index') }}"
                    class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition
                    {{ request()->routeIs('productos.*')
                        ? 'bg-[#e8f4eb] text-[#087f3e]'
                        : 'text-[#536158] hover:bg-[#f1f5f1]' }}"
                >
                    Productos
                </a>


                {{-- Sucursales --}}
                <a
                    href="{{ route('sucursales.index') }}"
                    class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition
                    {{ request()->routeIs('sucursales.*')
                        ? 'bg-[#e8f4eb] text-[#087f3e]'
                        : 'text-[#536158] hover:bg-[#f1f5f1]' }}"
                >
                    Sucursales
                </a>

            </nav>

        </div>

    </header>


    {{-- Contenido --}}
    <main class="mx-auto min-h-[calc(100vh-72px)] max-w-[1400px] px-5 py-8 lg:px-8">

        {{ $slot }}

    </main>


    {{-- Toast --}}
    @persist('toast')

        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>

    @endpersist


    @fluxScripts

</body>

</html>
