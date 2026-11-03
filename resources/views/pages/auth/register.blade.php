
@extends('layouts.public')

@section('title', 'Crear cuenta | ComparaMarket')

@push('styles')
<style>
    /* ========================================
       CONTENEDOR GENERAL
       ======================================== */


.au-page {
    width: 100%;
    max-width: 1520px;
    margin: 0 auto;
    padding: 48px 24px 75px;
}


    .au-container {
        display: grid;
        grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
        min-height: 690px;
        overflow: hidden;
        border: 1px solid #40483116;
        border-radius: 27px;
        background: #FFFFFF;
        box-shadow: 0 24px 65px #29302418;
    }

    /* ========================================
       PANEL IZQUIERDO
       ======================================== */

    .au-side {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow: hidden;
        padding: 62px 51px;
        background: #404831;
        color: white;
    }

    .au-side::before {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        top: -190px;
        right: -160px;
        border-radius: 50%;
        background: #9A9A6F25;
    }

    .au-side::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        bottom: -180px;
        left: -110px;
        border-radius: 50%;
        background: #EBBCA118;
    }

    .au-side-content {
        position: relative;
        z-index: 1;
    }

    .au-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 14px;
        border: 1px solid #FFFFFF35;
        border-radius: 30px;
        background: #FFFFFF10;
        color: #F5E5C6;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .au-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .au-side h1 {
        margin: 29px 0 18px;
        font-size: clamp(36px, 3.5vw, 50px);
        font-weight: 850;
        line-height: 1.12;
        letter-spacing: -1.7px;
    }

    .au-side h1 span {
        color: #EBBCA1;
    }

    .au-side-description {
        max-width: 410px;
        margin: 0;
        color: #F5E5C6;
        font-size: 15px;
        line-height: 1.85;
    }

    .au-benefits {
        display: grid;
        gap: 17px;
        margin-top: 40px;
    }

    .au-benefit {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #F5E5C6;
        font-size: 14px;
        font-weight: 650;
    }

    .au-check {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #FFFFFF18;
        color: #EBBCA1;
        font-weight: 850;
    }

    /* ========================================
       PANEL DERECHO
       ======================================== */

    .au-main {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        padding: 55px clamp(30px, 5vw, 72px);
        background: #FFFDF8;
    }

    .au-form-icon {
        display: grid;
        place-items: center;
        width: 58px;
        height: 58px;
        margin-bottom: 22px;
        border-radius: 16px;
        background: #F0E8D5;
        color: #404831;
    }

    .au-form-heading {
        margin: 0 0 11px;
        color: #404831;
        font-size: clamp(28px, 2.8vw, 36px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .au-form-description {
        margin: 0 0 29px;
        color: #747661;
        font-size: 14px;
        line-height: 1.8;
    }

    /* ========================================
       FORMULARIO
       ======================================== */

    .au-form {
        display: grid;
        gap: 19px;
    }

    .au-group {
        min-width: 0;
    }

    .au-label {
        display: block;
        margin-bottom: 9px;
        color: #404831;
        font-size: 14px;
        font-weight: 800;
    }

    .au-input {
        display: block;
        width: 100%;
        min-height: 53px;
        padding: 13px 16px;
        border: 1px solid #D7D8CC;
        border-radius: 11px;
        background: white;
        color: #404831;
        font: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .au-input::placeholder {
        color: #9A9B8C;
    }

    .au-input:focus {
        border-color: #9A9A6F;
        box-shadow: 0 0 0 4px #9A9A6F22;
    }

    .au-input[aria-invalid="true"] {
        border-color: #CA7771;
    }

    /* Mostrar u ocultar contraseña */

    .au-password-wrap {
        position: relative;
    }

    .au-password-wrap .au-input {
        padding-right: 91px;
    }

    .au-toggle {
        position: absolute;
        top: 50%;
        right: 13px;
        transform: translateY(-50%);
        padding: 7px 9px;
        border: 0;
        border-radius: 7px;
        background: #F0E8D5;
        color: #404831;
        font: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .au-hint {
        margin: 8px 0 0;
        color: #898A77;
        font-size: 12px;
        line-height: 1.6;
    }

    .au-error {
        margin: 8px 0 0;
        color: #9A4542;
        font-size: 12px;
        line-height: 1.6;
    }

    /* ========================================
       MENSAJES
       ======================================== */

    .au-alert {
        margin-bottom: 23px;
        padding: 14px 17px;
        border: 1px solid #B2C6A6;
        border-radius: 11px;
        background: #EDF3E8;
        color: #355B35;
        font-size: 13px;
        line-height: 1.7;
    }

    .au-alert-error {
        border-color: #D8A49C;
        background: #FFF0EC;
        color: #9A4542;
    }

    /* ========================================
       BOTONES Y ENLACES
       ======================================== */

    .au-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        min-height: 53px;
        margin-top: 5px;
        padding: 13px 20px;
        border: 0;
        border-radius: 11px;
        background: #404831;
        color: white;
        font: inherit;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .au-submit:hover {
        background: #54573A;
        transform: translateY(-2px);
    }

    .au-alternative {
        margin: 25px 0 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
        text-align: center;
    }

    .au-alternative a {
        color: #9A4542;
        font-weight: 850;
    }

    .au-alternative a:hover {
        text-decoration: underline;
    }

    .au-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        align-self: center;
        margin-top: 26px;
        color: #747661;
        font-size: 13px;
        font-weight: 750;
    }

    .au-back:hover {
        color: #404831;
    }

    .au-page a:focus-visible,
    .au-page button:focus-visible {
        outline: 3px solid #CA7771;
        outline-offset: 3px;
    }

    /* ========================================
       RESPONSIVE
       ======================================== */

    @media (max-width: 850px) {
        .au-container {
            grid-template-columns: 1fr;
        }

        .au-side {
            padding: 43px 35px;
        }

        .au-side h1 {
            font-size: 38px;
        }

        .au-benefits {
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 28px;
        }

        .au-benefit {
            font-size: 12px;
        }

        .au-main {
            padding: 45px 35px;
        }
    }

    @media (max-width: 600px) {
        .au-page {
            padding: 18px 14px 45px;
        }

        .au-container {
            border-radius: 20px;
        }

        .au-side {
            padding: 36px 25px;
        }

        .au-side h1 {
            font-size: 35px;
        }

        .au-side-description {
            font-size: 14px;
        }

        .au-benefits {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .au-main {
            padding: 37px 25px;
        }

        .au-form-heading {
            font-size: 29px;
        }
    }
</style>
@endpush

@section('content')

<div class="au-page">

    <div class="au-container">

        {{-- ====================================
             PANEL IZQUIERDO
             ==================================== --}}

        <section class="au-side">

            <div class="au-side-content">

                <span class="au-eyebrow">
                    <span class="au-dot"></span>
                    Únete a ComparaMarket
                </span>

                <h1>
                    Compara, comparte
                    y compra
                    <span>mejor.</span>
                </h1>

                <p class="au-side-description">
                    Crea tu cuenta para colaborar con la comunidad
                    compartiendo precios y ayudando a otras personas
                    a encontrar las alternativas más convenientes.
                </p>

                <div class="au-benefits">

                    <div class="au-benefit">
                        <span class="au-check">✓</span>
                        Consulta precios sin restricciones
                    </div>

                    <div class="au-benefit">
                        <span class="au-check">✓</span>
                        Revisa el historial de productos
                    </div>

                    <div class="au-benefit">
                        <span class="au-check">✓</span>
                        Contribuye registrando nuevos precios
                    </div>

                </div>

            </div>

        </section>


        {{-- ====================================
             FORMULARIO DE REGISTRO
             ==================================== --}}

        <section class="au-main">

            <div class="au-form-icon">

                <svg width="30" height="30"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="M19 7v6M16 10h6"/>

                </svg>

            </div>

            <h2 class="au-form-heading">
                Crear una cuenta
            </h2>

            <p class="au-form-description">
                Completa tus datos para registrarte
                y comenzar a colaborar en ComparaMarket.
            </p>

            {{-- ESTADO DE SESIÓN --}}

            @if (session('status'))

                <div class="au-alert" role="status">
                    {{ session('status') }}
                </div>

            @endif


            {{-- ERRORES DE VALIDACIÓN --}}

            @if ($errors->any())

                <div class="au-alert au-alert-error" role="alert">
                    Revisa los datos ingresados antes de continuar.
                </div>

            @endif


            <form
                method="POST"
                action="{{ route('register.store') }}"
                class="au-form"
            >

                @csrf

                {{-- CORREO ELECTRÓNICO --}}

                <div class="au-group">

                    <label for="register-correo" class="au-label">
                        Correo electrónico
                    </label>

                    <input
                        id="register-correo"
                        type="email"
                        name="correo"
                        value="{{ old('correo') }}"
                        class="au-input"
                        placeholder="correo@ejemplo.com"
                        autocomplete="email"
                        required
                        autofocus
                        aria-invalid="{{ $errors->has('correo') ? 'true' : 'false' }}"
                    >

                    @error('correo')

                        <p class="au-error" role="alert">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- CONTRASEÑA --}}

                <div class="au-group">

                    <label for="register-password" class="au-label">
                        Contraseña
                    </label>

                    <div class="au-password-wrap">

                        <input
                            id="register-password"
                            type="password"
                            name="password"
                            class="au-input"
                            placeholder="Crea una contraseña"
                            autocomplete="new-password"
                            passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                            required
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        >

                        <button
                            type="button"
                            class="au-toggle"
                            data-password-toggle
                            aria-controls="register-password"
                            aria-pressed="false"
                            aria-label="Mostrar contraseña"
                        >
                            Mostrar
                        </button>

                    </div>

                    @error('password')

                        <p class="au-error" role="alert">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- CONFIRMAR CONTRASEÑA --}}

                <div class="au-group">

                    <label for="register-password-confirmation"
                           class="au-label">

                        Confirmar contraseña

                    </label>

                    <div class="au-password-wrap">

                        <input
                            id="register-password-confirmation"
                            type="password"
                            name="password_confirmation"
                            class="au-input"
                            placeholder="Repite tu contraseña"
                            autocomplete="new-password"
                            passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                            required
                            aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                        >

                        <button
                            type="button"
                            class="au-toggle"
                            data-password-toggle
                            aria-controls="register-password-confirmation"
                            aria-pressed="false"
                            aria-label="Mostrar contraseña"
                        >
                            Mostrar
                        </button>

                    </div>

                    @error('password_confirmation')

                        <p class="au-error" role="alert">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ENVIAR FORMULARIO --}}

                <button
                    type="submit"
                    class="au-submit"
                    data-test="register-user-button"
                >
                    Crear cuenta
                    <span aria-hidden="true">→</span>
                </button>

            </form>


            {{-- ACCESO A INICIO DE SESIÓN --}}

            <p class="au-alternative">

                ¿Ya tienes una cuenta?

                <a href="{{ route('login') }}">
                    Iniciar sesión
                </a>

            </p>


            <a href="{{ route('home') }}" class="au-back">
                <span aria-hidden="true">←</span>
                Volver al inicio
            </a>

        </section>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(
                button.getAttribute('aria-controls')
            );

            if (!input) return;

            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';

            button.textContent = visible ? 'Ocultar' : 'Mostrar';

            button.setAttribute(
                'aria-pressed',
                visible ? 'true' : 'false'
            );

            button.setAttribute(
                'aria-label',
                visible ? 'Ocultar contraseña' : 'Mostrar contraseña'
            );
        });
    });
</script>
@endpush
