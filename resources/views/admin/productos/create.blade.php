@extends('layouts.public')

@section('title', 'Nuevo producto | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | Formulario administrativo
    | Misma estética utilizada en Editar producto.
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Selector de modo de categoría
    |--------------------------------------------------------------------------
    */

    .cm-category-options {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .cm-category-option {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px 16px;
        border: 1px solid #dfdbd1;
        border-radius: 11px;
        background: #fffdf9;
        color: #404831;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .cm-category-option:has(input:checked) {
        border-color: #404831;
        background: #eaf0e5;
    }

    .cm-category-option input {
        width: 16px;
        height: 16px;
        accent-color: #404831;
        cursor: pointer;
    }

    .cm-category-box {
        padding: 20px;
        border: 1px solid #e7e2d8;
        border-radius: 12px;
        background: #faf8f3;
    }

    .cm-category-box[hidden] {
        display: none !important;
    }

    .cm-category-note {
        margin-top: 10px;
        color: #70745e;
        font-size: 12px;
        line-height: 1.6;
    }

    /*
    |--------------------------------------------------------------------------
    | Botones y errores
    |--------------------------------------------------------------------------
    */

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

        .cm-category-options {
            flex-direction: column;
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
                Nuevo producto
            </h1>

            <p class="cm-admin-description">
                Agrega un nuevo producto al catálogo
                de ComparaMarket.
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
                    Completa los datos para agregar un producto
                    al catálogo.
                </p>
            </div>
        </div>

        <div class="cm-admin-form-body">

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="cm-admin-form-errors">
                    <strong>
                        No se pudo registrar el producto.
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                enctype="multipart/form-data"
                action="{{ route('admin.productos.store') }}"
            >

                @csrf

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
                            value="{{ old('codigo_barra') }}"
                            maxlength="50"
                            placeholder="Ej: 780000000001"
                            class="cm-admin-form-control"
                            required
                        >

                    </div>

                    {{-- Nombre --}}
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
                            value="{{ old('nombre') }}"
                            maxlength="150"
                            placeholder="Ej: Jabón líquido"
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
                            value="{{ old('marca') }}"
                            maxlength="100"
                            placeholder="Ej: Familand"
                            class="cm-admin-form-control"
                        >

                    </div>

                    {{-- Categoría --}}
                    <div class="cm-admin-form-field">

                        <label class="cm-admin-form-label">
                            Tipo de categoría
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <div class="cm-category-options">

                            <label class="cm-category-option">
                                <input
                                    type="radio"
                                    name="modo_categoria"
                                    value="existente"
                                    @checked(old('modo_categoria', 'existente') === 'existente')
                                >
                                Existente
                            </label>

                            <label class="cm-category-option">
                                <input
                                    type="radio"
                                    name="modo_categoria"
                                    value="nueva"
                                    @checked(old('modo_categoria') === 'nueva')
                                >
                                Nueva categoría
                            </label>

                        </div>

                        {{-- Seleccionar categoría existente --}}
                        <div
                            id="cm-categoria-existente"
                            class="cm-category-box"
                        >

                            <label
                                for="id_categoria"
                                class="cm-admin-form-label"
                            >
                                Seleccionar categoría
                            </label>

                            <select
                                id="id_categoria"
                                name="id_categoria"
                                class="cm-admin-form-control"
                            >

                                <option value="">
                                    Selecciona una categoría
                                </option>

                                @foreach ($categorias as $categoria)

                                    <option
                                        value="{{ $categoria->_id }}"
                                        @selected(
                                            (string) old('id_categoria') ===
                                            (string) $categoria->_id
                                        )
                                    >
                                        {{ $categoria->nombre }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Crear categoría nueva --}}
                        <div
                            id="cm-categoria-nueva"
                            class="cm-category-box"
                            hidden
                        >

                            <label
                                for="nueva_categoria"
                                class="cm-admin-form-label"
                            >
                                Nombre de la nueva categoría
                                <span class="cm-admin-form-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nueva_categoria"
                                name="nueva_categoria"
                                value="{{ old('nueva_categoria') }}"
                                maxlength="100"
                                placeholder="Ej: Higiene y limpieza"
                                class="cm-admin-form-control"
                                disabled
                            >

                            <p class="cm-category-note">
                                La categoría se registrará junto
                                con el nuevo producto y quedará
                                disponible para futuros registros.
                            </p>

                        </div>

                    </div>

                    <div class="cm-admin-form-field cm-admin-form-field--full">
                        <label for="imagen" class="cm-admin-form-label">Fotografía del producto</label>
                        <input type="file" name="imagen" id="imagen" class="cm-admin-form-control"
                            accept="image/jpeg,image/png,image/webp" aria-describedby="imagen-ayuda">
                        <p id="imagen-ayuda" class="cm-admin-form-help">
                            Opcional. JPEG, PNG o WebP, hasta 2 MiB.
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
                        >{{ old('descripcion') }}</textarea>

                        <p class="cm-admin-form-help">
                            Máximo 255 caracteres.
                        </p>

                    </div>

                </div>

                {{-- Acciones --}}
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
                        + Guardar producto
                    </button>

                </div>

            </form>

        </div>

    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const opciones = document.querySelectorAll(
            'input[name="modo_categoria"]'
        );

        const contenedorExistente = document.getElementById(
            'cm-categoria-existente'
        );

        const contenedorNueva = document.getElementById(
            'cm-categoria-nueva'
        );

        const selectorExistente = document.getElementById(
            'id_categoria'
        );

        const campoNueva = document.getElementById(
            'nueva_categoria'
        );

        function actualizarModoCategoria() {

            const seleccionada = document.querySelector(
                'input[name="modo_categoria"]:checked'
            );

            const modo = seleccionada
                ? seleccionada.value
                : 'existente';

            const esNueva = modo === 'nueva';

            contenedorExistente.hidden = esNueva;
            contenedorNueva.hidden = !esNueva;

            selectorExistente.disabled = esNueva;
            selectorExistente.required = !esNueva;

            campoNueva.disabled = !esNueva;
            campoNueva.required = esNueva;
        }

        opciones.forEach(function (opcion) {
            opcion.addEventListener(
                'change',
                actualizarModoCategoria
            );
        });

        actualizarModoCategoria();
    });
</script>

@endsection
