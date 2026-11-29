
@extends('layouts.public')

@section('title', 'Sucursales | ComparaMarket')

@push('styles')
<style>
    /* ========================================
       COMPARAMARKET - SUCURSALES
       ======================================== */

    .su-page {
        width: 100%;
        max-width: 1520px;
        margin: 0 auto;
        padding: 28px 30px 75px;
    }

    .su-page a {
        text-decoration: none;
    }

    /* ========================================
       NAVEGACIÓN
       ======================================== */

    .su-navigation {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .su-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 45px;
        padding: 11px 18px;
        border: 1px solid #40483125;
        border-radius: 11px;
        background: white;
        color: #404831;
        font-size: 14px;
        font-weight: 800;
        transition: background .2s;
    }

    .su-back:hover {
        background: #F5E5C6;
    }

    .su-nav-label {
        color: #777963;
        font-size: 13px;
        font-weight: 700;
    }

    /* ========================================
       PORTADA PRINCIPAL
       ======================================== */

    .su-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
        align-items: center;
        gap: 55px;
        min-height: 350px;
        overflow: hidden;
        padding: 60px 65px;
        border-radius: 27px;
        background: #404831;
        color: white;
        box-shadow: 0 20px 55px #29302420;
    }

    .su-hero::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        top: -240px;
        right: -130px;
        border-radius: 50%;
        background: #9A9A6F25;
        pointer-events: none;
    }

    .su-hero::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        bottom: -185px;
        left: 40%;
        border-radius: 50%;
        background: #EBBCA115;
        pointer-events: none;
    }

    .su-hero-content,
    .su-hero-visual {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .su-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 14px;
        border: 1px solid #FFFFFF35;
        border-radius: 30px;
        background: #FFFFFF10;
        color: #F5E5C6;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .su-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .su-hero h1 {
        margin: 24px 0 17px;
        max-width: 690px;
        font-size: clamp(38px, 4vw, 62px);
        font-weight: 850;
        line-height: 1.09;
        letter-spacing: -2px;
    }

    .su-hero h1 span {
        color: #EBBCA1;
    }

    .su-hero-description {
        max-width: 620px;
        margin: 0;
        color: #F5E5C6;
        font-size: 16px;
        line-height: 1.85;
    }

    /* ========================================
       TARJETA ILUSTRATIVA
       ======================================== */

    .su-hero-visual {
        display: flex;
        justify-content: center;
    }

    .su-preview {
        width: 100%;
        max-width: 435px;
        padding: 26px;
        border-radius: 21px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 25px 65px #1E241C40;
        transform: rotate(1.5deg);
    }

    .su-preview-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 19px;
        border-bottom: 1px solid #40483115;
    }

    .su-preview-dots {
        display: flex;
        gap: 6px;
    }

    .su-preview-dots span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .su-preview-dots span:nth-child(2) {
        background: #CA7771;
    }

    .su-preview-dots span:nth-child(3) {
        background: #9A9A6F;
    }

    .su-preview-title {
        color: #747661;
        font-size: 12px;
        font-weight: 850;
    }

    .su-preview-body {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 24px 0;
    }

    .su-preview-icon {
        display: grid;
        place-items: center;
        width: 76px;
        height: 76px;
        flex-shrink: 0;
        border-radius: 19px;
        background: #F0E8D5;
        color: #404831;
    }

    .su-preview-body h2 {
        margin: 0 0 6px;
        font-size: 19px;
        font-weight: 850;
        line-height: 1.3;
    }

    .su-preview-body p {
        margin: 0;
        color: #747661;
        font-size: 13px;
        line-height: 1.6;
    }

    .su-preview-row {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-top: 11px;
        padding: 13px 15px;
        border-radius: 11px;
        background: #F7F4EC;
    }

    .su-preview-row.primary {
        background: #EDF2E7;
    }

    .su-preview-check {
        display: grid;
        place-items: center;
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #404831;
        color: white;
        font-size: 13px;
        font-weight: 850;
    }

    .su-preview-row span:last-child {
        color: #54573A;
        font-size: 13px;
        font-weight: 750;
    }

    /* ========================================
       BANDA DE BENEFICIOS
       ======================================== */

    .su-benefits {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        margin-top: 21px;
        padding: 24px 30px;
        border: 1px solid #40483115;
        border-radius: 17px;
        background: white;
        box-shadow: 0 7px 22px #40483109;
    }

    .su-benefit {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        color: #54573A;
        font-size: 14px;
        font-weight: 750;
        text-align: center;
    }

    .su-benefit-icon {
        display: grid;
        place-items: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #F5E5C6;
        color: #404831;
        font-weight: 850;
    }

    /* ========================================
       ENCABEZADO DEL LISTADO
       ======================================== */

    .su-list-section {
        margin-top: 52px;
    }

    .su-list-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 22px;
        margin-bottom: 27px;
    }

    .su-section-kicker {
        display: block;
        margin-bottom: 11px;
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .su-list-heading h2 {
        margin: 0;
        color: #404831;
        font-size: clamp(28px, 2.8vw, 38px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .su-list-heading p {
        margin: 9px 0 0;
        color: #747661;
        font-size: 15px;
        line-height: 1.7;
    }

    .su-count {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 17px;
        border: 1px solid #40483115;
        border-radius: 40px;
        background: #EDEEDC;
        color: #404831;
        font-size: 13px;
        font-weight: 850;
    }

    .su-count-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #7A9870;
    }

    /* ========================================
       TARJETAS DE SUCURSALES
       ======================================== */

    .su-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 22px;
    }

    .su-card {
        grid-column: span 2;
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid #40483118;
        border-radius: 21px;
        background: white;
        box-shadow: 0 8px 25px #4048310A;
        transition: transform .2s, box-shadow .2s;
    }

    .su-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 38px #40483118;
    }

    /*
       Distribuir las últimas tarjetas
       para no dejar grandes espacios vacíos.
    */

    .su-card:last-child:nth-child(3n+1) {
        grid-column: span 6;
    }

    .su-card:nth-last-child(2):nth-child(3n+1),
    .su-card:last-child:nth-child(3n+2) {
        grid-column: span 3;
    }

    /* Franja superior */

    .su-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 24px 25px;
        background: #F0E8D5;
        border-bottom: 1px solid #40483110;
    }

    .su-card:nth-child(3n+2) .su-card-top {
        background: #E9EBD9;
    }

    .su-card:nth-child(3n+3) .su-card-top {
        background: #F3E1D8;
    }

    .su-card-icon {
        display: grid;
        place-items: center;
        width: 61px;
        height: 61px;
        flex-shrink: 0;
        border-radius: 17px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 6px 18px #40483110;
    }

    .su-card-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid #40483115;
        border-radius: 30px;
        background: #FFFFFFBB;
        color: #54573A;
        font-size: 11px;
        font-weight: 850;
    }

    .su-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #7A9870;
    }

    /* Cuerpo de la tarjeta */

    .su-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 26px;
    }

    .su-card-eyebrow {
        margin-bottom: 11px;
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .su-card-name {
        margin: 0;
        color: #404831;
        font-size: clamp(19px, 1.7vw, 23px);
        font-weight: 850;
        line-height: 1.3;
        letter-spacing: -.5px;
        overflow-wrap: anywhere;
    }

    .su-chain {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        gap: 9px;
        max-width: 100%;
        margin-top: 17px;
        padding: 9px 13px;
        border-radius: 30px;
        background: #EDF0E4;
        color: #54573A;
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .su-chain-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #404831;
        color: white;
        font-size: 10px;
    }

    .su-chain.empty {
        background: #F3F0E9;
        color: #898A77;
    }

    /* Dirección y comuna */

    .su-card-details {
        display: grid;
        gap: 0;
        margin-top: 24px;
        border-top: 1px solid #40483113;
    }

    .su-detail {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 18px 0;
        border-bottom: 1px solid #40483110;
    }

    .su-detail:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .su-detail-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #F5E5C6;
        color: #404831;
    }

    .su-detail-content {
        min-width: 0;
        padding-top: 2px;
    }

    .su-detail-label {
        display: block;
        margin-bottom: 6px;
        color: #898A77;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .su-detail-value {
        display: block;
        color: #404831;
        font-size: 14px;
        font-weight: 750;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    /* Pie de tarjeta */

    .su-card-footer {
        margin-top: auto;
        padding: 18px 26px;
        border-top: 1px solid #40483110;
        background: #FFFDF8;
    }

    .su-card-footer p {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #747661;
        font-size: 12px;
        line-height: 1.6;
    }

    .su-footer-check {
        display: grid;
        place-items: center;
        width: 21px;
        height: 21px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #E5EDDC;
        color: #404831;
        font-size: 11px;
        font-weight: 850;
    }

    /* ========================================
       SIN SUCURSALES
       ======================================== */

    .su-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 65px 25px;
        border: 1px solid #40483115;
        border-radius: 22px;
        background: white;
        text-align: center;
    }

    .su-empty-icon {
        display: grid;
        place-items: center;
        width: 84px;
        height: 84px;
        margin-bottom: 23px;
        border-radius: 22px;
        background: #F0E8D5;
        color: #404831;
    }

    .su-empty h3 {
        margin: 0 0 11px;
        color: #404831;
        font-size: 24px;
        font-weight: 850;
    }

    .su-empty p {
        max-width: 460px;
        margin: 0;
        color: #747661;
        font-size: 15px;
        line-height: 1.75;
    }

    /* ========================================
       SECCIÓN INFERIOR
       ======================================== */

    .su-final {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
        margin-top: 45px;
        padding: 39px 45px;
        border: 1px solid #D9B9A3;
        border-radius: 22px;
        background: #F0DDD0;
    }

    .su-final-content {
        min-width: 0;
    }

    .su-final h2 {
        margin: 0 0 11px;
        color: #404831;
        font-size: clamp(25px, 2.7vw, 34px);
        font-weight: 850;
        letter-spacing: -.8px;
        line-height: 1.25;
    }

    .su-final p {
        max-width: 670px;
        margin: 0;
        color: #54573A;
        font-size: 15px;
        line-height: 1.8;
    }

    .su-final-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 52px;
        flex-shrink: 0;
        padding: 14px 25px;
        border-radius: 11px;
        background: #404831;
        color: white;
        font-size: 14px;
        font-weight: 850;
        transition: background .2s, transform .2s;
    }

    .su-final-button:hover {
        background: #54573A;
        transform: translateY(-2px);
    }

    /* ========================================
       ACCESIBILIDAD
       ======================================== */

    .su-page a:focus-visible {
        outline: 3px solid #CA7771;
        outline-offset: 3px;
    }

    /* ========================================
       TABLETS
       ======================================== */

    @media (max-width: 1100px) {
        .su-hero {
            grid-template-columns: 1fr;
            gap: 35px;
            padding: 55px 45px;
        }

        .su-hero-visual {
            justify-content: flex-start;
        }

        .su-preview {
            max-width: 500px;
            transform: none;
        }

        .su-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .su-card {
            grid-column: auto !important;
        }

        .su-card:last-child:nth-child(odd) {
            grid-column: span 2 !important;
        }

        .su-benefits {
            gap: 14px;
        }

        .su-benefit {
            font-size: 12px;
        }
    }

    /* ========================================
       TELÉFONOS
       ======================================== */

    @media (max-width: 700px) {
        .su-page {
            padding: 16px 14px 50px;
        }

        .su-navigation {
            align-items: flex-start;
        }

        .su-nav-label {
            display: none;
        }

        .su-hero {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 39px 24px;
            border-radius: 20px;
        }

        .su-hero h1 {
            font-size: clamp(34px, 8vw, 44px);
            letter-spacing: -1.3px;
        }

        .su-hero-description {
            font-size: 14px;
        }

        .su-preview {
            padding: 19px;
        }

        .su-preview-icon {
            width: 59px;
            height: 59px;
        }

        .su-preview-body h2 {
            font-size: 16px;
        }

        .su-preview-body p {
            font-size: 12px;
        }

        .su-benefits {
            grid-template-columns: 1fr;
            gap: 16px;
            padding: 22px;
        }

        .su-benefit {
            justify-content: flex-start;
            font-size: 14px;
            text-align: left;
        }

        .su-list-section {
            margin-top: 42px;
        }

        .su-list-heading {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .su-list-heading h2 {
            font-size: 29px;
        }

        .su-list-heading p {
            font-size: 14px;
        }

        .su-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .su-card,
        .su-card:last-child:nth-child(odd) {
            grid-column: auto !important;
        }

        .su-card-top {
            padding: 22px;
        }

        .su-card-body {
            padding: 23px;
        }

        .su-card-name {
            font-size: 21px;
        }

        .su-card-footer {
            padding: 17px 23px;
        }

        .su-final {
            flex-direction: column;
            align-items: stretch;
            gap: 25px;
            margin-top: 35px;
            padding: 31px 26px;
        }

        .su-final h2 {
            font-size: 27px;
        }

        .su-final p {
            font-size: 14px;
        }

        .su-final-button {
            width: 100%;
        }
    }
</style>
@endpush


@section('content')

<div class="su-page">

    {{-- ====================================
         NAVEGACIÓN
         ==================================== --}}

    <nav class="su-navigation"
         aria-label="Navegación de sucursales">

        <a href="{{ route('productos.index') }}"
           class="su-back">

            <span aria-hidden="true">←</span>
            Volver a productos

        </a>

        <span class="su-nav-label">
            ComparaMarket / Sucursales
        </span>

    </nav>


    {{-- ====================================
         PORTADA PRINCIPAL
         ==================================== --}}

    <section class="su-hero">

        <div class="su-hero-content">

            <div class="su-eyebrow">

                <span class="su-eyebrow-dot"></span>
                Explora los supermercados

            </div>

            <h1>
                Encuentra las
                <span>sucursales.</span>
            </h1>

            <p class="su-hero-description">

                Conoce las sucursales disponibles,
                revisa a qué cadena de supermercados
                pertenecen y descubre dónde se encuentran.

                Compara productos y consulta sus precios
                en diferentes ubicaciones.

            </p>

        </div>


        {{-- TARJETA VISUAL ILUSTRATIVA --}}

        <div class="su-hero-visual">

            <div class="su-preview">

                <div class="su-preview-top">

                    <div class="su-preview-dots">

                        <span></span>
                        <span></span>
                        <span></span>

                    </div>

                    <span class="su-preview-title">
                        Explorar sucursales
                    </span>

                </div>


                <div class="su-preview-body">

                    <div class="su-preview-icon">

                        <svg width="42" height="42"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6"
                             aria-hidden="true">

                            <path d="M3 21h18"/>
                            <path d="M5 21V9l7-5 7 5v12"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M8 10h.01M12 10h.01M16 10h.01"/>

                        </svg>

                    </div>

                    <div>

                        <h2>
                            Distintas ubicaciones
                        </h2>

                        <p>
                            Encuentra las alternativas
                            disponibles para comparar.
                        </p>

                    </div>

                </div>


                <div class="su-preview-row primary">

                    <span class="su-preview-check">✓</span>

                    <span>
                        Cadenas de supermercados
                    </span>

                </div>


                <div class="su-preview-row">

                    <span class="su-preview-check">✓</span>

                    <span>
                        Direcciones de sucursales
                    </span>

                </div>


                <div class="su-preview-row">

                    <span class="su-preview-check">✓</span>

                    <span>
                        Información por comuna
                    </span>

                </div>

            </div>

        </div>

    </section>


    {{-- ====================================
         BENEFICIOS
         ==================================== --}}

    <section class="su-benefits"
             aria-label="Información disponible">

        <div class="su-benefit">

            <span class="su-benefit-icon">✓</span>
            Sucursales disponibles

        </div>

        <div class="su-benefit">

            <span class="su-benefit-icon">✓</span>
            Diferentes supermercados

        </div>

        <div class="su-benefit">

            <span class="su-benefit-icon">✓</span>
            Ubicaciones por comuna

        </div>

    </section>


    {{-- ====================================
         LISTADO DE SUCURSALES
         ==================================== --}}

    <section class="su-list-section">

        <div class="su-list-heading">

            <div>

                <span class="su-section-kicker">
                    Directorio ComparaMarket
                </span>

                <h2>
                    Sucursales disponibles
                </h2>

                <p>
                    Consulta la cadena, dirección y comuna
                    de cada sucursal registrada.
                </p>

            </div>

            <span class="su-count">

                <span class="su-count-dot"></span>

                {{ $sucursales->total() }}

                {{ $sucursales->total() === 1 ? 'sucursal' : 'sucursales' }}

            </span>

        </div>


        {{-- ====================================
             SIN SUCURSALES
             ==================================== --}}

        @if ($sucursales->isEmpty())

            <div class="su-empty">

                <div class="su-empty-icon">

                    <svg width="43" height="43"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <path d="M3 21h18"/>
                        <path d="M5 21V9l7-5 7 5v12"/>
                        <path d="M9 21v-5h6v5"/>

                    </svg>

                </div>

                <h3>
                    No hay sucursales disponibles
                </h3>

                <p>
                    Actualmente no existen sucursales
                    activas para mostrar.
                </p>

            </div>

        @else

            {{-- ====================================
                 TARJETAS DE SUCURSALES
                 ==================================== --}}

            <div class="su-grid">

                @foreach ($sucursales as $sucursal)

                    <article class="su-card">

                        {{-- FRANJA SUPERIOR --}}

                        <div class="su-card-top">

                            <div class="su-card-icon">

                                <svg width="33" height="33"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     aria-hidden="true">

                                    <path d="M4 10h16"/>
                                    <path d="M5 10v9h14v-9"/>
                                    <path d="M3 10l2-5h14l2 5"/>
                                    <path d="M9 19v-5h6v5"/>

                                </svg>

                            </div>

                            <span class="su-card-status">

                                <span class="su-status-dot"></span>
                                Disponible

                            </span>

                        </div>


                        {{-- INFORMACIÓN PRINCIPAL --}}

                        <div class="su-card-body">

                            <span class="su-card-eyebrow">
                                Sucursal de supermercado
                            </span>

                            <h3 class="su-card-name">
                                {{ $sucursal->nombre }}
                            </h3>


                            {{-- CADENA --}}

                            @if (data_get($sucursal->cadena, 'nombre'))

                                <span class="su-chain">

                                    <span class="su-chain-icon">✓</span>

                                    {{ data_get($sucursal->cadena, 'nombre') }}

                                </span>

                            @else

                                <span class="su-chain empty">
                                    Cadena sin asignar
                                </span>

                            @endif


                            {{-- UBICACIÓN --}}

                            <div class="su-card-details">

                                {{-- DIRECCIÓN --}}

                                <div class="su-detail">

                                    <span class="su-detail-icon">

                                        <svg width="21" height="21"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.7"
                                             aria-hidden="true">

                                            <path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11z"/>
                                            <circle cx="12" cy="10" r="2.5"/>

                                        </svg>

                                    </span>

                                    <div class="su-detail-content">

                                        <span class="su-detail-label">
                                            Dirección
                                        </span>

                                        <span class="su-detail-value">
                                            {{ $sucursal->direccion ?: 'Sin dirección registrada' }}
                                        </span>

                                    </div>

                                </div>


                                {{-- COMUNA --}}

                                <div class="su-detail">

                                    <span class="su-detail-icon">

                                        <svg width="21" height="21"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.7"
                                             aria-hidden="true">

                                            <path d="M3 21h18"/>
                                            <path d="M5 21V7l7-4 7 4v14"/>
                                            <path d="M9 21v-5h6v5"/>

                                        </svg>

                                    </span>

                                    <div class="su-detail-content">

                                        <span class="su-detail-label">
                                            Comuna
                                        </span>

                                        <span class="su-detail-value">
                                            {{ $sucursal->comuna ?: 'Sin comuna registrada' }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- PIE DE LA TARJETA --}}

                        <div class="su-card-footer">

                            <p>

                                <span class="su-footer-check">✓</span>

                                Sucursal disponible en ComparaMarket

                            </p>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

        <x-paginacion :paginador="$sucursales" />

    </section>


    {{-- ====================================
         LLAMADO FINAL
         ==================================== --}}

    <section class="su-final">

        <div class="su-final-content">

            <h2>
                Compara antes de comprar.
            </h2>

            <p>
                Ahora que conoces las sucursales disponibles,
                explora los productos y compara los precios
                registrados para encontrar la alternativa
                que más te convenga.
            </p>

        </div>

        <a href="{{ route('productos.index') }}"
           class="su-final-button">

            Explorar productos

            <span aria-hidden="true">→</span>

        </a>

    </section>

</div>

@endsection
