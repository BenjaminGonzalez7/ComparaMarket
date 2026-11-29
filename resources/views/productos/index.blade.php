
@extends('layouts.public')

@section('title', 'Productos | ComparaMarket')

@push('styles')
<style>
    /* ========================================
       COMPARAMARKET - CATÁLOGO DE PRODUCTOS
       ======================================== */

    .pr-page {
        width: 100%;
        max-width: 1520px;
        margin: 0 auto;
        padding: 28px 30px 75px;
    }

    /* ========================================
       ENCABEZADO Y BUSCADOR
       ======================================== */

    .pr-hero {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, .65fr);
        align-items: center;
        gap: 45px;
        min-height: 340px;
        padding: 55px 65px;
        border-radius: 27px;
        background: #404831;
        color: white;
        box-shadow: 0 20px 55px #29302420;
    }

    .pr-hero::after {
        content: "";
        position: absolute;
        width: 380px;
        height: 380px;
        right: -130px;
        top: -200px;
        border-radius: 50%;
        background: #9A9A6F25;
        pointer-events: none;
    }

    .pr-hero-content,
    .pr-hero-art {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .pr-eyebrow {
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

    .pr-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .pr-hero h1 {
        max-width: 720px;
        margin: 22px 0 16px;
        font-size: clamp(36px, 3.7vw, 59px);
        font-weight: 850;
        line-height: 1.1;
        letter-spacing: -1.8px;
    }

    .pr-hero h1 span {
        color: #EBBCA1;
    }

    .pr-hero-description {
        max-width: 650px;
        margin: 0;
        font-size: 16px;
        line-height: 1.8;
        color: #F5E5C6;
    }

    .pr-hero-art {
        display: flex;
        justify-content: center;
    }

    .pr-art-card {
        display: flex;
        align-items: center;
        gap: 24px;
        width: 100%;
        max-width: 380px;
        padding: 28px;
        border: 1px solid #FFFFFF30;
        border-radius: 22px;
        background: #FFFFFF12;
        box-shadow: 0 20px 50px #1E241C20;
        backdrop-filter: blur(8px);
    }

    .pr-art-icon {
        display: grid;
        place-items: center;
        width: 90px;
        height: 90px;
        flex-shrink: 0;
        border-radius: 23px;
        background: #F5E5C6;
        color: #404831;
    }

    .pr-art-text strong {
        display: block;
        margin-bottom: 7px;
        font-size: 19px;
        line-height: 1.3;
    }

    .pr-art-text span {
        display: block;
        font-size: 13px;
        line-height: 1.6;
        color: #F5E5C6;
    }

    /* ========================================
       PANEL DE BÚSQUEDA
       ======================================== */

    .pr-search-panel {
        position: relative;
        z-index: 2;
        margin: -34px 38px 0;
        padding: 27px 32px;
        border: 1px solid #40483115;
        border-radius: 21px;
        background: #FFFDF8;
        box-shadow: 0 18px 45px #40483118;
    }

    .pr-search-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
    }

    .pr-search-top h2 {
        margin: 0 0 5px;
        color: #404831;
        font-size: 21px;
        font-weight: 850;
    }

    .pr-search-top p {
        margin: 0;
        color: #747661;
        font-size: 14px;
    }

    .pr-search-label {
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pr-search-form {
        display: flex;
        align-items: stretch;
        gap: 12px;
    }

    .pr-search-field {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .pr-search-icon {
        position: absolute;
        top: 50%;
        left: 19px;
        width: 22px;
        height: 22px;
        transform: translateY(-50%);
        color: #838672;
        pointer-events: none;
    }

    .pr-search-input {
        width: 100%;
        height: 56px;
        padding: 0 19px 0 54px;
        border: 1px solid #DADBD0;
        border-radius: 12px;
        background: #FFFFFF;
        color: #404831;
        font: inherit;
        font-size: 15px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .pr-search-input::placeholder {
        color: #9A9B8C;
    }

    .pr-search-input:focus {
        border-color: #9A9A6F;
        box-shadow: 0 0 0 4px #9A9A6F22;
    }

    .pr-search-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-width: 150px;
        padding: 0 26px;
        border: 0;
        border-radius: 12px;
        background: #9A4542;
        color: #FFFFFF;
        font: inherit;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .pr-search-button:hover {
        background: #B65D56;
        transform: translateY(-1px);
    }

    .pr-clear-search {
        display: inline-flex;
        align-items: center;
        margin-top: 13px;
        color: #9A4542;
        font-size: 13px;
        font-weight: 750;
    }

    .pr-clear-search:hover {
        text-decoration: underline;
    }

    /* ========================================
       ENCABEZADO DEL CATÁLOGO
       ======================================== */

    .pr-catalog {
        margin-top: 55px;
    }

    .pr-catalog-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 25px;
    }

    .pr-section-eyebrow {
        display: block;
        margin-bottom: 10px;
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .pr-catalog-heading h2 {
        margin: 0;
        color: #404831;
        font-size: clamp(26px, 2.7vw, 36px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .pr-catalog-heading p {
        margin: 9px 0 0;
        color: #747661;
        font-size: 15px;
        line-height: 1.7;
    }

    .pr-count {
        flex-shrink: 0;
        padding: 10px 16px;
        border: 1px solid #40483120;
        border-radius: 40px;
        background: #EDEEDC;
        color: #404831;
        font-size: 13px;
        font-weight: 800;
    }

    /* ========================================
       TARJETAS DE PRODUCTOS
       ======================================== */

    .pr-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .pr-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid #40483115;
        border-radius: 20px;
        background: #FFFFFF;
        box-shadow: 0 8px 25px #4048310B;
        transition: transform .2s, box-shadow .2s;
    }

    .pr-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 38px #40483118;
    }

    .pr-card-cover {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 170px;
        padding: 28px;
        background: #F0E8D5;
        border-bottom: 1px solid #4048310B;
    }

    .pr-card:nth-child(4n+2) .pr-card-cover {
        background: #E9EBD9;
    }

    .pr-card:nth-child(4n+3) .pr-card-cover {
        background: #F4E2D8;
    }

    .pr-card:nth-child(4n+4) .pr-card-cover {
        background: #EBE6D9;
    }

    .pr-card-icon {
        display: grid;
        place-items: center;
        width: 92px;
        height: 92px;
        border: 1px solid #40483112;
        border-radius: 24px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 10px 22px #40483110;
    }

    .pr-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 23px;
    }

    .pr-category {
        align-self: flex-start;
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        padding: 7px 11px;
        border-radius: 40px;
        background: #EFF0E4;
        color: #54573A;
        font-size: 11px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .pr-card-title {
        margin: 15px 0 6px;
        color: #404831;
        font-size: 19px;
        font-weight: 850;
        line-height: 1.35;
        letter-spacing: -.4px;
        overflow-wrap: anywhere;
    }

    .pr-card-brand {
        margin: 0;
        color: #747661;
        font-size: 14px;
    }

    .pr-card-code {
        margin: 18px 0 0;
        padding-top: 14px;
        border-top: 1px solid #40483112;
        color: #898A79;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .pr-card-code strong {
        display: block;
        margin-bottom: 2px;
        color: #54573A;
        font-weight: 800;
    }

    .pr-card-actions {
        display: grid;
        gap: 10px;
        margin-top: auto;
        padding-top: 24px;
    }

    .pr-card-primary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 49px;
        padding: 12px 15px;
        border-radius: 11px;
        background: #404831;
        color: #FFFFFF;
        text-align: center;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: background .2s;
    }

    .pr-card-primary:hover {
        background: #54573A;
    }

    .pr-card-secondary {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #40483126;
        border-radius: 10px;
        color: #54573A;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
        transition: background .2s;
    }

    .pr-card-secondary:hover {
        background: #F5E5C660;
    }

    /* ========================================
       SIN RESULTADOS
       ======================================== */

    .pr-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 65px 25px;
        border: 1px solid #40483115;
        border-radius: 22px;
        background: #FFFFFF;
        text-align: center;
    }

    .pr-empty-icon {
        display: grid;
        place-items: center;
        width: 80px;
        height: 80px;
        margin-bottom: 22px;
        border-radius: 22px;
        background: #F0E8D5;
        color: #404831;
    }

    .pr-empty h3 {
        margin: 0 0 10px;
        color: #404831;
        font-size: 24px;
        font-weight: 850;
    }

    .pr-empty p {
        max-width: 450px;
        margin: 0;
        color: #747661;
        font-size: 15px;
        line-height: 1.7;
    }

    .pr-empty-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 24px;
        padding: 13px 22px;
        border-radius: 11px;
        background: #404831;
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
    }

    /* ========================================
       INFORMACIÓN INFERIOR
       ======================================== */

    .pr-info {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-top: 42px;
    }

    .pr-info-card {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 25px;
        border: 1px solid #40483112;
        border-radius: 17px;
        background: #FFFDF8;
    }

    .pr-info-icon {
        display: grid;
        place-items: center;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 14px;
        background: #F0E8D5;
        color: #404831;
    }

    .pr-info-card h3 {
        margin: 0 0 8px;
        color: #404831;
        font-size: 16px;
        font-weight: 850;
    }

    .pr-info-card p {
        margin: 0;
        color: #747661;
        font-size: 13px;
        line-height: 1.7;
    }

    /* ========================================
       ACCESIBILIDAD
       ======================================== */

    .pr-page a:focus-visible,
    .pr-page button:focus-visible {
        outline: 3px solid #CA7771;
        outline-offset: 3px;
    }

    /* ========================================
       PANTALLAS MEDIANAS
       ======================================== */

    @media (max-width: 1250px) {
        .pr-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1000px) {
        .pr-hero {
            grid-template-columns: 1fr;
            gap: 25px;
            padding: 45px;
        }

        .pr-hero-art {
            justify-content: flex-start;
        }

        .pr-art-card {
            max-width: 480px;
        }

        .pr-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pr-info {
            grid-template-columns: 1fr;
        }
    }

    /* ========================================
       TELÉFONOS
       ======================================== */

    @media (max-width: 650px) {
        .pr-page {
            padding: 16px 14px 50px;
        }

        .pr-hero {
            min-height: auto;
            padding: 38px 25px 75px;
            gap: 30px;
            border-radius: 20px;
        }

        .pr-hero h1 {
            font-size: clamp(33px, 8vw, 43px);
        }

        .pr-hero-description {
            font-size: 14px;
        }

        .pr-art-card {
            padding: 18px;
        }

        .pr-art-icon {
            width: 65px;
            height: 65px;
        }

        .pr-art-text strong {
            font-size: 16px;
        }

        .pr-search-panel {
            margin: -36px 12px 0;
            padding: 23px 19px;
        }

        .pr-search-top {
            align-items: flex-start;
            flex-direction: column;
            gap: 6px;
        }

        .pr-search-top h2 {
            font-size: 19px;
        }

        .pr-search-label {
            display: none;
        }

        .pr-search-form {
            flex-direction: column;
        }

        .pr-search-button {
            min-height: 50px;
        }

        .pr-catalog {
            margin-top: 42px;
        }

        .pr-catalog-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .pr-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .pr-card-cover {
            min-height: 145px;
        }

        .pr-card-body {
            padding: 23px;
        }

        .pr-info {
            gap: 14px;
            margin-top: 32px;
        }

        .pr-info-card {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')

<div class="pr-page">

    {{-- ====================================
         ENCABEZADO
         ==================================== --}}

    <section class="pr-hero">

        <div class="pr-hero-content">

            <div class="pr-eyebrow">
                <span class="pr-eyebrow-dot"></span>
                Explora y compara
            </div>

            <h1>
                Encuentra los mejores
                <span>precios.</span>
            </h1>

            <p class="pr-hero-description">
                Explora los productos disponibles, busca por nombre,
                marca o código de barras y compara los precios
                registrados entre distintas sucursales.
            </p>

        </div>

        <div class="pr-hero-art" aria-hidden="true">

            <div class="pr-art-card">

                <div class="pr-art-icon">

                    <svg width="46" height="46"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.6">

                        <path d="M3 4h2l2 11h11l3-8H6"/>
                        <circle cx="9" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                        <path d="M10 5h8"/>

                    </svg>

                </div>

                <div class="pr-art-text">
                    <strong>Una compra más inteligente</strong>
                    <span>
                        Distintos supermercados,
                        una sola plataforma.
                    </span>
                </div>

            </div>

        </div>

    </section>


    {{-- ====================================
         BUSCADOR
         ==================================== --}}

    <section class="pr-search-panel"
             aria-labelledby="pr-search-heading">

        <div class="pr-search-top">

            <div>
                <h2 id="pr-search-heading">
                    Buscar productos
                </h2>

                <p>
                    Encuentra lo que necesitas de forma rápida.
                </p>
            </div>

            <span class="pr-search-label">
                Búsqueda de productos
            </span>

        </div>

        <form method="GET"
              action="{{ route('productos.index') }}"
              class="pr-search-form"
              role="search">

            <div class="pr-search-field">

                <svg class="pr-search-icon"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     aria-hidden="true">

                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round"
                          d="m20 20-4-4"/>

                </svg>

                <input
                    type="search"
                    name="buscar"
                    value="{{ $buscar ?? '' }}"
                    placeholder="Buscar por nombre, marca o código de barras..."
                    aria-label="Buscar productos"
                    class="pr-search-input"
                >

            </div>

            <button type="submit"
                    class="pr-search-button">

                Buscar
                <span aria-hidden="true">→</span>

            </button>

        </form>

        @if (filled($buscar))

            <a href="{{ route('productos.index') }}"
               class="pr-clear-search">

                Limpiar búsqueda
                <span aria-hidden="true">&nbsp;×</span>

            </a>

        @endif

    </section>


    {{-- ====================================
         CATÁLOGO DE PRODUCTOS
         ==================================== --}}

    <section class="pr-catalog">

        <div class="pr-catalog-heading">

            <div>

                <span class="pr-section-eyebrow">
                    Catálogo ComparaMarket
                </span>

                <h2>
                    @if (filled($buscar))
                        Resultados de búsqueda
                    @else
                        Productos disponibles
                    @endif
                </h2>

                <p>
                    @if (filled($buscar))
                        Productos encontrados para "{{ $buscar }}".
                    @else
                        Selecciona un producto para consultar
                        sus precios e historial.
                    @endif
                </p>

            </div>

            <span class="pr-count">
                {{ $productos->total() }}
                {{ $productos->total() === 1 ? 'producto' : 'productos' }}
            </span>

        </div>


        @if ($productos->isEmpty())

            {{-- SIN RESULTADOS --}}

            <div class="pr-empty">

                <div class="pr-empty-icon">

                    <svg width="38" height="38"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round"
                              d="m20 20-4-4"/>

                    </svg>

                </div>

                <h3>No encontramos productos</h3>

                <p>
                    No encontramos productos que coincidan con tu búsqueda.
                    Prueba con otro nombre, marca o código de barras.
                </p>

                <a href="{{ route('productos.index') }}"
                   class="pr-empty-link">

                    Ver todos los productos

                </a>

            </div>

        @else

            {{-- GRID DE PRODUCTOS --}}

            <div class="pr-grid">

                @foreach ($productos as $producto)

                    <article class="pr-card">

                        {{-- ICONO DEL PRODUCTO --}}

                        <div class="pr-card-cover">

                            <div class="pr-card-icon">

                                <x-imagen-producto :producto="$producto">
                                    <svg width="47" height="47"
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
                                </x-imagen-producto>

                            </div>

                        </div>

                        {{-- INFORMACIÓN DEL PRODUCTO --}}

                        <div class="pr-card-body">

                            @if ($producto->categoria['nombre'] ?? false)

                                <span class="pr-category">
                                    {{ $producto->categoria['nombre'] }}
                                </span>

                            @endif

                            <h3 class="pr-card-title">
                                {{ $producto->nombre }}
                            </h3>

                            <p class="pr-card-brand">
                                {{ $producto->marca ?? 'Sin marca' }}
                            </p>

                            <div class="pr-card-code">

                                <strong>
                                    Código de barras
                                </strong>

                                <span>
                                    {{ $producto->codigo_barra ?? 'No disponible' }}
                                </span>

                            </div>

                            {{-- ACCIONES PÚBLICAS --}}

                            <div class="pr-card-actions">

                                <a
                                    href="{{ route('productos.show', $producto->id) }}"
                                    class="pr-card-primary"
                                >

                                    Comparar precios
                                    <span aria-hidden="true">→</span>

                                </a>

                                <a
                                    href="{{ route('productos.historial', $producto->id) }}"
                                    class="pr-card-secondary"
                                >

                                    Ver historial

                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

        <x-paginacion :paginador="$productos" />

    </section>


    {{-- ====================================
         INFORMACIÓN COMPLEMENTARIA
         ==================================== --}}

    <section class="pr-info"
             aria-label="Ventajas de comparar precios">

        <article class="pr-info-card">

            <div class="pr-info-icon">

                <svg width="26" height="26"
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

            <div>

                <h3>Compara fácilmente</h3>

                <p>
                    Consulta los precios disponibles
                    de un mismo producto entre sucursales.
                </p>

            </div>

        </article>


        <article class="pr-info-card">

            <div class="pr-info-icon">

                <svg width="26" height="26"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     aria-hidden="true">

                    <circle cx="12" cy="12" r="8"/>
                    <path stroke-linecap="round"
                          d="M12 8v4l2.5 2"/>

                </svg>

            </div>

            <div>

                <h3>Ahorra tiempo</h3>

                <p>
                    Revisa diferentes alternativas
                    sin consultar cada supermercado por separado.
                </p>

            </div>

        </article>


        <article class="pr-info-card">

            <div class="pr-info-icon">

                <svg width="26" height="26"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     aria-hidden="true">

                    <path stroke-linecap="round"
                          d="M6 20V10M12 20V4M18 20v-7"/>

                </svg>

            </div>

            <div>

                <h3>Compra informado</h3>

                <p>
                    Consulta los precios registrados
                    y toma mejores decisiones de compra.
                </p>

            </div>

        </article>

    </section>

</div>

@endsection
