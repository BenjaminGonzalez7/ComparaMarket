@extends('layouts.public')

@section('title', 'Editar producto | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | Formulario administrativo de productos
    |--------------------------------------------------------------------------
    | Conserva la estética actual de ComparaMarket.
    */

    .cm-admin-form-body {
        padding: 30px;
    }

    .cm-admin-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    .cm-admin-form-field {
        min-width: 0;
    }

    .cm-admin-form-field--full {
        grid-column: 1 / -1;
    }

    .cm-admin-form-label {
        display: block;
        margin-bottom: 9px;
        color: #3d4530;
        font-size: 13px;
        font-weight: 700;
    }

    .cm-admin-form-required {
        color: #a0443e;
    }

    .cm-admin-form-control {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dfdbd1;
        border-radius: 9px;
        background: #fff;
        color: #3d4530;
        font: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .cm-admin-form-control:focus {
        border-color: #3d4530;
        box-shadow: 0 0 0 3px rgba(61, 69, 48, .10);
    }

    .cm-admin-form-control::placeholder {
        color: #a3a095;
    }

    .cm-admin-form-textarea {
        min-height: 115px;
        resize: vertical;
    }

    .cm-admin-form-help {
        margin-top: 8px;
        color: #797969;
        font-size: 12px;
    }

    .cm-admin-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #e7e2d8;
    }

    .cm-admin-form-errors {
        margin-bottom: 24px;
        padding: 16px 20px;
        border: 1px solid #e7beb8;
        border-radius: 10px;
        background: #fff2ef;
        color: #923e37;
        font-size: 13px;
    }

    .cm-admin-form-errors ul {
        margin: 8px 0 0;
        padding-left: 20px;
        list-style: disc;
    }

    @media (max-width: 700px) {
        .cm-admin-form-body {
            padding: 20px;
        }

        .cm-admin-form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .cm-admin-form-field--full {
            grid-column: auto;
        }

        .cm-admin-form-actions {
            flex-direction: column-reverse;
        }

        .cm-admin-form-actions .cm-admin-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="cm-admin-page">

    {{-- Encabezado --}}
    <header class="cm-admin-top">

        <div>
            <span class="cm-admin-eyebrow">
                Administración / Catálogo
            </span>

            <h1 class="cm-admin-title">
                Editar producto
            </h1>

            <p class="cm-admin-description">
                Modifica la información del producto seleccionado
                en ComparaMarket.
            </p>
        </div>

        <div class="cm-admin-top-actions">
            <a
                href="{{ route('admin.productos.index') }}"
                class="cm-admin-btn cm-admin-btn--light"
            >
                ← Volver a productos
            </a>
        </div>

    </header>

    {{-- Panel principal --}}
    <section class="cm-admin-panel">

        <div class="cm-admin-toolbar">
            <div>
                <h2 class="cm-admin-toolbar-title">
                    Información del producto
                </h2>

                <p class="cm-admin-toolbar-note">
                    Actualiza los datos del producto
                    y guarda los cambios realizados.
                </p>
            </div>
        </div>

        <div class="cm-admin-form-body">

            {{-- Errores de validación --}}
            @if ($errors->any())

                <div class="cm-admin-form-errors">
                    <strong>
                        No se pudo actualizar el producto.
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            @endif

            {{--
                Obtener la categoría actual.

                Los documentos históricos pueden utilizar:
                - categoria.id
                - categoria._id

                El formulario acepta ambas estructuras
                sin modificar los datos de MongoDB.
            --}}
            @php
                $categoriaActual = old(
                    'id_categoria',
                    data_get($producto->categoria, 'id')
                        ?? data_get($producto->categoria, '_id')
                );
            @endphp

            <form
                method="POST"
                enctype="multipart/form-data"
                action="{{ route('admin.productos.update', \App\Services\IdentificadoresCatalogo::parametrosRuta($producto)) }}"
            >

                @csrf
                @method('PUT')

                <div class="cm-admin-form-grid">

                    {{-- Código de barras --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="codigo_barra"
                            class="cm-admin-form-label"
                        >
                            Código de barras
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="codigo_barra"
                            name="codigo_barra"
                            value="{{ old('codigo_barra', $producto->codigo_barra) }}"
                            maxlength="50"
                            class="cm-admin-form-control"
                            required
                        >

                    </div>

                    {{-- Nombre del producto --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="nombre"
                            class="cm-admin-form-label"
                        >
                            Nombre del producto
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $producto->nombre) }}"
                            maxlength="150"
                            class="cm-admin-form-control"
                            required
                        >

                    </div>

                    {{-- Marca --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="marca"
                            class="cm-admin-form-label"
                        >
                            Marca
                        </label>

                        <input
                            type="text"
                            id="marca"
                            name="marca"
                            value="{{ old('marca', $producto->marca) }}"
                            maxlength="100"
                            class="cm-admin-form-control"
                        >

                    </div>

                    {{-- Categoría --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="id_categoria"
                            class="cm-admin-form-label"
                        >
                            Categoría
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <select
                            id="id_categoria"
                            name="id_categoria"
                            class="cm-admin-form-control"
                            required
                        >

                            <option value="">
                                Selecciona una categoría
                            </option>

                            @foreach ($categorias as $categoria)

                                <option
                                    value="{{ $categoria->_id }}"
                                    @selected(
                                        (string) $categoriaActual ===
                                        (string) $categoria->_id
                                    )
                                >
                                    {{ $categoria->nombre }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="cm-admin-form-field cm-admin-form-field--full">
                        <label for="imagen" class="cm-admin-form-label">Fotografía del producto</label>
                        <input type="file" name="imagen" id="imagen" class="cm-admin-form-control"
                            accept="image/jpeg,image/png,image/webp" aria-describedby="imagen-ayuda">
                        <p id="imagen-ayuda" class="cm-admin-form-help">
                            Opcional. JPEG, PNG o WebP, hasta 2 MiB.
                            Si dejas el campo vacío, se conserva la fotografía actual.
                        </p>
                        @error('imagen')
                            <p class="cm-admin-form-help" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Descripción --}}
                    <div class="cm-admin-form-field cm-admin-form-field--full">

                        <label
                            for="descripcion"
                            class="cm-admin-form-label"
                        >
                            Descripción
                        </label>

                        <textarea
                            id="descripcion"
                            name="descripcion"
                            rows="4"
                            maxlength="255"
                            placeholder="Describe brevemente el producto..."
                            class="cm-admin-form-control cm-admin-form-textarea"
                        >{{ old('descripcion', $producto->descripcion) }}</textarea>

                        <p class="cm-admin-form-help">
                            Máximo 255 caracteres.
                        </p>

                    </div>

                </div>

                {{-- Botones --}}
                <div class="cm-admin-form-actions">

                    <a
                        href="{{ route('admin.productos.index') }}"
                        class="cm-admin-btn cm-admin-btn--light"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="cm-admin-btn cm-admin-btn--primary"
                    >
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>

    </section>

</div>

@endsection
