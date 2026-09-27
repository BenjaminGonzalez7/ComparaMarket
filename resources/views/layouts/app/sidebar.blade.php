<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-white dark:bg-zinc-800">

        <flux:sidebar
            sticky
            collapsible="mobile"
            class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900"
        >

            <flux:sidebar.header>

                <x-app-logo
                    :sidebar="true"
                    href="{{ route('dashboard') }}"
                    wire:navigate
                />

                <flux:sidebar.collapse class="lg:hidden" />

            </flux:sidebar.header>


            {{-- Navegación principal --}}
            <flux:sidebar.nav>

                {{-- Opciones generales --}}
                <flux:sidebar.group :heading="__('Platform')" class="grid">

                    {{-- Dashboard --}}
                    <flux:sidebar.item
                        icon="home"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        wire:navigate
                    >
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>


                    {{-- Sucursales --}}
                    <flux:sidebar.item
                        icon="building-storefront"
                        :href="route('sucursales.index')"
                        :current="request()->routeIs('sucursales.*')"
                        wire:navigate
                    >
                        {{ __('Sucursales') }}
                    </flux:sidebar.item>

                </flux:sidebar.group>


                {{-- Opciones exclusivas para administradores --}}
                @if (auth()->user()->esAdministrador())

                    <flux:sidebar.group
                        :heading="__('Administración')"
                        class="grid"
                    >

                        {{-- Administrar productos --}}
                        <flux:sidebar.item
                            icon="cube"
                            :href="route('admin.productos.index')"
                            :current="request()->routeIs('admin.productos.*')"
                            wire:navigate
                        >
                            {{ __('Administrar productos') }}
                        </flux:sidebar.item>


                        {{-- Administrar sucursales --}}
                        <flux:sidebar.item
                            icon="building-office-2"
                            :href="route('admin.sucursales.index')"
                            :current="request()->routeIs('admin.sucursales.*')"
                            wire:navigate
                        >
                            {{ __('Administrar sucursales') }}
                        </flux:sidebar.item>

                    </flux:sidebar.group>

                @endif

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


            {{-- Menú del usuario en escritorio --}}
            <x-desktop-user-menu
                class="hidden lg:block"
                :name="auth()->user()->correo"
            />

        </flux:sidebar>


        {{-- Menú del usuario en dispositivos móviles --}}
        <flux:header class="lg:hidden">

            <flux:sidebar.toggle
                class="lg:hidden"
                icon="bars-2"
                inset="left"
            />

            <flux:spacer />


            <flux:dropdown position="top" align="end">

                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />


                <flux:menu>

                    {{-- Información del usuario --}}
                    <flux:menu.radio.group>

                        <div class="p-0 text-sm font-normal">

                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">

                                <flux:avatar
                                    :name="auth()->user()->correo"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">

                                    {{-- Correo --}}
                                    <flux:heading class="truncate">
                                        {{ auth()->user()->correo }}
                                    </flux:heading>

                                    {{-- Rol --}}
                                    <flux:text class="truncate">
                                        {{ auth()->user()->rol?->nombre ?? 'usuario' }}
                                    </flux:text>

                                </div>

                            </div>

                        </div>

                    </flux:menu.radio.group>


                    <flux:menu.separator />


                    {{-- Configuración --}}
                    <flux:menu.radio.group>

                        <flux:menu.item
                            :href="route('profile.edit')"
                            icon="cog"
                            wire:navigate
                        >
                            {{ __('Settings') }}
                        </flux:menu.item>

                    </flux:menu.radio.group>


                    <flux:menu.separator />


                    {{-- Cerrar sesión --}}
                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="w-full"
                    >

                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>

                    </form>

                </flux:menu>

            </flux:dropdown>

        </flux:header>


        {{ $slot }}


        @persist('toast')

            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>

        @endpersist


        @fluxScripts

    </body>

</html>