
@extends('layouts.public')

@section('title', $producto->nombre . ' | ComparaMarket')

@php
    /*
    |--------------------------------------------------------------------------
    | Datos existentes para la comparación
    |--------------------------------------------------------------------------
    */

    $preciosOrdenados = $preciosVigentes
        ->sortBy(fn ($precio) => (float) $precio->valor)
        ->values();

    $precioMasBarato = $preciosOrdenados->first();
    $precioMasCaro = $preciosOrdenados->last();

    $ahorro = 0;

    if ($precioMasBarato && $precioMasCaro) {
        $ahorro = max(
            0,
            (float) $precioMasCaro->valor -
            (float) $precioMasBarato->valor
        );
    }
@endphp

@push('styles')
<style>
    /* ========================================
       CONTENEDOR GENERAL
       ======================================== */

    .pd-page {
        width: 100%;
        max-width: 1520px;
        margin: 0 auto;
        padding: 28px 30px 75px;
        color: #404831;
    }

    .pd-page a {
        text-decoration: none;
    }

    /* ========================================
       NAVEGACIÓN
       ======================================== */

    .pd-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .pd-back,
    .pd-history {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 45px;
        padding: 11px 18px;
        border-radius: 11px;
        font-size: 14px;
        font-weight: 800;
        transition: background .2s, transform .2s;
    }

    .pd-back {
        border: 1px solid #40483125;
        background: white;
        color: #404831;
    }

    .pd-back:hover {
        background: #F5E5C6;
    }

    .pd-history {
        background: #404831;
        color: white;
    }

    .pd-history:hover {
        background: #54573A;
        transform: translateY(-2px);
    }

    /* ========================================
       PRESENTACIÓN DEL PRODUCTO
       ======================================== */

    .pd-hero {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(310px, .8fr);
        gap: 32px;
        align-items: stretch;
        padding: 37px;
        border-radius: 26px;
        background: #404831;
        box-shadow: 0 20px 55px #29302420;
    }

    .pd-product {
        display: flex;
        align-items: center;
        gap: 30px;
        min-width: 0;
    }

    .pd-product-visual {
        display: grid;
        place-items: center;
        width: 190px;
        min-height: 215px;
        flex-shrink: 0;
        border-radius: 21px;
        background: #F5E5C6;
    }

    .pd-product-icon {
        display: grid;
        place-items: center;
        width: 112px;
        height: 112px;
        border-radius: 27px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 12px 27px #40483118;
    }

    .pd-product-information {
        min-width: 0;
    }

    .pd-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: #EBBCA1;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .pd-category {
        display: inline-flex;
        padding: 7px 12px;
        border: 1px solid #FFFFFF35;
        border-radius: 30px;
        background: #FFFFFF15;
        color: #F5E5C6;
        font-size: 12px;
        font-weight: 750;
    }

    .pd-product h1 {
        margin: 16px 0 8px;
        color: white;
        font-size: clamp(30px, 3vw, 46px);
        font-weight: 850;
        line-height: 1.17;
        letter-spacing: -1.4px;
        overflow-wrap: anywhere;
    }

    .pd-brand {
        margin: 0;
        color: #EBBCA1;
        font-size: 17px;
    }

    .pd-description {
        max-width: 660px;
        margin: 19px 0 0;
        color: #E9E5D6;
        font-size: 14px;
        line-height: 1.8;
    }

    /* ========================================
       TARJETA PRINCIPAL DE PRECIO
       ======================================== */

    .pd-best-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 31px;
        border-radius: 21px;
        background: #FFFDF8;
        color: #404831;
    }

    .pd-best-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .pd-best-label {
        color: #747661;
        font-size: 12px;
        font-weight: 850;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .pd-best-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #E9EEDC;
        color: #404831;
    }

    .pd-best-value {
        margin: 0;
        color: #404831;
        font-size: clamp(38px, 4vw, 59px);
        font-weight: 850;
        line-height: 1.1;
        letter-spacing: -2px;
    }

    .pd-best-description {
        margin: 10px 0 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.6;
    }

    .pd-best-branch {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
        padding: 14px 15px;
        border-radius: 11px;
        background: #EDF2E7;
        color: #404831;
        font-size: 14px;
        font-weight: 800;
    }

    .pd-best-empty {
        margin: 0;
        font-size: 25px;
        font-weight: 850;
        line-height: 1.35;
    }

    /* ========================================
       INFORMACIÓN DEL PRODUCTO
       ======================================== */

    .pd-data {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-top: 22px;
    }

    .pd-data-card {
        padding: 22px 25px;
        border: 1px solid #40483114;
        border-radius: 16px;
        background: white;
    }

    .pd-data-label {
        display: block;
        margin-bottom: 8px;
        color: #898A77;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .pd-data-value {
        display: block;
        color: #404831;
        font-size: 17px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* ========================================
       RESUMEN DE PRECIOS
       ======================================== */

    .pd-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-top: 22px;
    }

    .pd-stat-card {
        padding: 27px;
        border: 1px solid #40483115;
        border-radius: 19px;
        background: white;
        box-shadow: 0 7px 20px #40483109;
    }

    .pd-stat-card.featured {
        border-color: #B2C6A6;
        background: #EDF3E8;
    }

    .pd-stat-label {
        display: block;
        margin-bottom: 11px;
        color: #747661;
        font-size: 13px;
        font-weight: 750;
    }

    .pd-stat-value {
        display: block;
        margin: 0;
        color: #404831;
        font-size: clamp(26px, 2.7vw, 39px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .pd-stat-description {
        margin: 11px 0 0;
        color: #747661;
        font-size: 13px;
        line-height: 1.6;
    }

    /* ========================================
       ENCABEZADOS DE SECCIONES
       ======================================== */

    .pd-section {
        margin-top: 45px;
    }

    .pd-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 22px;
    }

    .pd-section-kicker {
        display: block;
        margin-bottom: 10px;
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .pd-section-heading h2 {
        margin: 0;
        color: #404831;
        font-size: clamp(26px, 2.6vw, 35px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .pd-section-heading p {
        margin: 9px 0 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
    }

    .pd-count {
        padding: 10px 16px;
        border-radius: 30px;
        background: #EDEEDC;
        color: #404831;
        font-size: 13px;
        font-weight: 800;
    }

    /* ========================================
       TABLA DE COMPARACIÓN
       ======================================== */

    .pd-table-container {
        overflow: hidden;
        border: 1px solid #40483118;
        border-radius: 20px;
        background: white;
        box-shadow: 0 8px 25px #4048310B;
    }

    .pd-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .pd-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        text-align: left;
    }

    .pd-table thead {
        background: #404831;
        color: white;
    }

    .pd-table th {
        padding: 19px 20px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pd-table td {
        padding: 21px 20px;
        border-bottom: 1px solid #40483112;
        color: #54573A;
        font-size: 14px;
        vertical-align: middle;
    }

    .pd-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .pd-table tbody tr:hover {
        background: #F9F7F0;
    }

    .pd-table .pd-best-row {
        background: #EDF3E8;
    }

    .pd-table .pd-best-row:hover {
        background: #E6EFDE;
    }

    .pd-branch-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pd-branch-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #F0E8D5;
        color: #404831;
    }

    .pd-best-row .pd-branch-icon {
        background: #D9E6D1;
    }

    .pd-branch-name {
        display: block;
        color: #404831;
        font-weight: 850;
    }

    .pd-branch-note {
        display: block;
        margin-top: 5px;
        color: #61835A;
        font-size: 11px;
        font-weight: 800;
    }

    .pd-price {
        color: #404831;
        font-size: 20px;
        font-weight: 850;
        white-space: nowrap;
    }

    .pd-price.best {
        color: #3F7141;
        font-size: 23px;
    }

    .pd-badge {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 7px 11px;
        border-radius: 30px;
        background: #E9EEDC;
        color: #404831;
        font-size: 11px;
        font-weight: 850;
        white-space: nowrap;
    }

    .pd-badge.expensive {
        background: #F4E2D8;
        color: #9A4542;
    }

    .pd-badge.neutral {
        background: #F2F0E9;
        color: #777963;
    }

    .pd-table-footer {
        padding: 18px 23px;
        border-top: 1px solid #40483115;
        background: #FFFDF8;
        color: #747661;
        font-size: 13px;
        line-height: 1.7;
    }

    /* ========================================
       ESTADO SIN PRECIOS
       ======================================== */

    .pd-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 55px 25px;
        border: 1px solid #40483117;
        border-radius: 20px;
        background: white;
        text-align: center;
    }

    .pd-empty-icon {
        display: grid;
        place-items: center;
        width: 75px;
        height: 75px;
        margin-bottom: 18px;
        border-radius: 20px;
        background: #F0E8D5;
        color: #404831;
    }

    .pd-empty h3 {
        margin: 0 0 10px;
        font-size: 22px;
        font-weight: 850;
    }

    .pd-empty p {
        max-width: 480px;
        margin: 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
    }

    /* ========================================
       REGISTRAR PRECIO
       ======================================== */

    .pd-contribute {
        margin-top: 45px;
        overflow: hidden;
        border: 1px solid #D9B9A3;
        border-radius: 22px;
        background: #F0DDD0;

        /* Evita que la barra de navegación tape
           el formulario al desplazarse */
        scroll-margin-top: 110px;
    }

    .pd-contribute-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        padding: 31px 37px;
        cursor: pointer;
        list-style: none;
    }

    .pd-contribute-summary::-webkit-details-marker {
        display: none;
    }

    .pd-contribute-summary::marker {
        content: "";
    }

    .pd-contribute-heading {
        min-width: 0;
    }

    .pd-contribute-heading h2 {
        margin: 0 0 8px;
        color: #404831;
        font-size: clamp(23px, 2.5vw, 32px);
        font-weight: 850;
        letter-spacing: -.7px;
    }

    .pd-contribute-heading p {
        margin: 0;
        color: #54573A;
        font-size: 14px;
        line-height: 1.7;
    }

    .pd-contribute-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        flex-shrink: 0;
        padding: 12px 21px;
        border-radius: 11px;
        background: #404831;
        color: white;
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pd-contribute[open] .pd-contribute-button {
        background: #54573A;
    }

    .pd-contribute-body {
        padding: 0 37px 35px;
    }

    .pd-auth-box,
    .pd-form-box {
        padding: 29px;
        border: 1px solid #40483112;
        border-radius: 16px;
        background: #FFFDF8;
    }

    .pd-auth-box {
        text-align: center;
    }

    .pd-auth-icon {
        display: grid;
        place-items: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 17px;
        border-radius: 16px;
        background: #F0E8D5;
        color: #404831;
    }

    .pd-auth-box h3,
    .pd-form-title {
        margin: 0 0 10px;
        color: #404831;
        font-size: 21px;
        font-weight: 850;
    }

    .pd-auth-box p {
        max-width: 550px;
        margin: 0 auto;
        color: #747661;
        font-size: 14px;
        line-height: 1.75;
    }

    .pd-auth-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 25px;
    }

    .pd-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        min-height: 49px;
        padding: 13px 23px;
        border: 0;
        border-radius: 11px;
        font: inherit;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .pd-button:hover {
        transform: translateY(-2px);
    }

    .pd-button-primary {
        background: #404831;
        color: white;
    }

    .pd-button-primary:hover {
        background: #54573A;
    }

    .pd-button-secondary {
        border: 1px solid #40483130;
        background: white;
        color: #404831;
    }

    .pd-button-secondary:hover {
        background: #F5E5C6;
    }

    /* ========================================
       FORMULARIO DE PRECIOS
       ======================================== */

    .pd-form-description {
        margin: 0 0 24px;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
    }

    .pd-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .pd-form-group {
        min-width: 0;
    }

    .pd-form-label {
        display: block;
        margin-bottom: 9px;
        color: #404831;
        font-size: 14px;
        font-weight: 800;
    }

    .pd-form-input {
        display: block;
        width: 100%;
        min-height: 52px;
        padding: 12px 15px;
        border: 1px solid #D7D8CC;
        border-radius: 11px;
        background: white;
        color: #404831;
        font: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .pd-form-input:focus {
        border-color: #9A9A6F;
        box-shadow: 0 0 0 4px #9A9A6F25;
    }

    .pd-money-field {
        position: relative;
    }

    .pd-money-prefix {
        position: absolute;
        top: 50%;
        left: 16px;
        transform: translateY(-50%);
        color: #777963;
        font-size: 16px;
        font-weight: 850;
        pointer-events: none;
    }

    .pd-money-field .pd-form-input {
        padding-left: 35px;
    }

    .pd-form-submit {
        margin-top: 23px;
    }

    .pd-field-error {
        margin: 8px 0 0;
        color: #9A4542;
        font-size: 12px;
        font-weight: 750;
    }

    /* ========================================
       MENSAJES DEL SISTEMA
       ======================================== */

    .pd-alert {
        margin-top: 22px;
        padding: 19px 22px;
        border-radius: 13px;
        font-size: 14px;
        line-height: 1.7;
    }

    .pd-alert-success {
        border: 1px solid #B2C6A6;
        background: #EDF3E8;
        color: #355B35;
        font-weight: 750;
    }

    .pd-alert-error {
        border: 1px solid #D8A49C;
        background: #FFF0EC;
        color: #9A4542;
    }

    .pd-alert-error ul {
        margin: 10px 0 0;
        padding-left: 20px;
        list-style: disc;
    }

    /* ========================================
       ACCESIBILIDAD
       ======================================== */

    .pd-page a:focus-visible,
    .pd-page button:focus-visible,
    .pd-page summary:focus-visible {
        outline: 3px solid #CA7771;
        outline-offset: 3px;
    }

    /* ========================================
       RESPONSIVE TABLETS
       ======================================== */

    @media (max-width: 1100px) {
        .pd-hero {
            grid-template-columns: 1fr;
        }

        .pd-product {
            align-items: center;
        }

        .pd-product-visual {
            width: 175px;
        }

        .pd-best-card {
            max-width: none;
        }
    }

    /* ========================================
       RESPONSIVE CELULARES
       ======================================== */

    @media (max-width: 700px) {
        .pd-page {
            padding: 17px 14px 50px;
        }

        .pd-navigation {
            align-items: stretch;
        }

        .pd-back,
        .pd-history {
            flex: 1;
            text-align: center;
            font-size: 12px;
        }

        .pd-hero {
            gap: 25px;
            padding: 25px;
            border-radius: 20px;
        }

        .pd-product {
            flex-direction: column;
            align-items: stretch;
            gap: 23px;
        }

        .pd-product-visual {
            width: 100%;
            min-height: 170px;
        }

        .pd-product-icon {
            width: 96px;
            height: 96px;
        }

        .pd-product h1 {
            font-size: 33px;
        }

        .pd-best-card {
            padding: 25px;
        }

        .pd-best-value {
            font-size: 42px;
        }

        .pd-data {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .pd-stats {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .pd-stat-card {
            padding: 23px;
        }

        .pd-section {
            margin-top: 35px;
        }

        .pd-section-heading h2 {
            font-size: 27px;
        }

        .pd-table th,
        .pd-table td {
            padding: 16px;
        }

        .pd-contribute {
            margin-top: 35px;
        }

        .pd-contribute-summary {
            flex-direction: column;
            align-items: stretch;
            padding: 25px;
        }

        .pd-contribute-button {
            width: 100%;
        }

        .pd-contribute-body {
            padding: 0 15px 20px;
        }

        .pd-auth-box,
        .pd-form-box {
            padding: 22px;
        }

        .pd-form-grid {
            grid-template-columns: 1fr;
        }

        .pd-auth-actions {
            flex-direction: column;
        }

        .pd-auth-actions .pd-button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="pd-page">

    {{-- ====================================
         NAVEGACIÓN
         ==================================== --}}

    <nav class="pd-navigation" aria-label="Navegación del producto">

        <a href="{{ route('productos.index') }}"
           class="pd-back">
            <span aria-hidden="true">←</span>
            Volver a productos
        </a>

        <a href="{{ route('productos.historial', $producto->id) }}"
           class="pd-history">
            Historial de precios
            <span aria-hidden="true">→</span>
        </a>

    </nav>


    {{-- ====================================
         PRESENTACIÓN PRINCIPAL DEL PRODUCTO
         ==================================== --}}

    <section class="pd-hero">

        <div class="pd-product">

            <div class="pd-product-visual">

                <div class="pd-product-icon">

                    <svg width="58" height="58"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         aria-hidden="true">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 8h12l1 12H5L6 8Z"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 8V6a3 3 0 0 1 6 0v2"/>

                    </svg>

                </div>

            </div>

            <div class="pd-product-information">

                <span class="pd-eyebrow">
                    ComparaMarket / Producto
                </span>

                <div>
                    <span class="pd-category">
                        {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}
                    </span>
                </div>

                <h1>{{ $producto->nombre }}</h1>

                <p class="pd-brand">
                    {{ $producto->marca ?? 'Sin marca' }}
                </p>

                @if ($producto->descripcion)

                    <p class="pd-description">
                        {{ $producto->descripcion }}
                    </p>

                @endif

            </div>

        </div>


        {{-- ====================================
             MEJOR PRECIO DESTACADO
             ==================================== --}}

        <div class="pd-best-card">

            <div class="pd-best-top">

                <span class="pd-best-label">
                    Mejor precio disponible
                </span>

                <div class="pd-best-icon">

                    <svg width="25" height="25"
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

            </div>

            @if ($precioMasBarato)

                <p class="pd-best-value">
                    ${{ number_format((float) $precioMasBarato->valor, 0, ',', '.') }}
                </p>

                <p class="pd-best-description">
                    El precio más económico entre los registros
                    disponibles de este producto.
                </p>

                <div class="pd-best-branch">

                    <span aria-hidden="true">✓</span>

                    <span>
                        {{ $precioMasBarato->sucursal['nombre'] ?? 'Sin sucursal' }}
                    </span>

                </div>

            @else

                <p class="pd-best-empty">
                    Sin precios registrados
                </p>

                <p class="pd-best-description">
                    Todavía no hay información de precios para
                    comparar este producto.
                </p>

            @endif

        </div>

    </section>


    {{-- ====================================
         INFORMACIÓN DEL PRODUCTO
         ==================================== --}}

    <section class="pd-data" aria-label="Datos del producto">

        <div class="pd-data-card">

            <span class="pd-data-label">
                Categoría
            </span>

            <span class="pd-data-value">
                {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}
            </span>

        </div>

        <div class="pd-data-card">

            <span class="pd-data-label">
                Código de barras
            </span>

            <span class="pd-data-value">
                {{ $producto->codigo_barra ?? 'No disponible' }}
            </span>

        </div>

    </section>


    {{-- ====================================
         RESUMEN DE PRECIOS
         ==================================== --}}

    @if ($preciosOrdenados->isNotEmpty())

        <section class="pd-stats" aria-label="Resumen de precios">

            <article class="pd-stat-card featured">

                <span class="pd-stat-label">
                    Mejor precio
                </span>

                <strong class="pd-stat-value">
                    ${{ number_format((float) $precioMasBarato->valor, 0, ',', '.') }}
                </strong>

                <p class="pd-stat-description">
                    {{ $precioMasBarato->sucursal['nombre'] ?? 'Sin sucursal' }}
                </p>

            </article>


            <article class="pd-stat-card">

                <span class="pd-stat-label">
                    Ahorro máximo
                </span>

                <strong class="pd-stat-value">
                    ${{ number_format($ahorro, 0, ',', '.') }}
                </strong>

                <p class="pd-stat-description">
                    Diferencia entre el precio más alto
                    y el más bajo registrado.
                </p>

            </article>


            <article class="pd-stat-card">

                <span class="pd-stat-label">
                    Precios encontrados
                </span>

                <strong class="pd-stat-value">
                    {{ $preciosOrdenados->count() }}
                </strong>

                <p class="pd-stat-description">
                    Registros recientes disponibles
                    para comparar entre sucursales.
                </p>

            </article>

        </section>

    @endif


    {{-- ====================================
         COMPARACIÓN DE PRECIOS
         ==================================== --}}

    <section class="pd-section">

        <div class="pd-section-heading">

            <div>

                <span class="pd-section-kicker">
                    Comparación entre sucursales
                </span>

                <h2>
                    Comparación de precios
                </h2>

                <p>
                    Consulta los precios disponibles,
                    ordenados del más económico al más caro.
                </p>

            </div>

            <span class="pd-count">
                {{ $preciosOrdenados->count() }}
                {{ $preciosOrdenados->count() === 1 ? 'precio' : 'precios' }}
            </span>

        </div>


        @if ($preciosOrdenados->isEmpty())

            <div class="pd-empty">

                <div class="pd-empty-icon">

                    <svg width="38" height="38"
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

                <h3>
                    Todavía no existen precios registrados
                </h3>

                <p>
                    Este producto aún no tiene precios para comparar.
                    Puedes colaborar registrando el primero.
                </p>

            </div>

        @else

            <div class="pd-table-container">

                <div class="pd-table-scroll">

                    <table class="pd-table">

                        <thead>

                            <tr>

                                <th scope="col">
                                    Supermercado / Sucursal
                                </th>

                                <th scope="col">
                                    Comuna
                                </th>

                                <th scope="col">
                                    Última actualización
                                </th>

                                <th scope="col">
                                    Precio
                                </th>

                                <th scope="col">
                                    Estado
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($preciosOrdenados as $indice => $precio)

                                @php
                                    $esMasBarato = $indice === 0;

                                    $esMasCaro = $indice ===
                                        ($preciosOrdenados->count() - 1);
                                @endphp

                                <tr class="{{ $esMasBarato ? 'pd-best-row' : '' }}">

                                    {{-- SUCURSAL --}}

                                    <td>

                                        <div class="pd-branch-cell">

                                            <span class="pd-branch-icon">

                                                <svg width="23" height="23"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.7"
                                                     aria-hidden="true">

                                                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/>

                                                </svg>

                                            </span>

                                            <div>

                                                <strong class="pd-branch-name">
                                                    {{ $precio->sucursal['nombre'] ?? 'Sin sucursal' }}
                                                </strong>

                                                @if ($esMasBarato)

                                                    <span class="pd-branch-note">
                                                        Mejor opción
                                                    </span>

                                                @endif

                                            </div>

                                        </div>

                                    </td>


                                    {{-- COMUNA --}}

                                    <td>
                                        {{ $precio->sucursal['comuna'] ?? 'Sin comuna' }}
                                    </td>


                                    {{-- FECHA --}}

                                    <td>
                                        @if (!empty($precio->fecha_hora))

                                            {{ \Carbon\Carbon::parse($precio->fecha_hora)->timezone('America/Santiago')->format('d/m/Y H:i') }}

                                        @else

                                            Sin fecha

                                        @endif
                                    </td>


                                    {{-- PRECIO --}}

                                    <td>

                                        <strong class="pd-price {{ $esMasBarato ? 'best' : '' }}">

                                            ${{ number_format((float) $precio->valor, 0, ',', '.') }}

                                        </strong>

                                    </td>


                                    {{-- ESTADO --}}

                                    <td>

                                        @if ($esMasBarato)

                                            <span class="pd-badge">
                                                ✓ Más barato
                                            </span>

                                        @elseif ($esMasCaro && $preciosOrdenados->count() > 1)

                                            <span class="pd-badge expensive">
                                                Más caro
                                            </span>

                                        @else

                                            <span class="pd-badge neutral">
                                                Disponible
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="pd-table-footer">

                    Los precios corresponden a los registros más recientes
                    disponibles por sucursal. La primera alternativa
                    representa el menor precio registrado para este producto.

                </div>

            </div>

        @endif

    </section>


    {{-- ====================================
         MENSAJES DEL SISTEMA
         ==================================== --}}

    @if (session('success'))

        <div class="pd-alert pd-alert-success" role="status">

            ✓ {{ session('success') }}

        </div>

    @endif


    {{-- ====================================
         REGISTRAR NUEVO PRECIO
         ==================================== --}}

    {{--
        CAMBIO IMPORTANTE:
        Abrimos el formulario en dos situaciones:

        1. Si existen errores de validación.
        2. Si Laravel acaba de devolver al usuario
           después de iniciar sesión o registrarse.
    --}}

    <details
        class="pd-contribute"
        id="registrar-precio"
        @if ($errors->any() || session('abrir_registro_precio')) open @endif
    >

        <summary class="pd-contribute-summary">

            <div class="pd-contribute-heading">

                <h2>
                    ¿Encontraste un precio diferente?
                </h2>

                <p>
                    Ayuda a mantener actualizados los precios
                    compartiendo información con otros usuarios.
                </p>

            </div>

            <span class="pd-contribute-button">

                + Registrar nuevo precio

            </span>

        </summary>


        <div class="pd-contribute-body">

            @if ($errors->any())

                <div class="pd-alert pd-alert-error" role="alert">

                    <strong>
                        No se pudo registrar el precio:
                    </strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ====================================
                 USUARIOS AUTENTICADOS
                 ==================================== --}}

            @auth

                <div class="pd-form-box">

                    <h3 class="pd-form-title">
                        Registrar precio
                    </h3>

                    <p class="pd-form-description">
                        Selecciona la sucursal donde encontraste
                        el producto e ingresa su precio en pesos chilenos.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('productos.precios.store', $producto->id) }}"
                    >

                        @csrf

                        <div class="pd-form-grid">

                            {{-- SUCURSAL --}}

                            <div class="pd-form-group">

                                <label
                                    for="id_sucursal"
                                    class="pd-form-label"
                                >
                                    Sucursal
                                </label>

                                <select
                                    id="id_sucursal"
                                    name="id_sucursal"
                                    class="pd-form-input"
                                    required
                                >

                                    <option value="">
                                        Selecciona una sucursal
                                    </option>

                                    @foreach ($sucursales as $sucursal)

                                        <option
                                            value="{{ $sucursal->id }}"
                                            @selected((string) old('id_sucursal') === (string) $sucursal->id)
                                        >

                                            {{ $sucursal->nombre }} - {{ $sucursal->direccion }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('id_sucursal')

                                    <p class="pd-field-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- PRECIO --}}

                            <div class="pd-form-group">

                                <label
                                    for="valor"
                                    class="pd-form-label"
                                >
                                    Precio del producto (CLP)
                                </label>

                                <div class="pd-money-field">

                                    <span class="pd-money-prefix">
                                        $
                                    </span>

                                    <input
                                        type="number"
                                        id="valor"
                                        name="valor"
                                        min="1"
                                        max="{{ config('precios.maximo_clp') }}"
                                        step="1"
                                        value="{{ old('valor') }}"
                                        placeholder="Ej: 1290"
                                        class="pd-form-input"
                                        required
                                    >

                                </div>

                                @error('valor')

                                    <p class="pd-field-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>

                        </div>

                        <div class="pd-form-submit">

                            <button
                                type="submit"
                                class="pd-button pd-button-primary"
                            >
                                + Registrar precio
                            </button>

                        </div>

                    </form>

                </div>


            {{-- ====================================
                 VISITANTES SIN INICIAR SESIÓN
                 ==================================== --}}

            @else

                <div class="pd-auth-box">

                    <div class="pd-auth-icon">

                        <svg width="30" height="30"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             aria-hidden="true">

                            <rect x="5" y="10" width="14" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                        </svg>

                    </div>

                    <h3>
                        Inicia sesión para aportar un precio
                    </h3>

                    <p>
                        Puedes consultar productos y comparar precios
                        sin registrarte. Para compartir un nuevo precio,
                        necesitas iniciar sesión o crear una cuenta.
                    </p>

                    <div class="pd-auth-actions">

                        <a
                            href="{{ route('login') }}"
                            class="pd-button pd-button-primary"
                        >
                            Iniciar sesión
                        </a>

                        @if (Route::has('register'))

                            <a
                                href="{{ route('register') }}"
                                class="pd-button pd-button-secondary"
                            >
                                Crear cuenta
                            </a>

                        @endif

                    </div>

                </div>

            @endauth

        </div>

    </details>

</div>

{{-- ====================================
     VENTANA EMERGENTE DE AUTENTICACIÓN
     ==================================== --}}

@include('productos.partials.auth-modal')

@endsection


{{-- ====================================
     DESPLAZAMIENTO AUTOMÁTICO
     DESPUÉS DE INICIAR SESIÓN
     ==================================== --}}

@if (session('abrir_registro_precio'))

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const formulario = document.getElementById('registrar-precio');

            if (!formulario) {
                return;
            }

            // Asegurar que el formulario esté desplegado.
            formulario.open = true;

            // Desplazarse hasta el formulario.
            formulario.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        });
    </script>
    @endpush

@endif
