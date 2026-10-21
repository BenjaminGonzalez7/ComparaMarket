<x-layouts::app :title="$producto->nombre">

    @php

        /*
        |--------------------------------------------------------------------------
        | DATOS DE COMPARACIÓN
        |--------------------------------------------------------------------------
        */

        $preciosOrdenados = $preciosVigentes
            ->sortBy('valor')
            ->values();

        $precioMasBarato = $preciosOrdenados->first();

        $precioMasCaro = $preciosOrdenados->last();

        $ahorro = null;

        if ($precioMasBarato && $precioMasCaro) {

            $ahorro = (float) $precioMasCaro->valor
                - (float) $precioMasBarato->valor;

        }

    @endphp


    <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-5">


        {{-- ================================================================
             NAVEGACIÓN
        ================================================================= --}}

        <div class="flex flex-wrap items-center justify-between gap-3">

            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-[#d9e3d5] bg-white px-4 py-2.5 text-sm font-semibold text-[#34402b] shadow-sm transition hover:bg-[#f1f6ee]"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 19l-7-7 7-7"
                    />

                </svg>

                Volver a productos

            </a>


            <a
                href="{{ route('productos.historial', $producto->id) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-[#42502f] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#354126]"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 3v18h18"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7 16l4-5 3 3 5-7"
                    />

                </svg>

                Historial de precios

            </a>

        </div>



        {{-- ================================================================
             INFORMACIÓN DEL PRODUCTO
        ================================================================= --}}

        <div
            class="overflow-hidden rounded-2xl border border-[#dce6d8] bg-white shadow-sm"
        >

            <div class="grid md:grid-cols-[220px_1fr]">


                {{-- Imagen / icono --}}

                <div
                    class="flex min-h-[220px] items-center justify-center bg-[#edf7f0]"
                >

                    <div
                        class="flex h-32 w-32 items-center justify-center rounded-3xl border border-[#dce6d8] bg-white shadow-sm"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-20 w-20 text-[#159447]"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 8h12l1 13H5L6 8z"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 8V6a3 3 0 016 0v2"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 12h.01M15 12h.01"
                            />

                        </svg>

                    </div>

                </div>



                {{-- Información --}}

                <div class="p-6 md:p-8">

                    <div class="mb-3">

                        <span
                            class="inline-flex rounded-full bg-[#eaf6ed] px-3 py-1 text-xs font-semibold text-[#24733d]"
                        >

                            {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}

                        </span>

                    </div>


                    <h1
                        class="text-3xl font-bold tracking-tight text-[#172117]"
                    >

                        {{ $producto->nombre }}

                    </h1>


                    <p class="mt-1 text-base text-[#718071]">

                        {{ $producto->marca ?? 'Sin marca' }}

                    </p>



                    {{-- Datos --}}

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">


                        {{-- Categoría --}}

                        <div
                            class="rounded-xl bg-[#f6f9f5] p-4"
                        >

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#eaf6ed] text-[#159447]"
                                >

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M4 6h16M4 12h16M4 18h16"
                                        />

                                    </svg>

                                </div>


                                <div>

                                    <p
                                        class="text-xs font-medium uppercase tracking-wide text-[#849184]"
                                    >
                                        Categoría
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-[#263126]"
                                    >
                                        {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}
                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- Código --}}

                        <div
                            class="rounded-xl bg-[#f6f9f5] p-4"
                        >

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#eaf6ed] text-[#159447]"
                                >

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M7 7h10v10H7z"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 10h6M9 14h4"
                                        />

                                    </svg>

                                </div>


                                <div>

                                    <p
                                        class="text-xs font-medium uppercase tracking-wide text-[#849184]"
                                    >
                                        Código de barra
                                    </p>

                                    <p
                                        class="mt-1 font-mono text-sm font-semibold text-[#263126]"
                                    >

                                        {{ $producto->codigo_barra }}

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- Descripción --}}

                    @if ($producto->descripcion)

                        <div class="mt-5">

                            <p
                                class="text-xs font-medium uppercase tracking-wide text-[#849184]"
                            >
                                Descripción
                            </p>

                            <p
                                class="mt-1 text-sm leading-6 text-[#596659]"
                            >

                                {{ $producto->descripcion }}

                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>



        {{-- ================================================================
             RESUMEN RÁPIDO
        ================================================================= --}}

        @if (!$preciosOrdenados->isEmpty())

            <div class="grid gap-3 sm:grid-cols-3">


                {{-- Precio más barato --}}

                <div
                    class="rounded-2xl border border-[#bfe4c9] bg-[#effaf2] p-5 shadow-sm"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#159447] shadow-sm"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-xs text-[#718071]">
                                Mejor precio
                            </p>

                            <p class="text-xl font-bold text-[#159447]">

                                ${{ number_format((float) $precioMasBarato->valor, 0, ',', '.') }}

                            </p>

                        </div>

                    </div>


                    <p class="mt-3 text-xs font-semibold text-[#24733d]">

                        {{ $precioMasBarato->sucursal['nombre'] ?? 'Sin sucursal' }}

                    </p>

                </div>



                {{-- Ahorro --}}

                <div
                    class="rounded-2xl border border-[#dce6d8] bg-white p-5 shadow-sm"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#f6f9f5] text-[#42502f]"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3v18"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M17 7.5c0-1.4-1.8-2.5-4-2.5s-4 1.1-4 2.5 1.8 2.5 4 2.5 4 1.1 4 2.5-1.8 2.5-4 2.5-4-1.1-4-2.5"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-xs text-[#718071]">
                                Ahorro máximo
                            </p>

                            <p class="text-xl font-bold text-[#42502f]">

                                @if ($ahorro !== null && $ahorro > 0)

                                    ${{ number_format($ahorro, 0, ',', '.') }}

                                @else

                                    $0

                                @endif

                            </p>

                        </div>

                    </div>


                    <p class="mt-3 text-xs text-[#849184]">

                        Diferencia entre el precio más alto y más bajo.

                    </p>

                </div>



                {{-- Sucursales --}}

                <div
                    class="rounded-2xl border border-[#dce6d8] bg-white p-5 shadow-sm"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#f6f9f5] text-[#42502f]"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 21h18"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 21V7l7-4 7 4v14"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 21v-5h6v5"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-xs text-[#718071]">
                                Precios encontrados
                            </p>

                            <p class="text-xl font-bold text-[#263126]">

                                {{ $preciosOrdenados->count() }}

                            </p>

                        </div>

                    </div>


                    <p class="mt-3 text-xs text-[#849184]">

                        Registros disponibles para comparar.

                    </p>

                </div>

            </div>

        @endif



        {{-- ================================================================
             REGISTRAR PRECIO
        ================================================================= --}}

        <div
            class="rounded-2xl border border-[#dce6d8] bg-white p-6 shadow-sm md:p-8"
        >

            <div class="mb-6 flex items-start gap-4">

                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#edf7f0] text-[#159447]"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >

                        <circle
                            cx="12"
                            cy="12"
                            r="9"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 7v10"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 10h6M9 14h6"
                        />

                    </svg>

                </div>


                <div>

                    <h2 class="text-xl font-bold text-[#172117]">
                        Registrar nuevo precio
                    </h2>

                    <p class="mt-1 text-sm text-[#718071]">
                        Selecciona una sucursal e ingresa el precio observado.
                    </p>

                </div>

            </div>



            {{-- Mensaje de éxito --}}

            @if (session('success'))

                <div
                    class="mb-5 flex items-center gap-3 rounded-xl border border-[#bfe4c9] bg-[#effaf2] p-4 text-sm font-semibold text-[#24733d]"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"
                        />

                    </svg>

                    {{ session('success') }}

                </div>

            @endif



            {{-- Errores --}}

            @if ($errors->any())

                <div
                    class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                >

                    <p class="font-semibold">
                        No se pudo registrar el precio:
                    </p>

                    <ul class="mt-2 list-disc pl-5">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif



            {{-- Formulario --}}

            <form
                method="POST"
                action="{{ route('productos.precios.store', $producto->id) }}"
            >

                @csrf


                <div class="grid gap-5 md:grid-cols-2">


                    {{-- Sucursal --}}

                    <div>

                        <label
                            for="id_sucursal"
                            class="mb-2 block text-sm font-semibold text-[#263126]"
                        >
                            Sucursal
                        </label>


                        <select
                            id="id_sucursal"
                            name="id_sucursal"
                            required
                            class="w-full rounded-xl border border-[#d5ded2] bg-white px-4 py-3 text-sm text-[#263126] outline-none transition focus:border-[#159447] focus:ring-2 focus:ring-[#159447]/10]"
                        >

                            <option value="">
                                Selecciona una sucursal
                            </option>


                            @foreach ($sucursales as $sucursal)

                                <option
                                    value="{{ $sucursal->id }}"
                                    @selected(old('id_sucursal') == $sucursal->id)
                                >

                                    {{ $sucursal->nombre }}
                                    -
                                    {{ $sucursal->direccion }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    {{-- Precio --}}

                    <div>

                        <label
                            for="valor"
                            class="mb-2 block text-sm font-semibold text-[#263126]"
                        >
                            Precio
                        </label>


                        <div class="relative">

                            <span
                                class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-[#849184]"
                            >
                                $
                            </span>


                            <input
                                type="number"
                                id="valor"
                                name="valor"
                                min="1"
                                step="1"
                                value="{{ old('valor') }}"
                                placeholder="Ej: 1290"
                                required
                                class="w-full rounded-xl border border-[#d5ded2] bg-white py-3 pl-9 pr-4 text-sm text-[#263126] outline-none transition focus:border-[#159447] focus:ring-2 focus:ring-[#159447]/10"
                            >

                        </div>

                    </div>

                </div>



                <div class="mt-5">

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#42502f] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#354126]"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16M4 12h16"
                            />

                        </svg>

                        Registrar precio

                    </button>

                </div>

            </form>

        </div>



        {{-- ================================================================
             COMPARACIÓN DE PRECIOS
        ================================================================= --}}

        <div
            class="rounded-2xl border border-[#dce6d8] bg-white p-6 shadow-sm md:p-8"
        >


            {{-- Encabezado --}}

            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div class="flex items-start gap-4">

                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#edf7f0] text-[#159447]"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 19V5"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 19h16"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8 16v-4m4 4V8m4 8v-7m4 7V5"
                            />

                        </svg>

                    </div>


                    <div>

                        <h2 class="text-xl font-bold text-[#172117]">
                            Comparación de precios
                        </h2>

                        <p class="mt-1 text-sm text-[#718071]">
                            Precios ordenados desde el más económico al más caro.
                        </p>

                    </div>

                </div>


                {{-- Precio más bajo --}}

                @if (!$preciosOrdenados->isEmpty())

                    <div
                        class="rounded-xl border border-[#bfe4c9] bg-[#edf7f0] px-5 py-3"
                    >

                        <p class="text-xs font-medium text-[#718071]">
                            Precio más bajo
                        </p>

                        <p class="text-xl font-bold text-[#23753b]">

                            ${{ number_format((float) $precioMasBarato->valor, 0, ',', '.') }}

                        </p>

                    </div>

                @endif

            </div>



            {{-- Sin precios --}}

            @if ($preciosOrdenados->isEmpty())

                <div
                    class="rounded-xl border border-dashed border-[#cfdacd] bg-[#f8faf7] p-10 text-center"
                >

                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#edf7f0] text-[#159447]"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-7 w-7"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 8v8"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 12h6"
                            />

                        </svg>

                    </div>


                    <p class="mt-4 font-semibold text-[#34402f]">

                        Todavía no existen precios registrados

                    </p>


                    <p class="mt-1 text-sm text-[#849184]">

                        Registra un precio para comenzar a comparar.

                    </p>

                </div>

            @else


                {{-- =========================================================
                     TABLA
                ========================================================== --}}

                <div
                    class="overflow-hidden rounded-xl border border-[#dce6d8]"
                >

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[760px] text-left">


                            {{-- Cabecera --}}

                            <thead class="bg-[#42502f]">

                                <tr class="text-sm text-white">

                                    <th class="px-5 py-4 font-semibold">
                                        Supermercado / Sucursal
                                    </th>

                                    <th class="px-5 py-4 font-semibold">
                                        Comuna
                                    </th>

                                    <th class="px-5 py-4 font-semibold">
                                        Última actualización
                                    </th>

                                    <th class="px-5 py-4 text-right font-semibold">
                                        Precio
                                    </th>

                                    <th class="px-5 py-4 text-center font-semibold">
                                        Estado
                                    </th>

                                </tr>

                            </thead>



                            {{-- Cuerpo --}}

                            <tbody class="divide-y divide-[#e5ebe2]">

                                @foreach ($preciosOrdenados as $indice => $precio)

                                    @php

                                        $esMasBarato = $indice === 0;

                                        $esMasCaro = $indice === ($preciosOrdenados->count() - 1);

                                    @endphp


                                    <tr
                                        class="{{ $esMasBarato
                                            ? 'bg-[#f2faef]'
                                            : 'bg-white' }} transition hover:bg-[#f8faf7]"
                                    >


                                        {{-- Sucursal --}}

                                        <td class="px-5 py-5">

                                            <div class="flex items-center gap-3">

                                                <div
                                                    class="{{ $esMasBarato
                                                        ? 'bg-[#dff4e4] text-[#159447]'
                                                        : 'bg-[#eaf6ed] text-[#159447]' }} flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
                                                >

                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                    >

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M3 21h18"
                                                        />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M5 21V7l7-4 7 4v14"
                                                        />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M9 21v-5h6v5"
                                                        />

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M9 9h.01M12 9h.01M15 9h.01"
                                                        />

                                                    </svg>

                                                </div>


                                                <div>

                                                    <p
                                                        class="font-semibold text-[#263126]"
                                                    >

                                                        {{ $precio->sucursal['nombre'] ?? 'Sin sucursal' }}

                                                    </p>


                                                    @if ($esMasBarato)

                                                        <p
                                                            class="mt-0.5 text-xs font-medium text-[#159447]"
                                                        >

                                                            Mejor opción

                                                        </p>

                                                    @endif

                                                </div>

                                            </div>

                                        </td>



                                        {{-- Comuna --}}

                                        <td
                                            class="px-5 py-5 text-sm text-[#596659]"
                                        >

                                            {{ $precio->sucursal['comuna'] ?? 'Sin comuna' }}

                                        </td>



                                        {{-- Fecha --}}

                                        <td
                                            class="px-5 py-5 text-sm text-[#596659]"
                                        >

                                            {{ \Carbon\Carbon::parse($precio->fecha_hora)->format('d/m/Y H:i') }}

                                        </td>



                                        {{-- Precio --}}

                                        <td class="px-5 py-5 text-right">

                                            <span
                                                class="{{ $esMasBarato
                                                    ? 'text-xl text-[#23753b]'
                                                    : 'text-lg text-[#263126]' }} font-bold"
                                            >

                                                ${{ number_format((float) $precio->valor, 0, ',', '.') }}

                                            </span>

                                        </td>



                                        {{-- Estado --}}

                                        <td class="px-5 py-5 text-center">

                                            @if ($esMasBarato)

                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-[#a9dfb8] bg-[#eaf8ed] px-3 py-1.5 text-xs font-bold text-[#23753b]"
                                                >

                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-3.5 w-3.5"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    >

                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M5 13l4 4L19 7"
                                                        />

                                                    </svg>

                                                    Más barato

                                                </span>

                                            @elseif ($esMasCaro && $preciosOrdenados->count() > 1)

                                                <span
                                                    class="inline-flex items-center rounded-full border border-[#eadfd7] bg-[#fff7f3] px-3 py-1.5 text-xs font-semibold text-[#b85d3e]"
                                                >

                                                    Más caro

                                                </span>

                                            @else

                                                <span class="text-[#b1bbb0]">
                                                    —
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>



                {{-- =========================================================
                     INFORMACIÓN
                ========================================================== --}}

                <div
                    class="mt-5 flex items-start gap-3 rounded-xl border border-[#d9e8f2] bg-[#f0f7fb] p-4"
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="mt-0.5 h-5 w-5 shrink-0 text-[#397da8]"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >

                        <circle
                            cx="12"
                            cy="12"
                            r="9"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 10v6"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 7h.01"
                        />

                    </svg>


                    <p class="text-sm text-[#527085]">

                        Los precios corresponden a los registros más recientes
                        disponibles para cada sucursal. El precio marcado en
                        verde representa la opción más económica actualmente.

                    </p>

                </div>

            @endif

        </div>

    </div>

</x-layouts::app>