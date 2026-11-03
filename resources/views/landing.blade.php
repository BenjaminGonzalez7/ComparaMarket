
@extends('layouts.public')

@section('title', 'Inicio | ComparaMarket')

@push('styles')
<style>
    /* ========================================
       CONTENEDOR GENERAL
       ======================================== */

    .lp-wrap {
        width: 100%;
        max-width: 1520px;
        margin: 0 auto;
        padding: 28px 30px 65px;
    }

    /* Alinear navbar y footer con la portada */

    .cm-nav {
        max-width: 1520px;
    }

    .cm-footer-inner {
        max-width: 1460px;
    }

    /* ========================================
       PORTADA PRINCIPAL
       ======================================== */

    .lp-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
        align-items: center;
        gap: clamp(35px, 5vw, 75px);
        min-height: 580px;
        overflow: hidden;
        padding: 65px clamp(35px, 5vw, 75px);
        border-radius: 28px;
        background: #404831;
        color: white;
        box-shadow: 0 24px 65px #29302420;
    }

    .lp-hero::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        right: -165px;
        top: -220px;
        border-radius: 50%;
        background: #9A9A6F24;
        pointer-events: none;
    }

    .lp-hero::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        left: 44%;
        bottom: -220px;
        border-radius: 50%;
        background: #EBBCA118;
        pointer-events: none;
    }

    .lp-hero-copy,
    .lp-hero-visual {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .lp-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 15px;
        border: 1px solid #FFFFFF35;
        border-radius: 40px;
        background: #FFFFFF10;
        color: #F5E5C6;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .lp-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .lp-title {
        margin: 30px 0 23px;
        max-width: 690px;
        font-size: clamp(44px, 4.5vw, 72px);
        font-weight: 850;
        line-height: 1.08;
        letter-spacing: -2.3px;
    }

    .lp-title span {
        color: #EBBCA1;
    }

    .lp-description {
        max-width: 570px;
        margin: 0;
        font-size: 17px;
        line-height: 1.8;
        color: #F5E5C6;
    }

    .lp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 34px;
    }

    .lp-button {
        min-height: 54px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 27px;
        border-radius: 11px;
        font-size: 15px;
        font-weight: 800;
        text-decoration: none;
        transition: transform .2s, background .2s;
    }

    .lp-button:hover {
        transform: translateY(-2px);
    }

    .lp-button-primary {
        background: #9A4542;
        color: white;
    }

    .lp-button-primary:hover {
        background: #B65D56;
    }

    .lp-button-outline {
        border: 1px solid #F5E5C68C;
        color: white;
    }

    .lp-button-outline:hover {
        background: #FFFFFF15;
    }

    .lp-public-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 30px;
        color: #E5DFC8;
        font-size: 13px;
        line-height: 1.6;
    }

    .lp-note-check {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #FFFFFF22;
        color: #EBBCA1;
        font-size: 13px;
    }

    /* ========================================
       TARJETA ILUSTRATIVA DEL COMPARADOR
       ======================================== */

    .lp-hero-visual {
        width: 100%;
    }

    .lp-preview {
        width: 100%;
        max-width: 590px;
        margin: 0 auto;
        padding: 24px;
        border-radius: 21px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 25px 70px #1E241C45;
        transform: rotate(1.5deg);
    }

    .lp-preview-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 4px 3px 17px;
        border-bottom: 1px solid #40483116;
    }

    .lp-preview-dots {
        display: flex;
        gap: 5px;
    }

    .lp-preview-dots span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .lp-preview-dots span:nth-child(2) {
        background: #CA7771;
    }

    .lp-preview-dots span:nth-child(3) {
        background: #9A9A6F;
    }

    .lp-preview-label {
        font-size: 12px;
        font-weight: 800;
        color: #777963;
    }

    .lp-preview-product {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 24px 4px 21px;
    }

    .lp-product-icon {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 15px;
        background: #F5E5C6;
        color: #404831;
    }

    .lp-preview-product h2 {
        margin: 0 0 6px;
        font-size: 19px;
        font-weight: 850;
        letter-spacing: -.4px;
        line-height: 1.3;
    }

    .lp-preview-product p {
        margin: 0;
        color: #797A65;
        font-size: 13px;
    }

    .lp-price-row {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-top: 11px;
        padding: 18px;
        border: 1px solid #40483114;
        border-radius: 12px;
        background: #F9F7F0;
    }

    .lp-price-row.best {
        border-color: #82A17B;
        background: #ECF5E9;
    }

    .lp-price-rank {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #E9E1CB;
        color: #404831;
        font-size: 13px;
        font-weight: 850;
    }

    .lp-price-row.best .lp-price-rank {
        background: #404831;
        color: white;
    }

    .lp-price-name {
        flex: 1;
        min-width: 0;
    }

    .lp-price-name strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
    }

    .lp-price-name small {
        display: block;
        margin-top: 4px;
        color: #747661;
        font-size: 12px;
        line-height: 1.4;
    }

    .lp-price-marker {
        padding: 7px 10px;
        border-radius: 7px;
        background: #404831;
        color: white;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .lp-price-bar {
        width: 54px;
        height: 7px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #D7D2C3;
    }

    .lp-preview-footer {
        margin-top: 18px;
        padding-top: 15px;
        border-top: 1px solid #40483116;
        text-align: center;
        font-size: 11px;
        color: #898A76;
    }

    /* ========================================
       BANDA DE BENEFICIOS
       ======================================== */

    .lp-benefits {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-top: 20px;
        padding: 23px 32px;
        border: 1px solid #40483114;
        border-radius: 17px;
        background: white;
        box-shadow: 0 6px 20px #40483108;
    }

    .lp-benefit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: #54573A;
        font-size: 14px;
        font-weight: 750;
        text-align: center;
    }

    .lp-benefit-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #F5E5C6;
        color: #404831;
        font-weight: 850;
    }

    /* ========================================
       SECCIÓN DE FUNCIONALIDADES
       ======================================== */

    .lp-features {
        margin-top: 50px;
    }

    .lp-section-heading {
        max-width: 780px;
        margin: 0 auto 32px;
        text-align: center;
    }

    .lp-section-kicker {
        color: #9A4542;
        font-size: 12px;
        font-weight: 850;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .lp-section-heading h2 {
        margin: 15px 0 12px;
        font-size: clamp(30px, 3vw, 42px);
        font-weight: 850;
        letter-spacing: -1.2px;
        line-height: 1.2;
    }

    .lp-section-heading p {
        margin: 0;
        color: #747661;
        font-size: 16px;
        line-height: 1.7;
    }

    .lp-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .lp-feature {
        min-height: 305px;
        padding: 38px;
        border: 1px solid #40483114;
        border-radius: 20px;
        background: #FFFFFF;
        box-shadow: 0 8px 25px #4048310A;
        transition: transform .2s, box-shadow .2s;
    }

    .lp-feature:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 35px #40483114;
    }

    .lp-feature-number {
        color: #9A4542;
        font-size: 12px;
        font-weight: 850;
        letter-spacing: 1.5px;
    }

    .lp-feature-icon {
        display: grid;
        place-items: center;
        width: 68px;
        height: 68px;
        margin: 22px 0 20px;
        border-radius: 17px;
        background: #F0E8D5;
        color: #404831;
    }

    .lp-feature h3 {
        margin: 0 0 14px;
        font-size: 22px;
        font-weight: 850;
        line-height: 1.3;
    }

    .lp-feature p {
        margin: 0;
        color: #747661;
        font-size: 16px;
        line-height: 1.75;
    }

    /* ========================================
       LLAMADO FINAL
       ======================================== */

    .lp-final {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
        margin-top: 42px;
        padding: 42px 52px;
        border: 1px solid #D9B9A3;
        border-radius: 23px;
        background: #F0DDD0;
    }

    .lp-final h2 {
        margin: 0 0 12px;
        font-size: clamp(26px, 2.7vw, 36px);
        font-weight: 850;
        letter-spacing: -.8px;
        line-height: 1.25;
    }

    .lp-final p {
        margin: 0;
        max-width: 650px;
        color: #54573A;
        font-size: 16px;
        line-height: 1.8;
    }

    .lp-button-dark {
        flex-shrink: 0;
        background: #404831;
        color: white;
    }

    .lp-button-dark:hover {
        background: #54573A;
    }

    /* ========================================
       RESPONSIVE - TABLETS
       ======================================== */

    @media (max-width: 1100px) {
        .lp-hero {
            grid-template-columns: 1fr;
            min-height: auto;
            gap: 45px;
            padding: 60px 45px;
        }

        .lp-hero-copy {
            max-width: 750px;
        }

        .lp-title {
            max-width: 750px;
        }

        .lp-hero-visual {
            max-width: 600px;
            margin: 0 auto;
        }

        .lp-preview {
            transform: none;
        }

        .lp-feature {
            min-height: auto;
            padding: 28px;
        }

        .lp-feature h3 {
            font-size: 20px;
        }

        .lp-feature p {
            font-size: 15px;
        }
    }

    /* ========================================
       RESPONSIVE - CELULARES
       ======================================== */

    @media (max-width: 700px) {
        .lp-wrap {
            padding: 16px 14px 45px;
        }

        .lp-hero {
            grid-template-columns: 1fr;
            gap: 34px;
            min-height: auto;
            padding: 38px 24px;
            border-radius: 20px;
        }

        .lp-title {
            margin-top: 24px;
            font-size: clamp(35px, 8vw, 43px);
            line-height: 1.1;
            letter-spacing: -1.5px;
        }

        .lp-description {
            font-size: 15px;
            line-height: 1.75;
        }

        .lp-actions {
            gap: 11px;
            margin-top: 27px;
        }

        .lp-button {
            min-height: 49px;
            padding: 13px 18px;
            font-size: 14px;
        }

        .lp-public-note {
            font-size: 12px;
        }

        .lp-preview {
            padding: 16px;
            transform: none;
        }

        .lp-preview-product {
            gap: 12px;
        }

        .lp-product-icon {
            width: 51px;
            height: 51px;
        }

        .lp-preview-product h2 {
            font-size: 15px;
        }

        .lp-preview-product p {
            font-size: 12px;
        }

        .lp-price-row {
            gap: 9px;
            padding: 13px 10px;
        }

        .lp-price-name strong {
            font-size: 12px;
        }

        .lp-price-name small {
            font-size: 10px;
        }

        .lp-price-marker {
            padding: 6px;
            font-size: 9px;
        }

        .lp-price-bar {
            width: 25px;
        }

        .lp-benefits {
            grid-template-columns: 1fr;
            gap: 16px;
            padding: 22px;
        }

        .lp-benefit {
            justify-content: flex-start;
            text-align: left;
        }

        .lp-features {
            margin-top: 42px;
        }

        .lp-section-heading {
            margin-bottom: 24px;
        }

        .lp-section-heading h2 {
            font-size: 29px;
        }

        .lp-section-heading p {
            font-size: 15px;
        }

        .lp-feature-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .lp-feature {
            min-height: auto;
            padding: 28px;
        }

        .lp-feature h3 {
            font-size: 20px;
        }

        .lp-feature p {
            font-size: 15px;
        }

        .lp-final {
            flex-direction: column;
            align-items: flex-start;
            gap: 25px;
            margin-top: 35px;
            padding: 32px 26px;
        }

        .lp-final h2 {
            font-size: 26px;
        }

        .lp-final p {
            font-size: 15px;
        }

        .lp-button-dark {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="lp-wrap">

    {{-- ====================================
         HERO PRINCIPAL
         ==================================== --}}

    <section class="lp-hero">

        <div class="lp-hero-copy">

            <div class="lp-eyebrow">
                <span class="lp-eyebrow-dot"></span>
                Compara, descubre y ahorra
            </div>

            <h1 class="lp-title">
                Comprar mejor empieza por
                <span>comparar.</span>
            </h1>

            <p class="lp-description">
                Descubre dónde encontrar los mejores precios.
                Compara productos entre distintas cadenas de
                supermercados y sucursales, consulta sus historiales
                y toma decisiones de compra más informadas.
            </p>

            <div class="lp-actions">

                <a href="{{ route('productos.index') }}"
                   class="lp-button lp-button-primary">
                    Explorar productos
                    <span aria-hidden="true">→</span>
                </a>

                <a href="{{ route('sucursales.index') }}"
                   class="lp-button lp-button-outline">
                    Ver sucursales
                </a>

            </div>

            <div class="lp-public-note">
                <span class="lp-note-check">✓</span>
                Puedes consultar y comparar sin crear una cuenta.
            </div>

        </div>

        {{-- TARJETA ILUSTRATIVA DE COMPARACIÓN --}}

        <div class="lp-hero-visual">

            <div class="lp-preview">

                <div class="lp-preview-top">

                    <div class="lp-preview-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <span class="lp-preview-label">
                        Vista de comparación
                    </span>

                </div>

                <div class="lp-preview-product">

                    <span class="lp-product-icon">

                        <svg width="30" height="30"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             aria-hidden="true">

                            <path d="M3 4h2l2 11h11l3-8H6"/>
                            <circle cx="9" cy="20" r="1"/>
                            <circle cx="18" cy="20" r="1"/>

                        </svg>

                    </span>

                    <div>
                        <h2>Un producto, distintas opciones</h2>
                        <p>Compara los valores por sucursal</p>
                    </div>

                </div>

                <div class="lp-price-row best">

                    <span class="lp-price-rank">1</span>

                    <div class="lp-price-name">
                        <strong>Primera alternativa</strong>
                        <small>El precio más conveniente</small>
                    </div>

                    <span class="lp-price-marker">
                        Mejor precio
                    </span>

                </div>

                <div class="lp-price-row">

                    <span class="lp-price-rank">2</span>

                    <div class="lp-price-name">
                        <strong>Segunda alternativa</strong>
                        <small>Otra sucursal disponible</small>
                    </div>

                    <span class="lp-price-bar"></span>

                </div>

                <div class="lp-price-row">

                    <span class="lp-price-rank">3</span>

                    <div class="lp-price-name">
                        <strong>Tercera alternativa</strong>
                        <small>Compara antes de elegir</small>
                    </div>

                    <span class="lp-price-bar"></span>

                </div>

                <div class="lp-preview-footer">
                    Ejemplo visual ilustrativo del comparador
                </div>

            </div>

        </div>

    </section>


    {{-- ====================================
         BANDA DE BENEFICIOS
         ==================================== --}}

    <section class="lp-benefits"
             aria-label="Beneficios de ComparaMarket">

        <div class="lp-benefit">
            <span class="lp-benefit-icon">✓</span>
            Navegación sin registro
        </div>

        <div class="lp-benefit">
            <span class="lp-benefit-icon">✓</span>
            Comparación entre supermercados
        </div>

        <div class="lp-benefit">
            <span class="lp-benefit-icon">✓</span>
            Consulta de historiales
        </div>

    </section>


    {{-- ====================================
         SECCIÓN DE FUNCIONALIDADES
         ==================================== --}}

    <section class="lp-features">

        <div class="lp-section-heading">

            <span class="lp-section-kicker">
                Todo en un solo lugar
            </span>

            <h2>
                ¿Qué puedes hacer en ComparaMarket?
            </h2>

            <p>
                Las herramientas que necesitas para comparar precios
                de manera sencilla y encontrar alternativas convenientes.
            </p>

        </div>

        <div class="lp-feature-grid">

            {{-- COMPARAR PRECIOS --}}

            <article class="lp-feature">

                <span class="lp-feature-number">01</span>

                <div class="lp-feature-icon">

                    <svg width="30" height="30"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <path d="M4 20V11h4v9"/>
                        <path d="M10 20V5h4v15"/>
                        <path d="M16 20v-7h4v7"/>
                        <path d="M2 20h20"/>

                    </svg>

                </div>

                <h3>Comparar precios</h3>

                <p>
                    Compara el precio más reciente de un producto
                    entre distintas sucursales y encuentra
                    la alternativa más económica.
                </p>

            </article>

            {{-- REVISAR HISTORIAL --}}

            <article class="lp-feature">

                <span class="lp-feature-number">02</span>

                <div class="lp-feature-icon">

                    <svg width="30" height="30"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <path d="M3 12a9 9 0 1 0 3-6.7"/>
                        <path d="M3 3v6h6"/>
                        <path d="M12 7v5l3 2"/>

                    </svg>

                </div>

                <h3>Revisar el historial</h3>

                <p>
                    Consulta los registros anteriores y descubre
                    cómo ha cambiado el precio de un producto
                    a lo largo del tiempo.
                </p>

            </article>

            {{-- APORTAR INFORMACIÓN --}}

            <article class="lp-feature">

                <span class="lp-feature-number">03</span>

                <div class="lp-feature-icon">

                    <svg width="30" height="30"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <path d="M12 21s-8-4.5-8-10.5a5 5 0 0 1 8-4 5 5 0 0 1 8 4C20 16.5 12 21 12 21Z"/>
                        <path d="M12 9v6M9 12h6"/>

                    </svg>

                </div>

                <h3>Aportar información</h3>

                <p>
                    Ayuda a mantener actualizados los precios.
                    Cuando quieras registrar uno nuevo,
                    podrás iniciar sesión o crear una cuenta.
                </p>

            </article>

        </div>

    </section>


    {{-- ====================================
         LLAMADO FINAL
         ==================================== --}}

    <section class="lp-final">

        <div>

            <h2>
                Encuentra dónde te conviene comprar.
            </h2>

            <p>
                Explora los productos disponibles, revisa las
                sucursales participantes y compara los precios
                registrados en un solo lugar.
            </p>

        </div>

        <a href="{{ route('productos.index') }}"
           class="lp-button lp-button-dark">

            Ir a productos
            <span aria-hidden="true">→</span>

        </a>

    </section>

</div>

@endsection
