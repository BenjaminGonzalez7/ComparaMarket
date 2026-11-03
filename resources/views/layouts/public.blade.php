

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"

          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"

          content="{{ csrf_token() }}">

    <title>@yield('title', 'ComparaMarket')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* ========================================

           COLORES COMPARAMARKET

           ======================================== */

        :root {

            --verde: #404831;

            --oliva: #54573A;

            --crema: #F5E5C6;

            --rosa: #CA7771;

            --castano: #9A4542;

            --fondo: #F8F4EB;

        }

        *, *::before, *::after {

            box-sizing: border-box;

        }

        body {

            margin: 0;

            background: var(--fondo);

            color: var(--verde);

            font-family: 'Instrument Sans', Arial, sans-serif;

            -webkit-font-smoothing: antialiased;

        }

        a {

            text-decoration: none;

        }

        /* ========================================

           ENCABEZADO

           ======================================== */

        .cm-header {

            position: sticky;

            top: 0;

            z-index: 100;

            background: rgba(255, 252, 246, .96);

            border-bottom: 1px solid #40483119;

            backdrop-filter: blur(16px);

        }

        .cm-nav {

            width: 100%;

            max-width: 1520px;

            min-height: 78px;

            margin: auto;

            padding: 0 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 24px;

        }

        /* ========================================

           MARCA

           ======================================== */

        .cm-brand {

            display: inline-flex;

            align-items: center;

            gap: 12px;

            flex-shrink: 0;

            color: var(--verde);

            font-size: 21px;

            font-weight: 800;

            letter-spacing: -.7px;

        }

        .cm-brand-icon {

            width: 42px;

            height: 42px;

            display: grid;

            place-items: center;

            border-radius: 13px;

            background: var(--verde);

            color: white;

        }

        .cm-brand-accent {

            color: var(--castano);

        }

        /* ========================================

           ENLACES PRINCIPALES

           ======================================== */

        .cm-links {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

        }

        .cm-link {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-height: 43px;

            padding: 11px 18px;

            border-radius: 50px;

            color: var(--verde);

            font-size: 14px;

            font-weight: 650;

            transition: background .2s ease;

            white-space: nowrap;

        }

        .cm-link:hover {

            background: #40483113;

        }

        .cm-link.active {

            background: var(--verde);

            color: white;

        }

        .cm-nav-note {

            color: #74765E;

            font-size: 12px;

            font-weight: 600;

            white-space: nowrap;

        }

        /* ========================================

           OPCIONES DE AUTENTICACIÓN

           ======================================== */

        .cm-auth-actions {

            display: flex;

            align-items: center;

            justify-content: flex-end;

            gap: 10px;

            flex-shrink: 0;

        }

        .cm-login-link {

            display: inline-flex;

            justify-content: center;

            align-items: center;

            min-height: 43px;

            padding: 11px 17px;

            border: 1px solid #40483125;

            border-radius: 11px;

            background: white;

            color: var(--verde);

            font-size: 13px;

            font-weight: 800;

            transition: background .2s ease;

        }

        .cm-login-link:hover {

            background: var(--crema);

        }

        .cm-register-link {

            display: inline-flex;

            justify-content: center;

            align-items: center;

            min-height: 43px;

            padding: 11px 17px;

            border-radius: 11px;

            background: var(--verde);

            color: white;

            font-size: 13px;

            font-weight: 800;

            transition: background .2s ease;

        }

        .cm-register-link:hover {

            background: var(--oliva);

        }

        /* ========================================

           MENÚ DE USUARIO AUTENTICADO

           ======================================== */

        .cm-account {

            position: relative;

            flex-shrink: 0;

        }

        .cm-account-summary {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 11px;

            min-height: 46px;

            padding: 8px 14px 8px 8px;

            border: 1px solid #40483125;

            border-radius: 12px;

            background: white;

            color: var(--verde);

            cursor: pointer;

            list-style: none;

            font: inherit;

            font-size: 13px;

            font-weight: 800;

            transition: background .2s;

        }

        .cm-account-summary::-webkit-details-marker {

            display: none;

        }

        .cm-account-summary::marker {

            content: "";

        }

        .cm-account-summary:hover,

        .cm-account[open] .cm-account-summary {

            background: #F5E5C6;

        }

        .cm-account-avatar {

            width: 32px;

            height: 32px;

            display: grid;

            place-items: center;

            flex-shrink: 0;

            border-radius: 9px;

            background: var(--verde);

            color: white;

        }

        .cm-account-chevron {

            transition: transform .2s;

        }

        .cm-account[open] .cm-account-chevron {

            transform: rotate(180deg);

        }

        /* ========================================

           PANEL DESPLEGABLE DE CUENTA

           ======================================== */

        .cm-account-menu {

            position: absolute;

            top: calc(100% + 13px);

            right: 0;

            width: 295px;

            padding: 10px;

            border: 1px solid #40483120;

            border-radius: 16px;

            background: #FFFDF8;

            box-shadow: 0 20px 50px #28322325;

            z-index: 150;

        }

        .cm-account-user {

            display: flex;

            align-items: flex-start;

            gap: 12px;

            padding: 13px 12px 17px;

        }

        .cm-account-user-icon {

            display: grid;

            place-items: center;

            width: 39px;

            height: 39px;

            flex-shrink: 0;

            border-radius: 11px;

            background: #F0E8D5;

            color: var(--verde);

        }

        .cm-account-user-info {

            min-width: 0;

        }

        .cm-account-user-name {

            display: block;

            margin-bottom: 5px;

            color: var(--verde);

            font-size: 14px;

            font-weight: 850;

        }

        .cm-account-user-email {

            display: block;

            color: #747661;

            font-size: 12px;

            line-height: 1.6;

            overflow-wrap: anywhere;

        }

        .cm-account-divider {

            height: 1px;

            margin: 0 4px 9px;

            background: #40483118;

        }

        /* Opciones para administradores en el menú de cuenta */
        .cm-admin-heading {
            display: block;
            padding: 8px 13px 7px;
            color: #747661;
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .cm-admin-link {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 12px 13px;
            border-radius: 10px;
            color: var(--verde);
            font-size: 13px;
            font-weight: 800;
            transition: background .2s ease;
        }

        .cm-admin-link:hover,
        .cm-admin-link.active {
            background: #F0E8D5;
        }

        .cm-admin-link svg {
            flex-shrink: 0;
        }

        .cm-logout-form {

            margin: 0;

        }

        .cm-logout-button {

            display: flex;

            align-items: center;

            gap: 11px;

            width: 100%;

            padding: 13px;

            border: 0;

            border-radius: 10px;

            background: transparent;

            color: var(--castano);

            text-align: left;

            font: inherit;

            font-size: 13px;

            font-weight: 800;

            cursor: pointer;

            transition: background .2s ease;

        }

        .cm-logout-button:hover {

            background: #F4E2D8;

        }

        /* ========================================

           MENÚ MÓVIL

           ======================================== */

        .cm-mobile {

            display: none;

            position: relative;

        }

        .cm-mobile-summary {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            min-height: 44px;

            padding: 10px 15px;

            border: 1px solid #40483130;

            border-radius: 10px;

            background: white;

            color: var(--verde);

            cursor: pointer;

            list-style: none;

            font-size: 13px;

            font-weight: 800;

        }

        .cm-mobile-summary::-webkit-details-marker {

            display: none;

        }

        .cm-mobile-summary::marker {

            content: "";

        }

        .cm-mobile-menu {

            position: absolute;

            top: calc(100% + 12px);

            right: 0;

            width: min(310px, calc(100vw - 28px));

            max-height: calc(100dvh - 95px);

            overflow-y: auto;

            padding: 12px;

            border: 1px solid #40483120;

            border-radius: 16px;

            background: #FFFDF8;

            box-shadow: 0 16px 36px #28322322;

            z-index: 150;

        }

        .cm-mobile-menu a {

            display: block;

            padding: 12px 13px;

            border-radius: 9px;

            color: var(--verde);

            font-size: 14px;

            font-weight: 700;

        }

        .cm-mobile-menu a:hover,

        .cm-mobile-menu a.active {

            background: #F0E8D5;

        }

        .cm-mobile-divider {

            height: 1px;

            margin: 10px 4px;

            background: #40483118;

        }

        .cm-mobile-user {

            padding: 12px 13px;

            border-radius: 10px;

            background: #F0E8D5;

        }

        .cm-mobile-user-title {

            display: block;

            margin-bottom: 5px;

            color: var(--verde);

            font-size: 13px;

            font-weight: 850;

        }

        .cm-mobile-user-email {

            display: block;

            color: #747661;

            font-size: 12px;

            line-height: 1.6;

            overflow-wrap: anywhere;

        }

        .cm-mobile-menu .cm-mobile-login {

            margin-top: 5px;

            text-align: center;

            border: 1px solid #40483125;

            background: white;

        }

        .cm-mobile-menu .cm-mobile-register {

            margin-top: 9px;

            background: var(--verde);

            color: white;

            text-align: center;

        }

        .cm-mobile-menu .cm-logout-button {

            margin-top: 6px;

        }

        /* ========================================

           FOOTER

           ======================================== */

        .cm-footer {

            padding: 32px 24px;

            background: #FFFDF8;

            border-top: 1px solid #40483116;

        }

        .cm-footer-inner {

            max-width: 1160px;

            margin: auto;

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

        }

        .cm-footer-brand {

            color: var(--verde);

            font-size: 17px;

            font-weight: 800;

        }

        .cm-footer-text {

            color: #73765F;

            font-size: 13px;

        }

        /* ========================================

           ACCESIBILIDAD

           ======================================== */

        a:focus-visible,

        button:focus-visible,

        summary:focus-visible {

            outline: 3px solid var(--rosa);

            outline-offset: 3px;

        }

        /* ========================================

           RESPONSIVE

           ======================================== */

        @media (max-width: 1170px) {

            .cm-nav-note {

                display: none;

            }

            .cm-nav {

                gap: 17px;

            }

        }

        @media (max-width: 900px) {

            .cm-nav {

                min-height: 68px;

                padding: 0 20px;

            }

            .cm-links,

            .cm-nav-note,

            .cm-auth-actions,

            .cm-account {

                display: none;

            }

            .cm-mobile {

                display: block;

            }

        }

        @media (max-width: 420px) {

            .cm-brand {

                font-size: 18px;

                gap: 9px;

            }

            .cm-brand-icon {

                width: 37px;

                height: 37px;

            }

            .cm-mobile-summary {

                padding: 10px;

            }

            .cm-nav {

                gap: 8px;

                padding: 0 14px;

            }

        }

        @media (max-width: 340px) {

            .cm-brand {

                font-size: 16px;

            }

            .cm-mobile-summary span {

                display: none;

            }

        }

    </style>

    @stack('styles')

</head>

<body>

    {{-- ========================================

         BARRA DE NAVEGACIÓN

         ======================================== --}}

    <header class="cm-header">

        <div class="cm-nav">

            {{-- LOGO --}}

            <a href="{{ route('home') }}"

               class="cm-brand">

                <span class="cm-brand-icon">

                    <svg width="23"

                         height="23"

                         viewBox="0 0 24 24"

                         fill="none"

                         stroke="currentColor"

                         stroke-width="1.8"

                         aria-hidden="true">

                        <rect x="4" y="7"

                              width="16" height="13"

                              rx="2"/>

                        <path d="M8 9V6a4 4 0 0 1 8 0v3"/>

                        <path d="M9 14h6"/>

                    </svg>

                </span>

                <span>

                    Compara<span class="cm-brand-accent">Market</span>

                </span>

            </a>

            {{-- ====================================

                 NAVEGACIÓN PRINCIPAL

                 ==================================== --}}

            <nav class="cm-links"

                 aria-label="Navegación principal">

                <a

                    href="{{ route('home') }}"

                    class="cm-link {{ request()->routeIs('home') ? 'active' : '' }}"

                    @if(request()->routeIs('home')) aria-current="page" @endif

                >

                    Inicio

                </a>

                <a

                    href="{{ route('productos.index') }}"

                    class="cm-link {{ request()->routeIs('productos.*') ? 'active' : '' }}"

                    @if(request()->routeIs('productos.*')) aria-current="page" @endif

                >

                    Productos

                </a>

                <a

                    href="{{ route('sucursales.index') }}"

                    class="cm-link {{ request()->routeIs('sucursales.*') ? 'active' : '' }}"

                    @if(request()->routeIs('sucursales.*')) aria-current="page" @endif

                >

                    Sucursales

                </a>

            </nav>

            <span class="cm-nav-note">

                Compara antes de comprar

            </span>

            {{-- ====================================

                 USUARIO AUTENTICADO

                 ==================================== --}}

            @auth

                <details class="cm-account"

                         data-cm-dropdown>

                    <summary class="cm-account-summary">

                        <span class="cm-account-avatar">

                            <svg width="19"

                                 height="19"

                                 viewBox="0 0 24 24"

                                 fill="none"

                                 stroke="currentColor"

                                 stroke-width="1.8"

                                 aria-hidden="true">

                                <circle cx="12" cy="8" r="4"/>

                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>

                            </svg>

                        </span>

                        <span>

                            Mi cuenta

                        </span>

                        <svg

                            class="cm-account-chevron"

                            width="16"

                            height="16"

                            viewBox="0 0 24 24"

                            fill="none"

                            stroke="currentColor"

                            stroke-width="2"

                            aria-hidden="true"

                        >

                            <path d="m6 9 6 6 6-6"/>

                        </svg>

                    </summary>

                    {{-- PANEL DESPLEGABLE --}}

                    <div class="cm-account-menu">

                        <div class="cm-account-user">

                            <span class="cm-account-user-icon">

                                <svg width="22"

                                     height="22"

                                     viewBox="0 0 24 24"

                                     fill="none"

                                     stroke="currentColor"

                                     stroke-width="1.7"

                                     aria-hidden="true">

                                    <circle cx="12" cy="8" r="4"/>

                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>

                                </svg>

                            </span>

                            <div class="cm-account-user-info">

                                <strong class="cm-account-user-name">

                                    Mi cuenta

                                </strong>

                                <span class="cm-account-user-email">

                                    {{ auth()->user()->correo ?? auth()->user()->email ?? 'Usuario autenticado' }}

                                </span>

                            </div>

                        </div>

                        <div class="cm-account-divider"></div>

                        {{-- OPCIONES EXCLUSIVAS DE ADMINISTRADORES --}}
                        @if(auth()->user()->esAdministrador())
                            <span class="cm-admin-heading">Administración</span>

                            <a href="{{ route('admin.productos.index') }}"
                               class="cm-admin-link {{ request()->routeIs('admin.productos.*') ? 'active' : '' }}">
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                                    <path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
                                </svg>
                                Gestionar productos
                            </a>

                            <a href="{{ route('admin.sucursales.index') }}"
                               class="cm-admin-link {{ request()->routeIs('admin.sucursales.*') ? 'active' : '' }}">
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 10h18l-1.2-6H4.2L3 10Z"/>
                                    <path d="M5 10v10h14V10M9 20v-6h6v6"/>
                                </svg>
                                Gestionar sucursales
                            </a>

                            <div class="cm-account-divider" style="margin-top: 9px;"></div>
                        @endif

                        {{-- CERRAR SESIÓN --}}

                        <form

                            method="POST"

                            action="{{ route('logout') }}"

                            class="cm-logout-form"

                        >

                            @csrf

                            <button

                                type="submit"

                                class="cm-logout-button"

                            >

                                <svg width="19"

                                     height="19"

                                     viewBox="0 0 24 24"

                                     fill="none"

                                     stroke="currentColor"

                                     stroke-width="1.8"

                                     aria-hidden="true">

                                    <path d="M10 17l5-5-5-5"/>

                                    <path d="M15 12H3"/>

                                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

                                </svg>

                                Cerrar sesión

                            </button>

                        </form>

                    </div>

                </details>

            {{-- ====================================

                 VISITANTE

                 ==================================== --}}

            @else

                <div class="cm-auth-actions">

                    <a

                        href="{{ route('login') }}"

                        class="cm-login-link"

                    >

                        Iniciar sesión

                    </a>

                    @if (Route::has('register'))

                        <a

                            href="{{ route('register') }}"

                            class="cm-register-link"

                        >

                            Crear cuenta

                        </a>

                    @endif

                </div>

            @endauth

            {{-- ====================================

                 MENÚ MÓVIL

                 ==================================== --}}

            <details class="cm-mobile"

                     data-cm-dropdown>

                <summary class="cm-mobile-summary">

                    <svg width="20"

                         height="20"

                         viewBox="0 0 24 24"

                         fill="none"

                         stroke="currentColor"

                         stroke-width="2"

                         aria-hidden="true">

                        <path d="M4 7h16"/>

                        <path d="M4 12h16"/>

                        <path d="M4 17h16"/>

                    </svg>

                    <span>

                        Menú

                    </span>

                </summary>

                <nav class="cm-mobile-menu"

                     aria-label="Navegación móvil">

                    <a

                        href="{{ route('home') }}"

                        class="{{ request()->routeIs('home') ? 'active' : '' }}"

                    >

                        Inicio

                    </a>

                    <a

                        href="{{ route('productos.index') }}"

                        class="{{ request()->routeIs('productos.*') ? 'active' : '' }}"

                    >

                        Productos

                    </a>

                    <a

                        href="{{ route('sucursales.index') }}"

                        class="{{ request()->routeIs('sucursales.*') ? 'active' : '' }}"

                    >

                        Sucursales

                    </a>

                    <div class="cm-mobile-divider"></div>

                    {{-- USUARIO AUTENTICADO EN MÓVIL --}}

                    @auth

                        <div class="cm-mobile-user">

                            <strong class="cm-mobile-user-title">

                                Mi cuenta

                            </strong>

                            <span class="cm-mobile-user-email">

                                {{ auth()->user()->correo ?? auth()->user()->email ?? 'Usuario autenticado' }}

                            </span>

                        </div>

                        {{-- OPCIONES EXCLUSIVAS DE ADMINISTRADORES --}}
                        @if(auth()->user()->esAdministrador())
                            <div class="cm-mobile-divider"></div>
                            <span class="cm-admin-heading">Administración</span>

                            <a href="{{ route('admin.productos.index') }}"
                               class="{{ request()->routeIs('admin.productos.*') ? 'active' : '' }}">
                                Gestionar productos
                            </a>

                            <a href="{{ route('admin.sucursales.index') }}"
                               class="{{ request()->routeIs('admin.sucursales.*') ? 'active' : '' }}">
                                Gestionar sucursales
                            </a>
                            <div class="cm-mobile-divider"></div>
                        @endif

                        <form

                            method="POST"

                            action="{{ route('logout') }}"

                            class="cm-logout-form"

                        >

                            @csrf

                            <button

                                type="submit"

                                class="cm-logout-button"

                            >

                                <svg width="19"

                                     height="19"

                                     viewBox="0 0 24 24"

                                     fill="none"

                                     stroke="currentColor"

                                     stroke-width="1.8"

                                     aria-hidden="true">

                                    <path d="M10 17l5-5-5-5"/>

                                    <path d="M15 12H3"/>

                                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>

                                </svg>

                                Cerrar sesión

                            </button>

                        </form>

                    {{-- VISITANTE EN MÓVIL --}}

                    @else

                        <a

                            href="{{ route('login') }}"

                            class="cm-mobile-login"

                        >

                            Iniciar sesión

                        </a>

                        @if (Route::has('register'))

                            <a

                                href="{{ route('register') }}"

                                class="cm-mobile-register"

                            >

                                Crear cuenta

                            </a>

                        @endif

                    @endauth

                </nav>

            </details>

        </div>

    </header>

    {{-- ========================================

         CONTENIDO DE CADA PÁGINA

         ======================================== --}}

    <main id="contenido">

        @yield('content')

    </main>

    {{-- ========================================

         PIE DE PÁGINA

         ======================================== --}}

    <footer class="cm-footer">

        <div class="cm-footer-inner">

            <span class="cm-footer-brand">

                Compara<span class="cm-brand-accent">Market</span>

            </span>

            <span class="cm-footer-text">

                Compara precios y encuentra dónde te conviene comprar.

            </span>

            <span class="cm-footer-text">

                © {{ date('Y') }} ComparaMarket

            </span>

        </div>

    </footer>

    {{-- ========================================

         COMPORTAMIENTO DE LOS MENÚS

         ======================================== --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const menus = document.querySelectorAll(

                '[data-cm-dropdown]'

            );

            // Cerrar menús al hacer clic fuera.

            document.addEventListener('click', function (event) {

                menus.forEach(function (menu) {

                    if (menu.open && !menu.contains(event.target)) {

                        menu.open = false;

                    }

                });

            });

            // Cerrar menús con Escape.

            document.addEventListener('keydown', function (event) {

                if (event.key !== 'Escape') {

                    return;

                }

                menus.forEach(function (menu) {

                    if (menu.open) {

                        menu.open = false;

                        const summary = menu.querySelector('summary');

                        if (summary) {

                            summary.focus();

                        }

                    }

                });

            });

        });

    </script>

    @stack('scripts')

</body>

</html>
