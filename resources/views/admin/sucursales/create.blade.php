
@extends('layouts.public')

@section('title', 'Nueva sucursal | ComparaMarket')

@include('admin.partials.panel-styles')

@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | Formulario administrativo
    | Misma estética que Crear y Editar producto.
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
        min-height: 44px;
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
                Administración / Sucursales
            </span>

            <h1 class="cm-admin-title">
                Nueva sucursal
            </h1>

            <p class="cm-admin-description">
                Agrega una nueva sucursal de supermercado
                a ComparaMarket.
            </p>
        </div>

        <div class="cm-admin-top-actions">

            <a
                href="{{ route('admin.sucursales.index') }}"
                class="cm-admin-btn cm-admin-btn--light"
            >
                ← Volver a sucursales
            </a>

        </div>

    </header>

    {{-- Formulario principal --}}
    <section class="cm-admin-panel">

        <div class="cm-admin-toolbar">

            <div>
                <h2 class="cm-admin-toolbar-title">
                    Información de la sucursal
                </h2>

                <p class="cm-admin-toolbar-note">
                    Completa los datos para registrar una
                    nueva sucursal de supermercado.
                </p>
            </div>

        </div>

        <div class="cm-admin-form-body">

            {{-- Errores de validación --}}
            @if ($errors->any())

                <div class="cm-admin-form-errors">

                    <strong>
                        No se pudo registrar la sucursal.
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
                action="{{ route('admin.sucursales.store') }}"
            >

                @csrf

                <div class="cm-admin-form-grid">

                    {{-- Cadena de supermercado --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="cadena_id"
                            class="cm-admin-form-label"
                        >
                            Cadena de supermercado
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <select
                            id="cadena_id"
                            name="cadena_id"
                            class="cm-admin-form-control"
                            required
                        >

                            <option value="">
                                Selecciona una cadena
                            </option>

                            @foreach ($cadenas as $cadenaId => $cadenaNombre)

                                <option
                                    value="{{ $cadenaId }}"
                                    @selected(
                                        (string) old('cadena_id') === (string) $cadenaId
                                    )
                                >
                                    {{ $cadenaNombre }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Nombre de la sucursal --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="nombre"
                            class="cm-admin-form-label"
                        >
                            Nombre de la sucursal
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre') }}"
                            maxlength="150"
                            placeholder="Ej: Líder Centro"
                            class="cm-admin-form-control"
                            required
                        >

                    </div>

                    {{-- Dirección --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="direccion"
                            class="cm-admin-form-label"
                        >
                            Dirección
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            value="{{ old('direccion') }}"
                            maxlength="255"
                            placeholder="Ej: Av. Principal 123"
                            class="cm-admin-form-control"
                            required
                        >

                    </div>

                    {{-- Comuna --}}
                    <div class="cm-admin-form-field">

                        <label
                            for="comuna"
                            class="cm-admin-form-label"
                        >
                            Comuna
                            <span class="cm-admin-form-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="comuna"
                            name="comuna"
                            value="{{ old('comuna') }}"
                            maxlength="100"
                            placeholder="Ej: Quilpué"
                            class="cm-admin-form-control"
                            required
                        >

                    </div>

                </div>

                {{-- Botones --}}
                <div class="cm-admin-form-actions">

                    <a
                        href="{{ route('admin.sucursales.index') }}"
                        class="cm-admin-btn cm-admin-btn--light"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="cm-admin-btn cm-admin-btn--primary"
                    >
                        + Guardar sucursal
                    </button>

                </div>

            </form>

        </div>

    </section>

</div>

@endsection
