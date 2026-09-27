<x-layouts::auth :title="__('Iniciar sesión')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Iniciar sesión')"
            :description="__('Ingresa tu correo y contraseña para acceder a ComparaMarket')"
        />

        <!-- Estado de sesión -->
        <x-auth-session-status
            class="text-center"
            :status="session('status')"
        />

        <form
            method="POST"
            action="{{ route('login.store') }}"
            class="flex flex-col gap-6"
        >
            @csrf

            <!-- Correo electrónico -->
            <flux:input
                name="correo"
                :label="__('Correo electrónico')"
                :value="old('correo')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="correo@ejemplo.com"
            />

            <!-- Contraseña -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Contraseña')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Contraseña')"
                    viewable
                />
            </div>

            <div class="flex items-center justify-end">
                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full"
                    data-test="login-button"
                >
                    {{ __('Iniciar sesión') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
            <span>{{ __('¿No tienes una cuenta?') }}</span>

            <flux:link :href="route('register')" wire:navigate>
                {{ __('Crear cuenta') }}
            </flux:link>
        </div>
    </div>
</x-layouts::auth>