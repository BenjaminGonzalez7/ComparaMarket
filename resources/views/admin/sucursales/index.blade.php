
@extends('layouts.public')

@section('title', 'Administrar sucursales | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')
@php
    $total = $sucursales->count();
    $activas = $sucursales->filter(
        fn ($sucursal) => (bool) ($sucursal->activo ?? false)
    )->count();
@endphp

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

    <section class="cm-admin-panel" data-cm-admin-panel>

        <div class="cm-admin-toolbar">
            <div>
                <h2 class="cm-admin-toolbar-title">
                    Sucursales registradas
                </h2>

                <p class="cm-admin-toolbar-note">
                    Consulta direcciones, comunas y estados.
                </p>
            </div>

            <div class="cm-admin-filters">
                <input
                    type="search"
                    class="cm-admin-input"
                    placeholder="Buscar sucursal, comuna o dirección..."
                    aria-label="Buscar sucursales"
                    data-cm-admin-search
                >

                <select
                    class="cm-admin-select"
                    aria-label="Filtrar sucursales por estado"
                    data-cm-admin-status
                >
                    <option value="todos">Todos los estados</option>
                    <option value="activo">Activas</option>
                    <option value="inactivo">Inactivas</option>
                </select>
            </div>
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
                            data-cm-admin-row
                            data-status="{{ $activa ? 'activo' : 'inactivo' }}"
                            data-admin-search="{{ ($sucursal->nombre ?? '') . ' ' . $cadena . ' ' . ($sucursal->direccion ?? '') . ' ' . ($sucursal->comuna ?? '') }}"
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
                                        href="{{ route('admin.sucursales.edit', (string) $sucursal->getKey()) }}"
                                        class="cm-admin-btn cm-admin-btn--light cm-admin-btn--small"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.sucursales.estado', (string) $sucursal->getKey()) }}"

                                    >
                                        @csrf
                                        @method('PATCH')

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

        <div
            class="cm-admin-empty"
            data-cm-admin-empty
            hidden
        >
            No se encontraron sucursales.
        </div>

        <div class="cm-admin-foot">
            <span>
                Mostrando
                <strong data-cm-admin-visible>{{ $total }}</strong>
                de {{ $total }} sucursales
            </span>

            <a href="{{ route('sucursales.index') }}">
                Ver sucursales públicas
            </a>
        </div>

    </section>
</div>
@endsection
