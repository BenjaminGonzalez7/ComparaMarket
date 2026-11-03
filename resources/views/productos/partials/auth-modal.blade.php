
@guest

@push('styles')
<style>
    /* ========================================
       MODAL DE AUTENTICACIÓN COMPARAMARKET
       ======================================== */

    .cm-auth-overlay[hidden],
    .cm-auth-panel[hidden] {
        display: none !important;
    }

    .cm-auth-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
        padding: 25px;
        background: rgba(28, 35, 25, .72);
        backdrop-filter: blur(6px);
    }

    body.cm-auth-locked {
        overflow: hidden;
    }

    .cm-auth-dialog {
        position: relative;
        width: 100%;
        max-width: 650px;
        max-height: calc(100vh - 50px);
        overflow-y: auto;
        padding: 38px 43px;
        border-radius: 24px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 30px 90px #16201455;
    }

    .cm-auth-close {
        position: absolute;
        top: 19px;
        right: 21px;
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border: 1px solid #40483120;
        border-radius: 11px;
        background: white;
        color: #404831;
        font-size: 24px;
        cursor: pointer;
    }

    .cm-auth-icon {
        display: grid;
        place-items: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 20px;
        border-radius: 18px;
        background: #F0E8D5;
        color: #404831;
    }

    .cm-auth-heading {
        padding: 0 20px;
        text-align: center;
    }

    .cm-auth-kicker {
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .cm-auth-heading h2 {
        margin: 12px 0;
        font-size: clamp(25px, 3vw, 33px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .cm-auth-heading p {
        margin: 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
    }

    /* Pestañas */

    .cm-auth-tabs {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-top: 28px;
        padding: 6px;
        border-radius: 13px;
        background: #F0E8D5;
    }

    .cm-auth-tab {
        min-height: 45px;
        padding: 10px;
        border: 0;
        border-radius: 9px;
        background: transparent;
        color: #54573A;
        font: inherit;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
    }

    .cm-auth-tab[aria-selected="true"] {
        background: #404831;
        color: white;
        box-shadow: 0 4px 12px #40483120;
    }

    /* Formularios */

    .cm-auth-panel {
        padding-top: 25px;
    }

    .cm-auth-form {
        display: grid;
        gap: 18px;
    }

    .cm-auth-group {
        display: grid;
        gap: 8px;
    }

    .cm-auth-label {
        color: #404831;
        font-size: 13px;
        font-weight: 800;
    }

    .cm-auth-input {
        width: 100%;
        min-height: 51px;
        padding: 12px 15px;
        border: 1px solid #D7D8CC;
        border-radius: 11px;
        background: white;
        color: #404831;
        font: inherit;
        font-size: 14px;
        outline: none;
    }

    .cm-auth-input:focus {
        border-color: #9A9A6F;
        box-shadow: 0 0 0 4px #9A9A6F22;
    }

    .cm-auth-submit {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        min-height: 51px;
        margin-top: 5px;
        padding: 12px 20px;
        border: 0;
        border-radius: 11px;
        background: #404831;
        color: white;
        font: inherit;
        font-size: 14px;
        font-weight: 850;
        cursor: pointer;
        transition: background .2s;
    }

    .cm-auth-submit:hover {
        background: #54573A;
    }

    .cm-auth-note {
        margin: 21px 0 0;
        padding: 14px;
        border-radius: 11px;
        background: #F5E5C670;
        color: #747661;
        text-align: center;
        font-size: 12px;
        line-height: 1.7;
    }

    .cm-auth-full-link {
        margin-top: 14px;
        text-align: center;
        font-size: 12px;
    }

    .cm-auth-full-link a {
        color: #9A4542;
        font-weight: 800;
        text-decoration: underline;
    }

    .cm-auth-overlay button:focus-visible,
    .cm-auth-overlay input:focus-visible,
    .cm-auth-overlay a:focus-visible {
        outline: 3px solid #CA7771;
        outline-offset: 3px;
    }

    @media (max-width: 650px) {
        .cm-auth-overlay {
            padding: 12px;
        }

        .cm-auth-dialog {
            max-height: calc(100vh - 24px);
            padding: 33px 23px;
            border-radius: 19px;
        }

        .cm-auth-heading h2 {
            font-size: 26px;
        }

        .cm-auth-heading p {
            font-size: 13px;
        }

        .cm-auth-tab {
            font-size: 13px;
        }
    }
</style>
@endpush

{{-- ========================================
     VENTANA EMERGENTE
     ======================================== --}}

<div
    id="cm-auth-modal"
    class="cm-auth-overlay"
    hidden
>

    <div
        class="cm-auth-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="cm-auth-title"
        aria-describedby="cm-auth-description"
        tabindex="-1"
    >

        <button
            type="button"
            class="cm-auth-close"
            id="cm-auth-close"
            aria-label="Cerrar ventana"
        >
            &times;
        </button>

        <div class="cm-auth-icon">

            <svg width="32" height="32"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 aria-hidden="true">

                <rect x="5" y="10" width="14" height="11" rx="2"/>
                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

            </svg>

        </div>

        <div class="cm-auth-heading">

            <span class="cm-auth-kicker">
                Forma parte de ComparaMarket
            </span>

            <h2 id="cm-auth-title">
                ¡Únete a ComparaMarket!
            </h2>

            <p id="cm-auth-description">
                Para registrar un nuevo precio necesitas
                iniciar sesión o crear una cuenta.
            </p>

        </div>

        {{-- PESTAÑAS --}}

        @if (Route::has('register'))

            <div class="cm-auth-tabs" role="tablist"
                 aria-label="Opciones de autenticación">

                <button
                    type="button"
                    class="cm-auth-tab"
                    data-auth-tab="login"
                    role="tab"
                    aria-selected="true"
                    aria-controls="cm-auth-login"
                >
                    Iniciar sesión
                </button>

                <button
                    type="button"
                    class="cm-auth-tab"
                    data-auth-tab="register"
                    role="tab"
                    aria-selected="false"
                    aria-controls="cm-auth-register"
                >
                    Crear cuenta
                </button>

            </div>

        @endif

        {{-- ====================================
             INICIO DE SESIÓN
             ==================================== --}}

        <section
            id="cm-auth-login"
            class="cm-auth-panel"
            data-auth-panel="login"
            role="tabpanel"
        >

            <form
                method="POST"
                action="{{ route('login.store') }}"
                class="cm-auth-form"
            >

                @csrf

<input
    type="hidden"
    name="return_product"
    value="{{ $producto->id }}"
>


                <div class="cm-auth-group">

                    <label class="cm-auth-label"
                           for="cm-login-correo">
                        Correo electrónico
                    </label>

                    <input
                        id="cm-login-correo"
                        name="correo"
                        type="email"
                        class="cm-auth-input"
                        placeholder="correo@ejemplo.com"
                        autocomplete="email"
                        required
                    >

                </div>

                <div class="cm-auth-group">

                    <label class="cm-auth-label"
                           for="cm-login-password">
                        Contraseña
                    </label>

                    <input
                        id="cm-login-password"
                        name="password"
                        type="password"
                        class="cm-auth-input"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="cm-auth-submit"
                    data-test="login-button"
                >
                    Iniciar sesión
                    <span aria-hidden="true">→</span>
                </button>

            </form>

            <div class="cm-auth-full-link">

                <a href="{{ route('login') }}">
                    Ir a la página de inicio de sesión
                </a>

            </div>

        </section>

        {{-- ====================================
             REGISTRO DE USUARIOS
             ==================================== --}}

        @if (Route::has('register'))

            <section
                id="cm-auth-register"
                class="cm-auth-panel"
                data-auth-panel="register"
                role="tabpanel"
                hidden
            >

                <form
                    method="POST"
                    action="{{ route('register.store') }}"
                    class="cm-auth-form"
                >

                    @csrf

                    <div class="cm-auth-group">

                        <label class="cm-auth-label"
                               for="cm-register-correo">
                            Correo electrónico
                        </label>

                        <input
                            id="cm-register-correo"
                            name="correo"
                            type="email"
                            class="cm-auth-input"
                            placeholder="correo@ejemplo.com"
                            autocomplete="email"
                            required
                        >

                    </div>

                    <div class="cm-auth-group">

                        <label class="cm-auth-label"
                               for="cm-register-password">
                            Contraseña
                        </label>

                        <input
                            id="cm-register-password"
                            name="password"
                            type="password"
                            class="cm-auth-input"
                            placeholder="Crea una contraseña"
                            autocomplete="new-password"
                            passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                            required
                        >

                    </div>

                    <div class="cm-auth-group">

                        <label class="cm-auth-label"
                               for="cm-register-confirmation">
                            Confirmar contraseña
                        </label>

                        <input
                            id="cm-register-confirmation"
                            name="password_confirmation"
                            type="password"
                            class="cm-auth-input"
                            placeholder="Repite tu contraseña"
                            autocomplete="new-password"
                            passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        class="cm-auth-submit"
                        data-test="register-user-button"
                    >
                        Crear cuenta
                        <span aria-hidden="true">→</span>
                    </button>

                </form>

                <div class="cm-auth-full-link">

                    <a href="{{ route('register') }}">
                        Ir a la página de registro
                    </a>

                </div>

            </section>

        @endif

        <p class="cm-auth-note">
            Puedes seguir consultando y comparando precios
            sin iniciar sesión. La cuenta solo es necesaria
            para aportar información.
        </p>

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('cm-auth-modal');

        const summary = document.querySelector(
            '#registrar-precio > summary'
        );

        const closeButton = document.getElementById(
            'cm-auth-close'
        );

        if (!modal || !summary || !closeButton) {
            return;
        }

        const dialog = modal.querySelector('.cm-auth-dialog');

        const tabs = modal.querySelectorAll('[data-auth-tab]');

        const panels = modal.querySelectorAll('[data-auth-panel]');

        let previousFocus = null;

        function selectTab(name) {

            tabs.forEach(function (tab) {

                const selected =
                    tab.dataset.authTab === name;

                tab.setAttribute(
                    'aria-selected',
                    selected ? 'true' : 'false'
                );

                tab.tabIndex = selected ? 0 : -1;

            });

            panels.forEach(function (panel) {

                panel.hidden =
                    panel.dataset.authPanel !== name;

            });

            const activePanel = modal.querySelector(
                '[data-auth-panel="' + name + '"]'
            );

            const input = activePanel
                ? activePanel.querySelector('input')
                : null;

            if (input) {
                input.focus();
            }
        }

        function openModal() {

            previousFocus = document.activeElement;

            modal.hidden = false;

            document.body.classList.add('cm-auth-locked');

            selectTab('login');
        }

        function closeModal() {

            modal.hidden = true;

            document.body.classList.remove('cm-auth-locked');

            if (previousFocus &&
                typeof previousFocus.focus === 'function') {

                previousFocus.focus();

            }
        }

        // Interceptar el botón existente de registrar precio.

        summary.addEventListener('click', function (event) {

            event.preventDefault();

            openModal();
        });

        // Cambiar entre iniciar sesión y crear cuenta.

        tabs.forEach(function (tab) {

            tab.addEventListener('click', function () {

                selectTab(tab.dataset.authTab);

            });
        });

        // Cerrar con el botón X.

        closeButton.addEventListener('click', closeModal);

        // Cerrar haciendo clic fuera de la tarjeta.

        modal.addEventListener('click', function (event) {

            if (event.target === modal) {
                closeModal();
            }
        });

        // Cerrar con Escape y mantener el foco dentro.

        document.addEventListener('keydown', function (event) {

            if (modal.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                closeModal();
                return;
            }

            if (event.key !== 'Tab') {
                return;
            }

            const focusable = Array.from(
                dialog.querySelectorAll(
                    'button:not([disabled]), input:not([disabled]), a[href]'
                )
            ).filter(function (element) {
                return element.getClientRects().length > 0 &&
                    element.tabIndex >= 0;
            });

            if (!focusable.length) {
                event.preventDefault();
                dialog.focus();
                return;
            }

            const first = focusable[0];

            const last = focusable[focusable.length - 1];

            if (event.shiftKey &&
                document.activeElement === first) {

                event.preventDefault();
                last.focus();

            } else if (!event.shiftKey &&
                       document.activeElement === last) {

                event.preventDefault();
                first.focus();
            }
        });
    });
</script>
@endpush

@endguest
