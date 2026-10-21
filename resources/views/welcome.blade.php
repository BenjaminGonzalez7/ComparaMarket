<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-[#f3f7f2] text-[#17251c]">

    {{-- ========================================================= --}}
    {{-- NAVBAR --}}
    {{-- ========================================================= --}}

    <header class="border-b border-[#dce8dc] bg-white">

        <div class="mx-auto flex min-h-[72px] max-w-[1400px] items-center justify-between px-5 lg:px-10">

            {{-- Logo --}}
            <a
                href="{{ url('/') }}"
                class="flex items-center gap-3"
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


            {{-- Acciones de usuario --}}
            <div class="flex items-center gap-3">

                {{-- Iniciar sesión --}}
                <a
                    href="{{ route('login') }}"
                    class="hidden rounded-lg px-4 py-2 text-sm font-semibold text-[#536158] transition hover:bg-[#f1f5f1] hover:text-[#087f3e] sm:block"
                >
                    Iniciar sesión
                </a>


                {{-- Crear cuenta --}}
                <a
                    href="{{ route('register') }}"
                    class="rounded-lg bg-[#087f3e] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#076d35]"
                >
                    Crear cuenta
                </a>

            </div>

        </div>

    </header>


    {{-- ========================================================= --}}
    {{-- CONTENIDO PRINCIPAL --}}
    {{-- ========================================================= --}}

    <main class="mx-auto max-w-[1400px] px-5 py-8 lg:px-10 lg:py-10">

        <div class="grid gap-8 lg:grid-cols-2">


            {{-- ================================================= --}}
            {{-- PANEL IZQUIERDO --}}
            {{-- ================================================= --}}

            <section
                class="relative min-h-[620px] overflow-hidden rounded-[24px] border border-[#d5e6d7] bg-[#eaf7ed] shadow-sm"
            >

                {{-- Círculos decorativos superiores --}}
                <div
                    class="absolute -right-8 -top-10 h-32 w-32 rounded-full bg-[#d9c9c0]"
                ></div>

                <div
                    class="absolute right-16 top-24 h-24 w-24 rounded-full bg-[#ead7a5]"
                ></div>

                <div
                    class="absolute right-0 top-40 h-24 w-24 rounded-full bg-[#e7aa73]"
                ></div>


                {{-- Contenido --}}
                <div class="relative z-10 flex h-full flex-col px-8 py-10 lg:px-11 lg:py-11">

                    {{-- Título pequeño --}}
                    <div class="flex items-center gap-3">

                        <span
                            class="text-xs font-bold tracking-[0.18em] text-[#087f3e]"
                        >
                            COMPARA Y AHORRA
                        </span>

                        <span
                            class="h-px w-9 bg-[#087f3e]"
                        ></span>

                    </div>


                    {{-- Título principal --}}
                    <h1
                        class="mt-6 max-w-[550px] text-5xl font-bold leading-[1.05] tracking-tight text-[#10251a] lg:text-[54px]"
                    >
                        Haz tu compra
                        <br>
                        de forma más
                        <br>
                        <span class="text-[#087f3e]">
                            inteligente
                        </span>
                    </h1>


                    {{-- Descripción --}}
                    <p
                        class="mt-6 max-w-[540px] text-base leading-6 text-[#607267] lg:text-lg"
                    >
                        Compara precios entre supermercados, descubre nuevas opciones y
                        ahorra en tus compras del día a día.
                    </p>


                    {{-- Beneficios --}}
                    <div class="mt-8 space-y-5">


                        {{-- Beneficio 1 --}}
                        <div class="flex items-center gap-4">

                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#dff3e4] text-xl"
                            >
                                🔎
                            </div>

                            <div>

                                <p class="text-sm font-bold text-[#17251c] lg:text-base">
                                    Encuentra los mejores precios
                                </p>

                                <p class="mt-0.5 text-sm text-[#718078]">
                                    Compara entre distintas cadenas.
                                </p>

                            </div>

                        </div>


                        {{-- Beneficio 2 --}}
                        <div class="flex items-center gap-4">

                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#dff3e4] text-xl"
                            >
                                📊
                            </div>

                            <div>

                                <p class="text-sm font-bold text-[#17251c] lg:text-base">
                                    Compra informado
                                </p>

                                <p class="mt-0.5 text-sm text-[#718078]">
                                    Revisa precios y disponibilidad.
                                </p>

                            </div>

                        </div>


                        {{-- Beneficio 3 --}}
                        <div class="flex items-center gap-4">

                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#dff3e4] text-xl"
                            >
                                📍
                            </div>

                            <div>

                                <p class="text-sm font-bold text-[#17251c] lg:text-base">
                                    Cerca de ti
                                </p>

                                <p class="mt-0.5 text-sm text-[#718078]">
                                    Encuentra sucursales disponibles.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Ilustración inferior --}}
                    <div class="mt-auto pt-8">

                        <div class="relative h-36 overflow-hidden">

                            {{-- Círculo inferior izquierdo --}}
                            <div
                                class="absolute bottom-[-55px] left-[-45px] h-40 w-40 rounded-full bg-[#b9e6c1]"
                            ></div>


                            {{-- Círculo inferior derecho --}}
                            <div
                                class="absolute bottom-[-55px] right-[-25px] h-36 w-36 rounded-full bg-[#557a32]"
                            ></div>


                            {{-- Canasto --}}
                            <div
                                class="absolute bottom-[-15px] left-1/2 h-20 w-64 -translate-x-1/2 rounded-b-[35px] rounded-t-lg bg-[#12934e] shadow-lg"
                            >

                                {{-- Asa --}}
                                <div
                                    class="absolute -top-7 left-1/2 h-10 w-28 -translate-x-1/2 rounded-t-full border-[6px] border-b-0 border-[#0d7540]"
                                ></div>


                                {{-- Carrito --}}
                                <div
                                    class="absolute left-1/2 top-3 -translate-x-1/2 text-5xl"
                                >
                                    🛒
                                </div>

                            </div>


                            {{-- Productos decorativos --}}
                            <div
                                class="absolute bottom-12 left-[18%] text-4xl"
                            >
                                🥬
                            </div>

                            <div
                                class="absolute bottom-12 left-[32%] text-4xl"
                            >
                                🍅
                            </div>

                            <div
                                class="absolute bottom-10 left-[43%] text-4xl"
                            >
                                🍌
                            </div>

                            <div
                                class="absolute bottom-11 right-[32%] text-4xl"
                            >
                                🥛
                            </div>

                            <div
                                class="absolute bottom-10 right-[18%] text-4xl"
                            >
                                🥖
                            </div>

                        </div>

                    </div>

                </div>

            </section>


            {{-- ================================================= --}}
            {{-- PANEL DERECHO - LOGIN --}}
            {{-- ================================================= --}}

            <section
                class="flex min-h-[620px] items-center justify-center rounded-[24px] border border-[#dce8dc] bg-white px-7 py-10 shadow-sm lg:px-14"
            >

                <div class="w-full max-w-[480px]">

                    {{-- Encabezado --}}
                    <div>

                        <p
                            class="text-xs font-bold tracking-[0.18em] text-[#087f3e]"
                        >
                            COMPARAMARKET
                        </p>

                        <h2
                            class="mt-4 text-3xl font-bold tracking-tight text-[#17251c]"
                        >
                            Inicia sesión
                        </h2>

                        <p
                            class="mt-2 text-sm text-[#68776d]"
                        >
                            Ingresa a tu cuenta de ComparaMarket
                        </p>

                    </div>


                    {{-- Mensaje de sesión --}}
                    @if (session('status'))

                        <div
                            class="mt-6 rounded-lg border border-[#cde8d3] bg-[#eef9f1] px-4 py-3 text-sm text-[#087f3e]"
                        >
                            {{ session('status') }}
                        </div>

                    @endif


                    {{-- Errores --}}
                    @if ($errors->any())

                        <div
                            class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3"
                        >

                            <ul class="space-y-1 text-sm text-red-600">

                                @foreach ($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    {{-- Formulario --}}
                    <form
                        method="POST"
                        action="{{ route('login') }}"
                        class="mt-8 space-y-5"
                    >

                        @csrf


                        {{-- Correo --}}
                        <div>

                            <label
                                for="correo"
                                class="mb-2 block text-sm font-semibold text-[#17251c]"
                            >
                                Correo electrónico
                            </label>

                            <input
                                id="correo"
                                type="email"
                                name="correo"
                                value="{{ old('correo') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="tucorreo@ejemplo.cl"
                                class="h-12 w-full rounded-xl border border-[#d5ded6] bg-white px-4 text-sm text-[#17251c] outline-none transition placeholder:text-[#9aa69e] focus:border-[#087f3e] focus:ring-2 focus:ring-[#087f3e]/10"
                            />

                        </div>


                        {{-- Contraseña --}}
                        <div>

                            <div class="mb-2 flex items-center justify-between">

                                <label
                                    for="password"
                                    class="block text-sm font-semibold text-[#17251c]"
                                >
                                    Contraseña
                                </label>


                                @if (Route::has('password.request'))

                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-xs font-semibold text-[#087f3e] hover:underline"
                                    >
                                        ¿Olvidaste tu contraseña?
                                    </a>

                                @endif

                            </div>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Ingresa tu contraseña"
                                class="h-12 w-full rounded-xl border border-[#d5ded6] bg-white px-4 text-sm text-[#17251c] outline-none transition placeholder:text-[#9aa69e] focus:border-[#087f3e] focus:ring-2 focus:ring-[#087f3e]/10"
                            />

                        </div>


                        {{-- Recordarme --}}
                        <div class="flex items-center gap-2">

                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="h-4 w-4 rounded border-[#b9c7bc] text-[#087f3e] focus:ring-[#087f3e]"
                            />

                            <label
                                for="remember"
                                class="text-sm text-[#536158]"
                            >
                                Recordarme
                            </label>

                        </div>


                        {{-- Botón --}}
                        <button
                            type="submit"
                            class="flex h-12 w-full items-center justify-center gap-3 rounded-xl bg-[#087f3e] text-sm font-bold text-white shadow-sm transition hover:bg-[#076d35] focus:outline-none focus:ring-2 focus:ring-[#087f3e] focus:ring-offset-2"
                        >
                            <span>
                                Iniciar sesión
                            </span>

                            <span class="text-lg">
                                →
                            </span>

                        </button>

                    </form>


                    {{-- Registro --}}
                    <p
                        class="mt-7 text-center text-sm text-[#68776d]"
                    >
                        ¿No tienes una cuenta?

                        <a
                            href="{{ route('register') }}"
                            class="font-bold text-[#087f3e] hover:underline"
                        >
                            Regístrate aquí
                        </a>

                    </p>

                </div>

            </section>

        </div>


        {{-- ================================================= --}}
        {{-- PIE DE PÁGINA --}}
        {{-- ================================================= --}}

        <p
            class="mt-7 text-center text-xs text-[#849188]"
        >
            ComparaMarket · Compara precios y compra de forma inteligente.
        </p>

    </main>


    {{-- ========================================================= --}}
    {{-- SCRIPTS FLUX --}}
    {{-- ========================================================= --}}

    @fluxScripts

</body>

</html>