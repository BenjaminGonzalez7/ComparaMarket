
@extends('layouts.public')

@section('title', 'Administrar productos | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')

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
            <strong>{{ $total }}</strong> productos
        </span>

        <span class="cm-admin-stat">
            <strong>{{ $activos }}</strong> activos
        </span>

        <span class="cm-admin-stat">
            <strong>{{ $total - $activos }}</strong> inactivos
        </span>
    </div>

    <section class="cm-admin-panel">

        <div class="cm-admin-toolbar">
            <div>
                <h2 class="cm-admin-toolbar-title">
                    Catálogo de productos
                </h2>

                <p class="cm-admin-toolbar-note">
                    Busca productos y administra su disponibilidad.
                </p>
            </div>

            <form class="cm-admin-filters" method="GET">
                <input
                    type="search"
                    class="cm-admin-input"
                    placeholder="Buscar producto, marca o código..."
                    aria-label="Buscar productos"
                    name="buscar"
                    maxlength="100"
                    value="{{ $filtros['buscar'] ?? '' }}"
                >

                <select
                    class="cm-admin-select"
                    aria-label="Filtrar productos por estado"
                    name="estado"
                >
                    <option value="todos" @selected(($filtros['estado'] ?? 'todos') === 'todos')>Todos los estados</option>
                    <option value="activo" @selected(($filtros['estado'] ?? 'todos') === 'activo')>Activos</option>
                    <option value="inactivo" @selected(($filtros['estado'] ?? 'todos') === 'inactivo')>Inactivos</option>
                </select>
                <button type="submit" class="cm-admin-btn cm-admin-btn--light">Filtrar</button>
            </form>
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
                                        href="{{ route('admin.productos.edit', \App\Services\IdentificadoresCatalogo::parametrosRuta($producto)) }}"
                                        class="cm-admin-btn cm-admin-btn--light cm-admin-btn--small"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.productos.estado', \App\Services\IdentificadoresCatalogo::parametrosRuta($producto) + $filtros + ['page' => $productos->currentPage()]) }}"

                                    >
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="activo" value="{{ $activo ? '0' : '1' }}">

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

        @if ($productos->isEmpty())
        <div
            class="cm-admin-empty"
        >
            No se encontraron productos.
        </div>

        @endif

        <x-paginacion :paginador="$productos" />

        <div class="cm-admin-foot">
            <span>
                Mostrando
                <strong>{{ $productos->count() }}</strong>
                de {{ $productos->total() }} productos
            </span>

            <a href="{{ route('productos.index') }}">
                Ver catálogo público
            </a>
        </div>

    </section>
</div>
@endsection
