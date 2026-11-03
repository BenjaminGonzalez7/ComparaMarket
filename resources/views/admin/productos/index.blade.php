
@extends('layouts.public')

@section('title', 'Administrar productos | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')
@php
    $total = $productos->count();
    $activos = $productos->filter(
        fn ($producto) => (bool) ($producto->activo ?? false)
    )->count();
@endphp

<div class="cm-admin-page">

    <header class="cm-admin-top">
        <div>
            <span class="cm-admin-eyebrow">
                Administración / Catálogo
            </span>

            <h1 class="cm-admin-title">
                Gestionar productos
            </h1>

            <p class="cm-admin-description">
                Crea, edita y administra los productos disponibles
                para comparar en ComparaMarket.
            </p>
        </div>

        <div class="cm-admin-top-actions">
            <a
                href="{{ route('admin.sucursales.index') }}"
                class="cm-admin-btn cm-admin-btn--light"
            >
                Gestionar sucursales
            </a>

            <a
                href="{{ route('admin.productos.create') }}"
                class="cm-admin-btn cm-admin-btn--primary"
            >
                + Nuevo producto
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
            <strong>{{ $total }}</strong> productos
        </span>

        <span class="cm-admin-stat">
            <strong>{{ $activos }}</strong> activos
        </span>

        <span class="cm-admin-stat">
            <strong>{{ $total - $activos }}</strong> inactivos
        </span>
    </div>

    <section class="cm-admin-panel" data-cm-admin-panel>

        <div class="cm-admin-toolbar">
            <div>
                <h2 class="cm-admin-toolbar-title">
                    Catálogo de productos
                </h2>

                <p class="cm-admin-toolbar-note">
                    Busca productos y administra su disponibilidad.
                </p>
            </div>

            <div class="cm-admin-filters">
                <input
                    type="search"
                    class="cm-admin-input"
                    placeholder="Buscar producto, marca o código..."
                    aria-label="Buscar productos"
                    data-cm-admin-search
                >

                <select
                    class="cm-admin-select"
                    aria-label="Filtrar productos por estado"
                    data-cm-admin-status
                >
                    <option value="todos">Todos los estados</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>
        </div>

        <div class="cm-admin-table-scroll">
            <table class="cm-admin-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Marca</th>
                        <th>Categoría</th>
                        <th>Código de barra</th>
                        <th>Estado</th>
                        <th class="cm-admin-action-col">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($productos as $producto)
                        @php
                            $activo = (bool) ($producto->activo ?? false);
                            $categoria = data_get(
                                $producto,
                                'categoria.nombre',
                                'Sin categoría'
                            );
                        @endphp

                        <tr
                            data-cm-admin-row
                            data-status="{{ $activo ? 'activo' : 'inactivo' }}"
                            data-admin-search="{{ ($producto->nombre ?? '') . ' ' . ($producto->marca ?? '') . ' ' . ($producto->codigo_barra ?? '') . ' ' . $categoria }}"
                        >
                            <td>
                                <div class="cm-admin-entity">
                                    <span class="cm-admin-entity-icon">
                                        ▣
                                    </span>

                                    <span>
                                        <span class="cm-admin-entity-name">
                                            {{ $producto->nombre ?? 'Sin nombre' }}
                                        </span>

                                        @if (!empty($producto->descripcion))
                                            <span class="cm-admin-entity-detail">
                                                {{ \Illuminate\Support\Str::limit($producto->descripcion, 55) }}
                                            </span>
                                        @endif
                                    </span>
                                </div>
                            </td>

                            <td>
                                {{ $producto->marca ?: 'Sin marca' }}
                            </td>

                            <td>
                                {{ $categoria }}
                            </td>

                            <td>
                                <span class="cm-admin-code">
                                    {{ $producto->codigo_barra ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="cm-admin-status {{ $activo ? 'cm-admin-status--on' : 'cm-admin-status--off' }}">
                                    {{ $activo ? '● Activo' : '● Inactivo' }}
                                </span>
                            </td>

                            <td class="cm-admin-action-col">
                                <div class="cm-admin-actions">

                                    <a
                                        href="{{ route('admin.productos.edit', (string) $producto->getKey()) }}"
                                        class="cm-admin-btn cm-admin-btn--light cm-admin-btn--small"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.productos.estado', (string) $producto->getKey()) }}"

                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="cm-admin-btn cm-admin-btn--small {{ $activo ? 'cm-admin-btn--danger' : 'cm-admin-btn--success' }}"
                                        >
                                            {{ $activo ? 'Desactivar' : 'Activar' }}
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
            No se encontraron productos.
        </div>

        <div class="cm-admin-foot">
            <span>
                Mostrando
                <strong data-cm-admin-visible>{{ $total }}</strong>
                de {{ $total }} productos
            </span>

            <a href="{{ route('productos.index') }}">
                Ver catálogo público
            </a>
        </div>

    </section>
</div>
@endsection
