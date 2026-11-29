
@extends('layouts.public')

@section('title', 'Administrar sucursales | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')

<div class="cm-admin-page">

    <header class="cm-admin-top">
        <div>
            <span class="cm-admin-eyebrow">
                Administración / Sucursales
            </span>

            <h1 class="cm-admin-title">
                Gestionar sucursales
            </h1>

            <p class="cm-admin-description">
                Administra las sucursales y mantén actualizada
                su información en ComparaMarket.
            </p>
        </div>

        <div class="cm-admin-top-actions">
            <a
                href="{{ route('admin.productos.index') }}"
                class="cm-admin-btn cm-admin-btn--light"
            >
                Gestionar productos
            </a>

            <a
                href="{{ route('admin.sucursales.create') }}"
                class="cm-admin-btn cm-admin-btn--primary"
            >
                + Nueva sucursal
            </a>
        </div>
    </header>

    @if (session('success'))
        <div class="cm-admin-alert cm-admin-alert--success">
            {{ session('success') }}
        </div>
    @endif

    @error('activo')
        <div class="cm-admin-alert cm-admin-alert--error">{{ $message }}</div>
    @enderror

    @if (session('error'))
        <div class="cm-admin-alert cm-admin-alert--error">
            {{ session('error') }}
        </div>
    @endif

    <div class="cm-admin-statline">
        <span class="cm-admin-stat">
            <strong>{{ $total }}</strong> sucursales
        </span>

        <span class="cm-admin-stat">
            <strong>{{ $activas }}</strong> activas
        </span>

        <span class="cm-admin-stat">
            <strong>{{ $total - $activas }}</strong> inactivas
        </span>
    </div>

    <section class="cm-admin-panel">

        <div class="cm-admin-toolbar">
            <div>
                <h2 class="cm-admin-toolbar-title">
                    Sucursales registradas
                </h2>

                <p class="cm-admin-toolbar-note">
                    Consulta direcciones, comunas y estados.
                </p>
            </div>

            <form class="cm-admin-filters" method="GET">
                <input
                    type="search"
                    class="cm-admin-input"
                    placeholder="Buscar sucursal, comuna o dirección..."
                    aria-label="Buscar sucursales"
                    name="buscar"
                    maxlength="100"
                    value="{{ $filtros['buscar'] ?? '' }}"
                >

                <select
                    class="cm-admin-select"
                    aria-label="Filtrar sucursales por estado"
                    name="estado"
                >
                    <option value="todos" @selected(($filtros['estado'] ?? 'todos') === 'todos')>Todos los estados</option>
                    <option value="activo" @selected(($filtros['estado'] ?? 'todos') === 'activo')>Activas</option>
                    <option value="inactivo" @selected(($filtros['estado'] ?? 'todos') === 'inactivo')>Inactivas</option>
                </select>
                <button type="submit" class="cm-admin-btn cm-admin-btn--light">Filtrar</button>
            </form>
        </div>

        <div class="cm-admin-table-scroll">
            <table class="cm-admin-table">
                <thead>
                    <tr>
                        <th>Sucursal</th>
                        <th>Cadena</th>
                        <th>Dirección</th>
                        <th>Comuna</th>
                        <th>Estado</th>
                        <th class="cm-admin-action-col">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($sucursales as $sucursal)
                        @php
                            $activa = (bool) ($sucursal->activo ?? false);

                            $cadena = data_get(
                                $sucursal,
                                'cadena.nombre'
                            );

                            if (!$cadena && is_string($sucursal->cadena ?? null)) {
                                $cadena = $sucursal->cadena;
                            }

                            $cadena = $cadena ?: 'Sin asignar';
                        @endphp

                        <tr
                        >
                            <td>
                                <div class="cm-admin-entity">
                                    <span class="cm-admin-entity-icon">
                                        ⌂
                                    </span>

                                    <span class="cm-admin-entity-name">
                                        {{ $sucursal->nombre ?? 'Sin nombre' }}
                                    </span>
                                </div>
                            </td>

                            <td class="cm-admin-muted">
                                {{ $cadena }}
                            </td>

                            <td>
                                {{ $sucursal->direccion ?: '—' }}
                            </td>

                            <td>
                                {{ $sucursal->comuna ?: '—' }}
                            </td>

                            <td>
                                <span class="cm-admin-status {{ $activa ? 'cm-admin-status--on' : 'cm-admin-status--off' }}">
                                    {{ $activa ? '● Activa' : '● Inactiva' }}
                                </span>
                            </td>

                            <td class="cm-admin-action-col">
                                <div class="cm-admin-actions">

                                    <a
                                        href="{{ route('admin.sucursales.edit', \App\Services\IdentificadoresCatalogo::parametrosRuta($sucursal)) }}"
                                        class="cm-admin-btn cm-admin-btn--light cm-admin-btn--small"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.sucursales.estado', \App\Services\IdentificadoresCatalogo::parametrosRuta($sucursal) + $filtros + ['page' => $sucursales->currentPage()]) }}"

                                    >
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="activo" value="{{ $activa ? '0' : '1' }}">

                                        <button
                                            type="submit"
                                            class="cm-admin-btn cm-admin-btn--small {{ $activa ? 'cm-admin-btn--danger' : 'cm-admin-btn--success' }}"
                                        >
                                            {{ $activa ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($sucursales->isEmpty())
        <div
            class="cm-admin-empty"
        >
            No se encontraron sucursales.
        </div>

        @endif

        <x-paginacion :paginador="$sucursales" />

        <div class="cm-admin-foot">
            <span>
                Mostrando
                <strong>{{ $sucursales->count() }}</strong>
                de {{ $sucursales->total() }} sucursales
            </span>

            <a href="{{ route('sucursales.index') }}">
                Ver sucursales públicas
            </a>
        </div>

    </section>
</div>
@endsection
