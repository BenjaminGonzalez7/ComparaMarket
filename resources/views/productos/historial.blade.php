@extends('layouts.public')

@section('title', 'Historial - ' . $producto->nombre . ' | ComparaMarket')

@php
    /*
    |--------------------------------------------------------------------------
    | FILTROS DEL HISTORIAL
    |--------------------------------------------------------------------------
    */

    $periodo = (string) request('periodo', '1');

    if (!in_array($periodo, ['1', '3', '6', '12'], true)) {
        $periodo = '1';
    }

    $sucursalSeleccionada = (string) ($sucursalSeleccionada ?? '');

    $sucursalesHistorial = $sucursalesHistorial ?? collect();

    $fechaInicio = now()->subMonths((int) $periodo);

    /*
    |--------------------------------------------------------------------------
    | APLICAR EL FILTRO DE PERÍODO
    |--------------------------------------------------------------------------
    |
    | El controlador ya entrega el historial filtrado por sucursal.
    | Nunca recuperamos datos de otras sucursales ni fechas.
    |
    */

    $registrosPeriodo = $historial
        ->filter(function ($precio) use ($fechaInicio) {
            if (empty($precio->fecha_hora)) {
                return false;
            }

            return \Carbon\Carbon::parse($precio->fecha_hora)
                ->gte($fechaInicio);
        })
        ->values();

    $sinRegistrosPeriodo = $registrosPeriodo->isEmpty()
        && $historial->isNotEmpty();

    $historialFiltrado = $registrosPeriodo;

    /*
    |--------------------------------------------------------------------------
    | ORDENAR REGISTROS
    |--------------------------------------------------------------------------
    */

    $historialOrdenado = $historialFiltrado
        ->sortByDesc(function ($precio) {
            return empty($precio->fecha_hora)
                ? 0
                : \Carbon\Carbon::parse($precio->fecha_hora)->timestamp;
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | DATOS PARA EL GRÁFICO
    |--------------------------------------------------------------------------
    */

    $historialGrafico = $historialFiltrado
        ->filter(fn ($precio) => !empty($precio->fecha_hora))
        ->sortBy(function ($precio) {
            return \Carbon\Carbon::parse($precio->fecha_hora)->timestamp;
        })
        ->values();

    $fechasGrafico = $historialGrafico
        ->map(function ($precio) {
            return \Carbon\Carbon::parse($precio->fecha_hora)
                ->format('d/m/Y');
        })
        ->all();

    $valoresGrafico = $historialGrafico
        ->map(function ($precio) {
            return (float) $precio->valor;
        })
        ->all();

    /*
    |--------------------------------------------------------------------------
    | ESTADÍSTICAS
    |--------------------------------------------------------------------------
    */

    $registroReciente = $historialOrdenado->first();

    $precioReciente = $registroReciente
        ? (float) $registroReciente->valor
        : null;

    $precioMinimo = $historialFiltrado->isNotEmpty()
        ? (float) $historialFiltrado->min('valor')
        : null;

    $precioMaximo = $historialFiltrado->isNotEmpty()
        ? (float) $historialFiltrado->max('valor')
        : null;

    $cantidadRegistros = $historialFiltrado->count();

    $nombreSucursalSeleccionada = $sucursalSeleccionada === ''
        ? 'Todas las sucursales'
        : collect($sucursalesHistorial)
            ->firstWhere('id', $sucursalSeleccionada)['nombre']
                ?? 'Sucursal seleccionada';
@endphp

@push('styles')
<style>
    /*
    |--------------------------------------------------------------------------
    | COMPARAMARKET - HISTORIAL DE PRECIOS
    |--------------------------------------------------------------------------
    */

    .hi-page {
        width: 100%;
        max-width: 1520px;
        margin: 0 auto;
        padding: 28px 30px 75px;
        color: #404831;
    }

    .hi-page a {
        text-decoration: none;
    }

    /*
    |--------------------------------------------------------------------------
    | NAVEGACIÓN
    |--------------------------------------------------------------------------
    */

    .hi-navigation {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .hi-back {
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

    .hi-back:hover {
        background: #F5E5C6;
    }

    .hi-navigation-label {
        color: #777963;
        font-size: 13px;
        font-weight: 750;
    }

    /*
    |--------------------------------------------------------------------------
    | PORTADA
    |--------------------------------------------------------------------------
    */

    .hi-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, .8fr);
        align-items: center;
        gap: 40px;
        min-height: 310px;
        overflow: hidden;
        padding: 52px 65px;
        border-radius: 27px;
        background: #404831;
        color: white;
        box-shadow: 0 20px 55px #29302420;
    }

    .hi-hero::before {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        top: -210px;
        right: -140px;
        border-radius: 50%;
        background: #9A9A6F25;
        pointer-events: none;
    }

    .hi-hero-copy,
    .hi-hero-visual {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .hi-eyebrow {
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

    .hi-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #EBBCA1;
    }

    .hi-hero h1 {
        max-width: 760px;
        margin: 24px 0 16px;
        color: white;
        font-size: clamp(36px, 3.8vw, 58px);
        font-weight: 850;
        line-height: 1.1;
        letter-spacing: -1.8px;
        overflow-wrap: anywhere;
    }

    .hi-hero h1 span {
        color: #EBBCA1;
    }

    .hi-hero-description {
        max-width: 650px;
        margin: 0;
        color: #F5E5C6;
        font-size: 16px;
        line-height: 1.8;
    }

    /*
    |--------------------------------------------------------------------------
    | TARJETA ILUSTRATIVA
    |--------------------------------------------------------------------------
    */

    .hi-preview {
        width: 100%;
        max-width: 430px;
        margin-left: auto;
        padding: 25px 28px;
        border-radius: 21px;
        background: #FFFDF8;
        color: #404831;
        box-shadow: 0 20px 55px #1E241C35;
        transform: rotate(1.5deg);
    }

    .hi-preview-label {
        display: block;
        margin-bottom: 19px;
        color: #747661;
        font-size: 12px;
        font-weight: 850;
    }

    .hi-preview-visual {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 105px;
        border-radius: 14px;
        background: #EDF2E7;
        color: #404831;
    }

    .hi-preview-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 17px;
    }

    .hi-preview-bottom strong {
        font-size: 15px;
        font-weight: 850;
    }

    .hi-preview-bottom span {
        padding: 7px 11px;
        border-radius: 30px;
        background: #F0E8D5;
        color: #54573A;
        font-size: 11px;
        font-weight: 800;
    }

    /*
    |--------------------------------------------------------------------------
    | FILTROS
    |--------------------------------------------------------------------------
    */

    .hi-filter-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 24px;
        margin-top: 22px;
        margin-bottom: 22px;
        padding: 25px 31px;
        border: 1px solid #40483115;
        border-radius: 18px;
        background: #FFFDF8;
        box-shadow: 0 8px 22px #40483109;
    }

    .hi-filter-heading h2 {
        margin: 0 0 7px;
        color: #404831;
        font-size: 20px;
        font-weight: 850;
    }

    .hi-filter-heading p {
        margin: 0;
        color: #747661;
        font-size: 13px;
        line-height: 1.6;
    }

    .hi-filter-form {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hi-filter-label {
        color: #54573A;
        font-size: 13px;
        font-weight: 800;
    }

    .hi-filter-select {
        min-height: 47px;
        min-width: 170px;
        padding: 10px 15px;
        border: 1px solid #D7D8CC;
        border-radius: 11px;
        background: white;
        color: #404831;
        font: inherit;
        font-size: 14px;
        cursor: pointer;
    }

    .hi-filter-button {
        min-height: 47px;
        padding: 11px 23px;
        border: 0;
        border-radius: 11px;
        background: #9A4542;
        color: white;
        font: inherit;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: background .2s;
    }

    .hi-filter-button:hover {
        background: #B65D56;
    }

    .hi-filter-notice {
        margin-top: 14px;
        padding: 15px 20px;
        border: 1px solid #D9B9A3;
        border-radius: 12px;
        background: #FFF5EC;
        color: #80534D;
        font-size: 13px;
        line-height: 1.7;
    }

    /*
    |--------------------------------------------------------------------------
    | ESTADÍSTICAS
    |--------------------------------------------------------------------------
    */

    .hi-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-top: 22px;
    }

    .hi-stat-card {
        min-width: 0;
        padding: 26px 29px;
        border: 1px solid #40483115;
        border-radius: 19px;
        background: white;
        box-shadow: 0 7px 22px #40483109;
    }

    .hi-stat-card.minimum {
        border-color: #B2C6A6;
        background: #EDF3E8;
    }

    .hi-stat-card.maximum {
        border-color: #E7C9BC;
        background: #FBF0E9;
    }

    .hi-stat-label {
        display: block;
        margin-bottom: 12px;
        color: #747661;
        font-size: 13px;
        font-weight: 750;
    }

    .hi-stat-value {
        display: block;
        color: #404831;
        font-size: clamp(29px, 2.9vw, 41px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .hi-stat-card.maximum .hi-stat-value {
        color: #9A4542;
    }

    .hi-stat-description {
        margin: 10px 0 0;
        color: #747661;
        font-size: 12px;
        line-height: 1.7;
    }

    /*
    |--------------------------------------------------------------------------
    | SECCIONES
    |--------------------------------------------------------------------------
    */

    .hi-section {
        margin-top: 43px;
    }

    .hi-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 22px;
    }

    .hi-section-kicker {
        display: block;
        margin-bottom: 10px;
        color: #9A4542;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .hi-section-heading h2 {
        margin: 0;
        color: #404831;
        font-size: clamp(27px, 2.7vw, 36px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .hi-section-heading p {
        margin: 9px 0 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
    }

    .hi-count {
        padding: 10px 16px;
        border-radius: 35px;
        background: #EDEEDC;
        color: #404831;
        font-size: 13px;
        font-weight: 850;
    }

    /*
    |--------------------------------------------------------------------------
    | GRÁFICO
    |--------------------------------------------------------------------------
    */

    .hi-chart-card {
        padding: 29px;
        border: 1px solid #40483115;
        border-radius: 21px;
        background: white;
        box-shadow: 0 8px 25px #40483109;
    }

    .hi-chart-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .hi-chart-top h3 {
        margin: 0;
        color: #404831;
        font-size: 19px;
        font-weight: 850;
    }

    .hi-chart-legend {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #747661;
        font-size: 12px;
        font-weight: 750;
    }

    .hi-chart-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #54573A;
    }

    .hi-chart-area {
        position: relative;
        width: 100%;
        height: 360px;
        padding: 17px;
        border: 1px solid #40483110;
        border-radius: 15px;
        background: #FBFAF6;
    }

    .hi-chart-area canvas {
        width: 100% !important;
        height: 100% !important;
    }

    .hi-chart-caption {
        margin: 17px 0 0;
        color: #898A77;
        font-size: 12px;
        line-height: 1.7;
    }

    /*
    |--------------------------------------------------------------------------
    | TABLA DE HISTORIAL
    |--------------------------------------------------------------------------
    */

    .hi-table-card {
        overflow: hidden;
        border: 1px solid #40483115;
        border-radius: 20px;
        background: white;
        box-shadow: 0 8px 25px #40483109;
    }

    .hi-table-scroll {
        overflow-x: auto;
    }

    .hi-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        text-align: left;
    }

    .hi-table thead {
        background: #404831;
        color: white;
    }

    .hi-table th {
        padding: 19px 21px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .hi-table td {
        padding: 19px 21px;
        border-bottom: 1px solid #40483112;
        color: #54573A;
        font-size: 14px;
        vertical-align: middle;
    }

    .hi-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .hi-table tbody tr:hover {
        background: #F9F7F0;
    }

    .hi-table .hi-minimum-row {
        background: #EDF3E8;
    }

    .hi-table .hi-minimum-row:hover {
        background: #E6EFDE;
    }

    .hi-branch-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hi-branch-icon {
        display: grid;
        place-items: center;
        width: 41px;
        height: 41px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #F0E8D5;
        color: #404831;
    }

    .hi-branch-name {
        color: #404831;
        font-weight: 850;
    }

    .hi-price {
        display: block;
        color: #404831;
        font-size: 19px;
        font-weight: 850;
        white-space: nowrap;
    }

    .hi-price.minimum {
        color: #3F7141;
    }

    .hi-price.maximum {
        color: #9A4542;
    }

    .hi-badge {
        display: inline-flex;
        align-items: center;
        margin-top: 6px;
        padding: 5px 9px;
        border-radius: 25px;
        background: #DCEBD5;
        color: #355B35;
        font-size: 10px;
        font-weight: 850;
        white-space: nowrap;
    }

    .hi-table-footer {
        padding: 18px 22px;
        border-top: 1px solid #40483112;
        background: #FFFDF8;
        color: #747661;
        font-size: 12px;
        line-height: 1.7;
    }

    /*
    |--------------------------------------------------------------------------
    | ESTADOS SIN REGISTROS
    |--------------------------------------------------------------------------
    */

    .hi-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 230px;
        padding: 35px 22px;
        border: 1px solid #40483115;
        border-radius: 18px;
        background: white;
        text-align: center;
    }

    .hi-empty-icon {
        display: grid;
        place-items: center;
        width: 65px;
        height: 65px;
        margin-bottom: 18px;
        border-radius: 17px;
        background: #F0E8D5;
        color: #404831;
    }

    .hi-empty h3 {
        margin: 0 0 9px;
        font-size: 20px;
        font-weight: 850;
    }

    .hi-empty p {
        max-width: 480px;
        margin: 0;
        color: #747661;
        font-size: 14px;
        line-height: 1.7;
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMACIÓN FINAL
    |--------------------------------------------------------------------------
    */

    .hi-info {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-top: 34px;
        padding: 24px 27px;
        border: 1px solid #D9B9A3;
        border-radius: 17px;
        background: #F0DDD0;
    }

    .hi-info-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #FFFDF8;
        color: #404831;
    }

    .hi-info p {
        margin: 0;
        color: #54573A;
        font-size: 14px;
        line-height: 1.8;
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESIBILIDAD
    |--------------------------------------------------------------------------
    */

    .hi-page a:focus-visible,
    .hi-page button:focus-visible,
    .hi-page select:focus-visible {
        outline: 3px solid #CA7771;
        outline-offset: 3px;
    }

    /*
    |--------------------------------------------------------------------------
    | TABLETS
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1050px) {
        .hi-hero {
            grid-template-columns: 1fr;
            gap: 33px;
            padding: 48px;
        }

        .hi-preview {
            max-width: 520px;
            margin-left: 0;
            transform: none;
        }

        .hi-stats {
            gap: 14px;
        }

        .hi-stat-card {
            padding: 22px;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CELULARES
    |--------------------------------------------------------------------------
    */

    @media (max-width: 700px) {
        .hi-page {
            padding: 16px 14px 50px;
        }

        .hi-navigation-label {
            display: none;
        }

        .hi-hero {
            gap: 29px;
            padding: 39px 24px;
            border-radius: 20px;
        }

        .hi-hero h1 {
            font-size: clamp(33px, 8vw, 44px);
        }

        .hi-hero-description {
            font-size: 14px;
        }

        .hi-preview {
            padding: 19px;
        }

        .hi-filter-panel {
            align-items: stretch;
            flex-direction: column;
            padding: 23px;
        }

        .hi-filter-form {
            align-items: stretch;
            flex-direction: column;
        }

        .hi-filter-select,
        .hi-filter-button {
            width: 100%;
        }

        .hi-stats {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .hi-stat-card {
            padding: 24px;
        }

        .hi-section {
            margin-top: 35px;
        }

        .hi-section-heading h2 {
            font-size: 28px;
        }

        .hi-chart-card {
            padding: 18px;
        }

        .hi-chart-area {
            height: 290px;
            padding: 10px;
        }

        .hi-chart-top h3 {
            font-size: 17px;
        }

        .hi-table th,
        .hi-table td {
            padding: 15px;
        }

        .hi-info {
            padding: 20px;
        }

        .hi-info p {
            font-size: 13px;
        }
    }
</style>
@endpush

@section('content')

<div class="hi-page">

    {{-- NAVEGACIÓN --}}

    <nav class="hi-navigation" aria-label="Navegación del historial">

        <a
            href="{{ route('productos.show', $producto->id) }}"
            class="hi-back"
        >
            <span aria-hidden="true">←</span>
            Volver al producto
        </a>

        <span class="hi-navigation-label">
            ComparaMarket / Historial de precios
        </span>

    </nav>

    {{-- PORTADA --}}

    <section class="hi-hero">

        <div class="hi-hero-copy">

            <div class="hi-eyebrow">
                <span class="hi-eyebrow-dot"></span>
                Evolución de precios
            </div>

            <h1>
                Historial de
                <span>{{ $producto->nombre }}</span>
            </h1>

            <p class="hi-hero-description">
                Descubre cómo han cambiado los precios de este
                producto a lo largo del tiempo. Consulta sus
                registros anteriores y compara las diferentes
                sucursales disponibles.
            </p>

        </div>

        <div class="hi-hero-visual">

            <div class="hi-preview">

                <span class="hi-preview-label">
                    Evolución histórica
                </span>

                <div class="hi-preview-visual">

                    <svg
                        width="240"
                        height="90"
                        viewBox="0 0 240 90"
                        fill="none"
                        aria-hidden="true"
                    >
                        <path
                            d="M8 73 L50 57 L90 65 L130 28 L171 42 L229 11"
                            stroke="#54573A"
                            stroke-width="4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M8 73 L50 57 L90 65 L130 28 L171 42 L229 11 L229 85 L8 85 Z"
                            fill="#9A9A6F"
                            fill-opacity=".13"
                        />

                        <circle cx="8" cy="73" r="5" fill="#54573A"/>
                        <circle cx="50" cy="57" r="5" fill="#54573A"/>
                        <circle cx="90" cy="65" r="5" fill="#54573A"/>
                        <circle cx="130" cy="28" r="5" fill="#54573A"/>
                        <circle cx="171" cy="42" r="5" fill="#54573A"/>
                        <circle cx="229" cy="11" r="6" fill="#9A4542"/>
                    </svg>

                </div>

                <div class="hi-preview-bottom">
                    <strong>Consulta los cambios</strong>
                    <span>Por período y sucursal</span>
                </div>

            </div>

        </div>

    </section>

    {{-- FILTROS POR SUCURSAL Y PERÍODO --}}

    <section
        class="hi-filter-panel"
        aria-labelledby="hi-filter-title"
    >

        <div class="hi-filter-heading">

            <h2 id="hi-filter-title">
                Filtrar historial
            </h2>

            <p>
                Selecciona la sucursal y el período que deseas consultar.
            </p>

        </div>

        <form
            method="GET"
            action="{{ route('productos.historial', $producto->id) }}"
            class="hi-filter-form"
        >

            {{-- FILTRO POR SUCURSAL --}}

            <label
                for="sucursal"
                class="hi-filter-label"
            >
                Sucursal
            </label>

            <select
                id="sucursal"
                name="sucursal"
                class="hi-filter-select"
            >

                <option
                    value=""
                    @selected($sucursalSeleccionada === '')
                >
                    Todas las sucursales
                </option>

                @foreach ($sucursalesHistorial as $sucursal)

                    <option
                        value="{{ $sucursal['id'] }}"
                        @selected(
                            $sucursalSeleccionada === (string) $sucursal['id']
                        )
                    >
                        {{ $sucursal['nombre'] }}
                    </option>

                @endforeach

            </select>

            {{-- FILTRO POR PERÍODO --}}

            <label
                for="periodo"
                class="hi-filter-label"
            >
                Período
            </label>

            <select
                id="periodo"
                name="periodo"
                class="hi-filter-select"
            >

                <option
                    value="1"
                    @selected($periodo === '1')
                >
                    Último mes
                </option>

                <option
                    value="3"
                    @selected($periodo === '3')
                >
                    Últimos 3 meses
                </option>

                <option
                    value="6"
                    @selected($periodo === '6')
                >
                    Últimos 6 meses
                </option>

                <option
                    value="12"
                    @selected($periodo === '12')
                >
                    Últimos 12 meses
                </option>

            </select>

            <button
                type="submit"
                class="hi-filter-button"
            >
                Aplicar filtro
            </button>

        </form>

    </section>

    {{-- AVISO CUANDO NO HAY REGISTROS EN EL PERÍODO --}}

    @if ($sinRegistrosPeriodo)

        <div class="hi-filter-notice" role="status">
            No encontramos registros en el período seleccionado
            para la sucursal consultada. Prueba con otro período
            o selecciona otra sucursal.
        </div>

    @endif

    {{-- ESTADÍSTICAS --}}

    <section
        class="hi-stats"
        aria-label="Resumen de precios históricos"
    >

        {{-- PRECIO RECIENTE --}}

        <article class="hi-stat-card">

            <span class="hi-stat-label">
                Precio más reciente
            </span>

            <strong class="hi-stat-value">

                @if ($precioReciente !== null)

                    ${{ number_format($precioReciente, 0, ',', '.') }}

                @else

                    —

                @endif

            </strong>

            <p class="hi-stat-description">
                Último precio registrado en los datos mostrados.
            </p>

        </article>

        {{-- PRECIO MÍNIMO --}}

        <article class="hi-stat-card minimum">

            <span class="hi-stat-label">
                Precio más bajo
            </span>

            <strong class="hi-stat-value">

                @if ($precioMinimo !== null)

                    ${{ number_format($precioMinimo, 0, ',', '.') }}

                @else

                    —

                @endif

            </strong>

            <p class="hi-stat-description">
                Menor precio encontrado entre los registros mostrados.
            </p>

        </article>

        {{-- PRECIO MÁXIMO --}}

        <article class="hi-stat-card maximum">

            <span class="hi-stat-label">
                Precio más alto
            </span>

            <strong class="hi-stat-value">

                @if ($precioMaximo !== null)

                    ${{ number_format($precioMaximo, 0, ',', '.') }}

                @else

                    —

                @endif

            </strong>

            <p class="hi-stat-description">
                Mayor precio encontrado entre los registros mostrados.
            </p>

        </article>

    </section>

    {{-- GRÁFICO DE EVOLUCIÓN --}}

    <section class="hi-section">

        <div class="hi-section-heading">

            <div>

                <span class="hi-section-kicker">
                    Análisis histórico
                </span>

                <h2>
                    Evolución de precios
                </h2>

                <p>
                    Visualiza los precios registrados a lo largo
                    del período consultado.
                </p>

            </div>

            <span class="hi-count">
                {{ $cantidadRegistros }}
                {{ $cantidadRegistros === 1 ? 'registro' : 'registros' }}
            </span>

        </div>

        @if ($historialGrafico->isEmpty())

            <div class="hi-empty">

                <div class="hi-empty-icon">

                    <svg
                        width="34"
                        height="34"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        aria-hidden="true"
                    >
                        <path d="M4 20V11h4v9"/>
                        <path d="M10 20V5h4v15"/>
                        <path d="M16 20v-7h4v7"/>
                        <path d="M2 20h20"/>
                    </svg>

                </div>

                <h3>
                    Sin datos para el gráfico
                </h3>

                <p>
                    No existen registros con fecha que coincidan
                    con la sucursal y el período seleccionados.
                </p>

            </div>

        @else

            <div class="hi-chart-card">

                <div class="hi-chart-top">

                    <h3>
                        Variación de precios
                    </h3>

                    <span class="hi-chart-legend">
                        <span class="hi-chart-dot"></span>
                        Precio registrado (CLP)
                    </span>

                </div>

                <div class="hi-chart-area">

                    <canvas
                        id="graficoPrecios"
                        role="img"
                        aria-label="Gráfico de precios históricos del producto"
                    ></canvas>

                </div>

                <p class="hi-chart-caption">

                    @if ($sucursalSeleccionada === '')

                        El gráfico incluye los registros históricos
                        disponibles de las distintas sucursales.
                        Cada punto representa un precio registrado
                        en una fecha determinada.

                    @else

                        El gráfico muestra únicamente los precios
                        registrados en {{ $nombreSucursalSeleccionada }}
                        durante el período seleccionado.

                    @endif

                </p>

            </div>

        @endif

    </section>

    {{-- REGISTROS HISTÓRICOS --}}

    <section class="hi-section">

        <div class="hi-section-heading">

            <div>

                <span class="hi-section-kicker">
                    Detalle de registros
                </span>

                <h2>
                    Registros históricos
                </h2>

                <p>
                    Consulta los precios desde el más reciente
                    al más antiguo, junto con su sucursal y fecha.
                </p>

            </div>

            <span class="hi-count">
                {{ $cantidadRegistros }}
                {{ $cantidadRegistros === 1 ? 'registro' : 'registros' }}
            </span>

        </div>

        @if ($historialOrdenado->isEmpty())

            <div class="hi-empty">

                <div class="hi-empty-icon">

                    <svg
                        width="34"
                        height="34"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        aria-hidden="true"
                    >
                        <path d="M3 21h18"/>
                        <path d="M5 21V9l7-5 7 5v12"/>
                        <path d="M9 21v-5h6v5"/>
                    </svg>

                </div>

                <h3>
                    No hay registros históricos
                </h3>

                <p>
                    No existen precios registrados que coincidan
                    con los filtros seleccionados.
                </p>

            </div>

        @else

            <div class="hi-table-card">

                <div class="hi-table-scroll">

                    <table class="hi-table">

                        <thead>

                            <tr>
                                <th scope="col">Sucursal</th>
                                <th scope="col">Comuna</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Fecha y hora</th>
                                <th scope="col">Registrado por</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($historialOrdenado as $precio)

                                @php
                                    $esMinimo = $precioMinimo !== null
                                        && (float) $precio->valor === $precioMinimo;

                                    $esMaximo = $precioMaximo !== null
                                        && (float) $precio->valor === $precioMaximo;
                                @endphp

                                <tr class="{{ $esMinimo ? 'hi-minimum-row' : '' }}">

                                    {{-- SUCURSAL --}}

                                    <td>

                                        <div class="hi-branch-cell">

                                            <span class="hi-branch-icon">

                                                <svg
                                                    width="23"
                                                    height="23"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.7"
                                                    aria-hidden="true"
                                                >
                                                    <path d="M3 21h18"/>
                                                    <path d="M5 21V9l7-5 7 5v12"/>
                                                    <path d="M9 21v-5h6v5"/>
                                                </svg>

                                            </span>

                                            <strong class="hi-branch-name">
                                                {{ data_get($precio->sucursal, 'nombre', 'Sin sucursal') }}
                                            </strong>

                                        </div>

                                    </td>

                                    {{-- COMUNA --}}

                                    <td>
                                        {{ data_get($precio->sucursal, 'comuna', 'Sin comuna') }}
                                    </td>

                                    {{-- PRECIO --}}

                                    <td>

                                        <strong class="hi-price {{ $esMinimo ? 'minimum' : ($esMaximo ? 'maximum' : '') }}">

                                            ${{ number_format((float) $precio->valor, 0, ',', '.') }}

                                        </strong>

                                        @if ($esMinimo)

                                            <span class="hi-badge">
                                                ✓ Más barato
                                            </span>

                                        @endif

                                    </td>

                                    {{-- FECHA Y HORA --}}

                                    <td>

                                        @if (!empty($precio->fecha_hora))

                                            {{ \Carbon\Carbon::parse($precio->fecha_hora)->format('d/m/Y H:i') }}

                                        @else

                                            Sin fecha

                                        @endif

                                    </td>

                                    {{-- USUARIO --}}

                                    <td>
                                        {{ $precio->usuario->correo ?? 'Sin usuario' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="hi-table-footer">

                    Los registros están ordenados desde el más
                    reciente al más antiguo. Los precios destacados
                    corresponden al menor valor encontrado
                    entre los datos mostrados.

                </div>

            </div>

        @endif

    </section>

    {{-- INFORMACIÓN FINAL --}}

    <aside class="hi-info">

        <div class="hi-info-icon">

            <svg
                width="23"
                height="23"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 10v6"/>
                <path d="M12 7h.01"/>
            </svg>

        </div>

        <p>
            Los precios corresponden a los registros almacenados
            en ComparaMarket y pueden variar según la fecha y la
            sucursal. La información histórica permite consultar
            los cambios registrados, pero no garantiza que
            los precios sigan vigentes actualmente.
        </p>

    </aside>

</div>

@endsection

{{-- CHART.JS --}}

@if ($historialGrafico->isNotEmpty())

    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const canvas = document.getElementById('graficoPrecios');

                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                const fechas = @json($fechasGrafico);
                const valores = @json($valoresGrafico);

                const formatoPrecio = function (valor) {
                    return '$' + new Intl.NumberFormat('es-CL').format(valor);
                };

                new Chart(canvas, {

                    type: 'line',

                    data: {

                        labels: fechas,

                        datasets: [
                            {
                                label: 'Precio registrado',
                                data: valores,

                                borderColor: '#54573A',
                                backgroundColor: 'rgba(154, 154, 111, 0.15)',

                                borderWidth: 3,

                                pointBackgroundColor: '#FFFDF8',
                                pointBorderColor: '#54573A',
                                pointBorderWidth: 2,

                                pointRadius: 5,
                                pointHoverRadius: 7,

                                fill: true,
                                tension: 0.3
                            }
                        ]
                    },

                    options: {

                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },

                        plugins: {

                            legend: {
                                display: false
                            },

                            tooltip: {

                                backgroundColor: '#404831',
                                titleColor: '#FFFFFF',
                                bodyColor: '#F5E5C6',

                                padding: 13,
                                displayColors: false,

                                callbacks: {

                                    label: function (context) {

                                        return 'Precio: ' + formatoPrecio(
                                            context.parsed.y
                                        );

                                    }
                                }
                            }
                        },

                        scales: {

                            x: {

                                grid: {
                                    display: false
                                },

                                ticks: {

                                    color: '#747661',

                                    font: {
                                        size: 11
                                    },

                                    maxRotation: 45,
                                    autoSkip: true
                                }
                            },

                            y: {

                                beginAtZero: false,

                                grid: {
                                    color: '#E9E7DD'
                                },

                                ticks: {

                                    color: '#747661',

                                    font: {
                                        size: 11
                                    },

                                    callback: function (value) {
                                        return formatoPrecio(value);
                                    }
                                }
                            }
                        }
                    }
                });

            });
        </script>

    @endpush

@endif
