<flux:dropdown position="bottom" align="start">

    {{-- Perfil mostrado en la parte inferior del sidebar --}}
    <flux:sidebar.profile
        :name="auth()->user()->correo"
        :initials="auth()->user()->initials()"
        icon:trailing="chevrons-up-down"
        data-test="sidebar-menu-button"
    />


    <flux:menu>

        {{-- Información del usuario --}}
        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">

            <flux:avatar
                :name="auth()->user()->correo"
                :initials="auth()->user()->initials()"
            />

            <div class="grid flex-1 text-start text-sm leading-tight">

                <flux:heading class="truncate">
                    {{ auth()->user()->correo }}
                </flux:heading>

                <flux:text class="truncate">
                    {{ auth()->user()->rol?->nombre ?? 'usuario' }}
                </flux:text>

            </div>

        </div>


        <flux:menu.separator />


        <flux:menu.radio.group>

            {{-- Configuración --}}
            <flux:menu.item
                :href="route('profile.edit')"
                icon="cog"
                wire:navigate
            >
                {{ __('Settings') }}
            </flux:menu.item>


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

        </flux:menu.radio.group>

    </flux:menu>

</flux:dropdown>