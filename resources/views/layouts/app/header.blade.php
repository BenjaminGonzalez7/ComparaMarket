<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">

    {{-- ================================= --}}
    {{-- HEADER --}}
    {{-- ================================= --}}

    <flux:header
        container
        class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900"
    >

        {{-- Botón menú móvil --}}
        <flux:sidebar.toggle
            class="lg:hidden mr-2"
            icon="bars-2"
            inset="left"
        />


        {{-- Logo --}}
        <x-app-logo
            href="{{ route('dashboard') }}"
        />


        {{-- ================================= --}}
        {{-- NAVEGACIÓN ESCRITORIO --}}
        {{-- ================================= --}}

        <nav class="flex items-center gap-1 -mb-px max-lg:hidden ml-6">

           {{-- Inicio --}}
<a
    href="{{ route('dashboard') }}"
    class="rounded-lg px-4 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-700' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}"
>
    Inicio
</a>

            {{-- Comparar precios --}}
            <a
                href="{{ url('/dashboard') }}"
                class="rounded-lg px-4 py-2 text-sm font-medium transition
                {{ request()->routeIs('dashboard') ? 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}"
            >
                Comparar precios
            </a>


           {{-- Productos --}}
<a
    href="/productos"
    class="rounded-lg px-4 py-2 text-sm font-medium transition {{ request()->routeIs('productos.*') ? 'bg-green-50 text-green-700' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}"
>
    Productos
</a>

        {{-- Sucursales --}}
@if (Route::has('sucursales.index'))

    <a
        href="{{ route('sucursales.index') }}"
        class="rounded-lg px-4 py-2 text-sm font-medium transition {{ request()->routeIs('sucursales.*') ? 'bg-green-50 text-green-700' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}"
    >
        Sucursales
    </a>

@endif


            {{-- ================================= --}}
            {{-- ADMINISTRACIÓN --}}
            {{-- ================================= --}}

            @if (auth()->check())

                <div class="relative flex items-center">

                    <details class="group">

                        <summary
                            class="flex cursor-pointer list-none items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900"
                        >

                            <span>
                                Administración
                            </span>

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 transition-transform duration-200 group-open:rotate-180"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>

                        </summary>


                        {{-- Menú desplegable --}}
                        <div
                            class="absolute left-0 top-full z-50 mt-2 w-64 rounded-xl border border-zinc-200 bg-white p-2 shadow-xl"
                        >

                            <div class="px-3 pb-2 pt-1">

                                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-400">
                                    Panel de administración
                                </p>

                            </div>


                            {{-- Administrar productos --}}
                            <a
                                href="{{ url('/admin/productos') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-3 transition hover:bg-green-50"
                            >

                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600"
                                >

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                        />
                                    </svg>

                                </div>


                                <div>

                                    <p class="text-sm font-semibold text-zinc-800">
                                        Administrar productos
                                    </p>

                                    <p class="text-xs text-zinc-500">
                                        Crear, editar y activar productos
                                    </p>

                                </div>

                            </a>


                            {{-- Administrar sucursales --}}
                            <a
                                href="{{ url('/admin/sucursales') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-3 transition hover:bg-green-50"
                            >

                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600"
                                >

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6M9 10h.01M12 10h.01M15 10h.01"
                                        />
                                    </svg>

                                </div>


                                <div>

                                    <p class="text-sm font-semibold text-zinc-800">
                                        Administrar sucursales
                                    </p>

                                    <p class="text-xs text-zinc-500">
                                        Crear, editar y activar sucursales
                                    </p>

                                </div>

                            </a>

                        </div>

                    </details>

                </div>

            @endif

        </nav>


        <flux:spacer />


        {{-- ================================= --}}
        {{-- OPCIONES DERECHA --}}
        {{-- ================================= --}}

        <flux:navbar
            class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!"
        >

            {{-- Buscar --}}
            <flux:tooltip
                :content="__('Search')"
                position="bottom"
            >

                <flux:navbar.item
                    class="!h-10 [&>div>svg]:size-5"
                    icon="magnifying-glass"
                    href="#"
                    :label="__('Search')"
                />

            </flux:tooltip>


            {{-- Repositorio --}}
            <flux:tooltip
                :content="__('Repository')"
                position="bottom"
            >

                <flux:navbar.item
                    class="h-10 max-lg:hidden [&>div>svg]:size-5"
                    icon="folder-git-2"
                    href="https://github.com/laravel/livewire-starter-kit"
                    target="_blank"
                    :label="__('Repository')"
                />

            </flux:tooltip>


            {{-- Documentación --}}
            <flux:tooltip
                :content="__('Documentation')"
                position="bottom"
            >

                <flux:navbar.item
                    class="h-10 max-lg:hidden [&>div>svg]:size-5"
                    icon="book-open-text"
                    href="https://laravel.com/docs/starter-kits#livewire"
                    target="_blank"
                    :label="__('Documentation')"
                />

            </flux:tooltip>

        </flux:navbar>


        {{-- Usuario --}}
        <x-desktop-user-menu />

    </flux:header>


    {{-- ================================= --}}
    {{-- MENÚ MÓVIL --}}
    {{-- ================================= --}}

    <flux:sidebar
        collapsible="mobile"
        sticky
        class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900"
    >

        <flux:sidebar.header>

            <x-app-logo
                :sidebar="true"
                href="{{ route('dashboard') }}"
            />

            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2"
            />

        </flux:sidebar.header>


        <flux:sidebar.nav>

            <flux:sidebar.group :heading="__('Plataforma')">

                {{-- Inicio --}}
                <flux:sidebar.item
                    icon="layout-grid"
                    href="{{ url('/dashboard') }}"
                >
                    Inicio
                </flux:sidebar.item>


                {{-- Productos --}}
                @if (Route::has('productos.index'))

                    <flux:sidebar.item
                        href="{{ url('/productos') }}"
                    >
                        Productos
                    </flux:sidebar.item>

                @endif


                {{-- Sucursales --}}
                @if (Route::has('sucursales.index'))

                    <flux:sidebar.item
                        href="{{ url('/sucursales') }}"
                    >
                        Sucursales
                    </flux:sidebar.item>

                @endif


                {{-- Administración --}}
                @if (auth()->check())

                    <div class="mt-3 border-t border-zinc-200 pt-3">

                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wide text-zinc-400">
                            Administración
                        </p>


                        {{-- Administrar productos --}}
                        <flux:sidebar.item
                            href="{{ url('/admin/productos') }}"
                        >
                            Administrar productos
                        </flux:sidebar.item>


                        {{-- Administrar sucursales --}}
                        <flux:sidebar.item
                            href="{{ url('/admin/sucursales') }}"
                        >
                            Administrar sucursales
                        </flux:sidebar.item>

                    </div>

                @endif

            </flux:sidebar.group>

        </flux:sidebar.nav>


        <flux:spacer />


        {{-- Enlaces inferiores --}}
        <flux:sidebar.nav>

            <flux:sidebar.item
                icon="folder-git-2"
                href="https://github.com/laravel/livewire-starter-kit"
                target="_blank"
            >
                {{ __('Repository') }}
            </flux:sidebar.item>


            <flux:sidebar.item
                icon="book-open-text"
                href="https://laravel.com/docs/starter-kits#livewire"
                target="_blank"
            >
                {{ __('Documentation') }}
            </flux:sidebar.item>

        </flux:sidebar.nav>

    </flux:sidebar>


    {{-- ================================= --}}
    {{-- CONTENIDO --}}
    {{-- ================================= --}}

    {{ $slot }}


    {{-- ================================= --}}
    {{-- TOAST --}}
    {{-- ================================= --}}

    @persist('toast')

        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>

    @endpersist


    @fluxScripts

</body>
</html>