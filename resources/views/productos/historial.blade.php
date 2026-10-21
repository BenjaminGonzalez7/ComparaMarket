<x-layouts::app :title="'Historial - ' . $producto->nombre">

    @php

        /*
        |--------------------------------------------------------------------------
        | PERÍODO SELECCIONADO
        |--------------------------------------------------------------------------
        */

        $periodo = request('periodo', '1');

        $meses = match ($periodo) {
            '3' => 3,
            '6' => 6,
            '12' => 12,
            default => 1,
        };

        $fechaInicio = now()->subMonths($meses);


        /*
        |--------------------------------------------------------------------------
        | FILTRAR HISTORIAL
        |--------------------------------------------------------------------------
        */

        $historialFiltrado = $historial
            ->filter(function ($precio) use ($fechaInicio) {
                return $precio->fecha_hora >= $fechaInicio;
            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | SI NO HAY DATOS EN EL PERÍODO
        |--------------------------------------------------------------------------
        */

        if ($historialFiltrado->isEmpty()) {
            $historialFiltrado = $historial->values();
        }


        /*
        |--------------------------------------------------------------------------
        | DATOS PARA EL GRÁFICO
        |--------------------------------------------------------------------------
        */

        $historialGrafico = $historialFiltrado
            ->sortBy('fecha_hora')
            ->values();

        $fechasGrafico = $historialGrafico
            ->map(function ($precio) {
                return $precio->fecha_hora->format('d/m');
            })
            ->values();

        $valoresGrafico = $historialGrafico
            ->map(function ($precio) {
                return (float) $precio->valor;
            })
            ->values();


        /*
        |--------------------------------------------------------------------------
        | ESTADÍSTICAS
        |--------------------------------------------------------------------------
        */

        $precioReciente = $historialFiltrado
            ->sortByDesc('fecha_hora')
            ->first()
            ->valor ?? null;

        $precioMinimo = $historialFiltrado->min('valor');

        $precioMaximo = $historialFiltrado->max('valor');

    @endphp


    <div class="flex h-full w-full flex-1 flex-col gap-6">


        {{-- ================================================================
             VOLVER
        ================================================================= --}}

        <div>

            <a
                href="{{ route('productos.show', $producto->id) }}"
                class="inline-flex items-center rounded-lg border border-[#dce5d9] bg-white px-4 py-2 text-sm font-semibold text-[#33402a] shadow-sm transition hover:bg-[#f5f8f3] hover:text-[#087f3e]"
            >
                <span class="mr-2 text-base">
                    ←
                </span>

                Volver a comparación
            </a>

        </div>



        {{-- ================================================================
             INFORMACIÓN DEL PRODUCTO
        ================================================================= --}}

        <div class="rounded-xl border border-[#dce5d9] bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">


                {{-- Información principal --}}
                <div class="flex items-center gap-4">

                    {{-- Icono --}}
                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#edf7ef]"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-7 w-7 text-[#16a34a]"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 8h12l1 12H5L6 8Z"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 8a3 3 0 0 1 6 0"
                            />
                        </svg>

                    </div>


                    {{-- Texto --}}
                    <div>

                        <span
                            class="inline-flex rounded-full bg-[#edf7ef] px-3 py-1 text-xs font-semibold text-[#16834a]"
                        >
                            {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}
                        </span>

                        <h1 class="mt-1 text-2xl font-bold text-[#111827]">
                            {{ $producto->nombre }}
                        </h1>

                        <p class="mt-1 text-sm text-[#758178]">
                            {{ $producto->marca ?? 'Sin marca' }}
                        </p>

                        @if (!empty($producto->codigo_barra))

                            <p class="mt-1 text-xs text-[#8b948e]">
                                Código: {{ $producto->codigo_barra }}
                            </p>

                        @endif

                    </div>

                </div>


                {{-- Indicador --}}
                <div
                    class="rounded-lg border border-[#dce5d9] bg-[#f8faf7] px-5 py-3"
                >

                    <p class="text-xs text-[#758178]">
                        Historial de precios
                    </p>

                    <p class="mt-1 text-sm font-semibold text-[#33402a]">
                        Evolución del producto
                    </p>

                </div>

            </div>

        </div>



        {{-- ================================================================
             EVOLUCIÓN DEL PRECIO
        ================================================================= --}}

        <div class="rounded-xl border border-[#dce5d9] bg-white p-6 shadow-sm">


            {{-- Encabezado --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                <div>

                    <h2 class="text-xl font-bold text-[#111827]">
                        Evolución del precio
                    </h2>

                    <p class="mt-1 text-sm text-[#758178]">
                        Comportamiento de los precios registrados para este producto.
                    </p>

                </div>


                {{-- Filtros --}}
                <div
                    class="inline-flex w-fit rounded-lg border border-[#dce5d9] bg-[#f7faf6] p-1"
                >

                    {{-- 1 MES --}}
                    <a
                        href="{{ request()->fullUrlWithQuery(['periodo' => '1']) }}"
                        class="{{ $periodo === '1'
                            ? 'rounded-md bg-[#3d4d2c] px-3 py-2 text-xs font-semibold text-white shadow-sm'
                            : 'rounded-md px-3 py-2 text-xs font-medium text-[#758178] hover:bg-white' }}"
                    >
                        1 mes
                    </a>


                    {{-- 3 MESES --}}
                    <a
                        href="{{ request()->fullUrlWithQuery(['periodo' => '3']) }}"
                        class="{{ $periodo === '3'
                            ? 'rounded-md bg-[#3d4d2c] px-3 py-2 text-xs font-semibold text-white shadow-sm'
                            : 'rounded-md px-3 py-2 text-xs font-medium text-[#758178] hover:bg-white' }}"
                    >
                        3 meses
                    </a>


                    {{-- 6 MESES --}}
                    <a
                        href="{{ request()->fullUrlWithQuery(['periodo' => '6']) }}"
                        class="{{ $periodo === '6'
                            ? 'rounded-md bg-[#3d4d2c] px-3 py-2 text-xs font-semibold text-white shadow-sm'
                            : 'rounded-md px-3 py-2 text-xs font-medium text-[#758178] hover:bg-white' }}"
                    >
                        6 meses
                    </a>


                    {{-- 1 AÑO --}}
                    <a
                        href="{{ request()->fullUrlWithQuery(['periodo' => '12']) }}"
                        class="{{ $periodo === '12'
                            ? 'rounded-md bg-[#3d4d2c] px-3 py-2 text-xs font-semibold text-white shadow-sm'
                            : 'rounded-md px-3 py-2 text-xs font-medium text-[#758178] hover:bg-white' }}"
                    >
                        1 año
                    </a>

                </div>

            </div>



            {{-- ========================================================
                 GRÁFICO
            ========================================================= --}}

            @if ($historialGrafico->isEmpty())

                <div
                    class="mt-5 flex h-64 items-center justify-center rounded-lg border border-[#e1e8df] bg-[#fafcf9]"
                >

                    <p class="text-sm text-[#758178]">
                        No existen precios registrados para mostrar.
                    </p>

                </div>

            @else

                <div
                    class="relative mt-5 h-64 rounded-lg border border-[#e1e8df] bg-[#fafcf9] p-3"
                >

                    <canvas id="graficoPrecios"></canvas>

                </div>

            @endif



            {{-- ========================================================
                 ESTADÍSTICAS
            ========================================================= --}}

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">


                {{-- Precio reciente --}}
                <div
                    class="rounded-lg border border-[#dce5d9] bg-[#f8fbf7] p-4"
                >

                    <p class="text-xs font-medium text-[#758178]">
                        Precio más reciente
                    </p>

                    <p class="mt-2 text-xl font-bold text-[#111827]">

                        @if ($precioReciente !== null)

                            ${{ number_format($precioReciente, 0, ',', '.') }}

                        @else

                            —

                        @endif

                    </p>

                </div>


                {{-- Precio mínimo --}}
                <div
                    class="rounded-lg border border-[#bfe5c9] bg-[#f1faf3] p-4"
                >

                    <p class="text-xs font-medium text-[#758178]">
                        Precio más bajo
                    </p>

                    <p class="mt-2 text-xl font-bold text-[#159447]">

                        @if ($precioMinimo !== null)

                            ${{ number_format($precioMinimo, 0, ',', '.') }}

                        @else

                            —

                        @endif

                    </p>

                </div>


                {{-- Precio máximo --}}
                <div
                    class="rounded-lg border border-[#eadfd7] bg-[#fffaf7] p-4"
                >

                    <p class="text-xs font-medium text-[#9b8174]">
                        Precio más alto
                    </p>

                    <p class="mt-2 text-xl font-bold text-[#b85d3e]">

                        @if ($precioMaximo !== null)

                            ${{ number_format($precioMaximo, 0, ',', '.') }}

                        @else

                            —

                        @endif

                    </p>

                </div>

            </div>

        </div>



        {{-- ================================================================
             REGISTROS HISTÓRICOS
        ================================================================= --}}

        <div class="rounded-xl border border-[#dce5d9] bg-white p-6 shadow-sm">

            <div class="mb-5">

                <h2 class="text-xl font-bold text-[#111827]">
                    Registros históricos
                </h2>

                <p class="mt-1 text-sm text-[#758178]">
                    Precios registrados desde el más reciente al más antiguo.
                </p>

            </div>


            @if ($historialFiltrado->isEmpty())

                <div class="rounded-lg border border-[#e1e8df] p-6">

                    <p class="text-center text-sm text-[#758178]">
                        No existen precios registrados para este producto.
                    </p>

                </div>

            @else

                <div class="overflow-x-auto rounded-lg border border-[#dce5d9]">

                    <table class="w-full text-left">

                        <thead class="bg-[#f0f5ed]">

                            <tr class="text-xs font-semibold uppercase tracking-wide text-[#59645b]">

                                <th class="px-4 py-3">
                                    Sucursal
                                </th>

                                <th class="px-4 py-3">
                                    Comuna
                                </th>

                                <th class="px-4 py-3">
                                    Precio
                                </th>

                                <th class="px-4 py-3">
                                    Fecha y hora
                                </th>

                                <th class="px-4 py-3">
                                    Registrado por
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-[#e5ebe2] bg-white">

                            @foreach ($historialFiltrado->sortByDesc('fecha_hora') as $precio)

                                @php
                                    $esMinimo = $precio->valor == $precioMinimo;
                                @endphp


                                <tr
                                    class="{{ $esMinimo
                                        ? 'bg-[#f1faef]'
                                        : 'bg-white' }} transition hover:bg-[#f7faf6]"
                                >

                                    {{-- Sucursal --}}
                                    <td class="px-4 py-4">

                                        <div class="flex items-center gap-3">

                                            <div
                                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#edf7ef]"
                                            >

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4 text-[#16a34a]"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >

                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6"
                                                    />

                                                </svg>

                                            </div>

                                            <span
                                                class="whitespace-nowrap text-sm font-semibold text-[#172018]"
                                            >
                                                {{ $precio->sucursal['nombre'] ?? 'Sin sucursal' }}
                                            </span>

                                        </div>

                                    </td>


                                    {{-- Comuna --}}
                                    <td
                                        class="whitespace-nowrap px-4 py-4 text-sm text-[#758178]"
                                    >
                                        {{ $precio->sucursal['comuna'] ?? 'Sin comuna' }}
                                    </td>


                                    {{-- Precio --}}
                                    <td class="whitespace-nowrap px-4 py-4">

                                        <div class="flex items-center gap-2">

                                            <span
                                                class="text-sm font-semibold {{ $esMinimo
                                                    ? 'text-[#159447]'
                                                    : 'text-[#172018]' }}"
                                            >
                                                ${{ number_format($precio->valor, 0, ',', '.') }}
                                            </span>


                                            @if ($esMinimo)

                                                <span
                                                    class="inline-flex items-center gap-1 rounded-full border border-[#a8e0b9] bg-[#f1fbf3] px-2 py-1 text-xs font-semibold text-[#159447]"
                                                >
                                                    <span>✓</span>
                                                    Más barato
                                                </span>

                                            @endif

                                        </div>

                                    </td>


                                    {{-- Fecha --}}
                                    <td
                                        class="whitespace-nowrap px-4 py-4 text-sm text-[#758178]"
                                    >
                                        {{ $precio->fecha_hora->format('d/m/Y H:i') }}
                                    </td>


                                    {{-- Usuario --}}
                                    <td
                                        class="whitespace-nowrap px-4 py-4 text-sm text-[#758178]"
                                    >
                                        {{ $precio->usuario->correo ?? 'Sin usuario' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>



        {{-- ================================================================
             INFORMACIÓN
        ================================================================= --}}

        <div
            class="rounded-lg border border-[#cfe2ef] bg-[#f3f9fd] px-4 py-3"
        >

            <div class="flex items-start gap-3">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="mt-0.5 h-5 w-5 shrink-0 text-[#4d8db8]"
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
                        d="M12 10v6"
                    />

                    <path
                        stroke-linecap="round"
                        d="M12 7h.01"
                    />

                </svg>


                <p class="text-sm leading-5 text-[#5f8299]">

                    Los precios corresponden a los registros almacenados en
                    ComparaMarket y pueden variar según la fecha y la sucursal.

                </p>

            </div>

        </div>

    </div>



    {{-- ================================================================
         CHART.JS
    ================================================================= --}}

    @if (!$historialGrafico->isEmpty())

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>

            document.addEventListener('DOMContentLoaded', function () {

                const canvas = document.getElementById('graficoPrecios');

                if (!canvas) {
                    return;
                }


                const fechas = @json($fechasGrafico);

                const valores = @json($valoresGrafico);


                new Chart(canvas, {

                    type: 'line',

                    data: {

                        labels: fechas,

                        datasets: [

                            {
                                label: 'Precio',

                                data: valores,

                                borderColor: '#16a34a',

                                backgroundColor: 'rgba(22, 163, 74, 0.10)',

                                borderWidth: 2,

                                pointBackgroundColor: '#ffffff',

                                pointBorderColor: '#16a34a',

                                pointBorderWidth: 2,

                                pointRadius: 4,

                                pointHoverRadius: 6,

                                fill: true,

                                tension: 0.35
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

                                backgroundColor: '#26301f',

                                titleColor: '#ffffff',

                                bodyColor: '#ffffff',

                                padding: 10,

                                displayColors: false,


                                callbacks: {

                                    label: function (context) {

                                        return '$' + new Intl.NumberFormat('es-CL').format(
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

                                    color: '#8a938b',

                                    font: {

                                        size: 10

                                    }

                                }

                            },


                            y: {

                                beginAtZero: false,


                                grid: {

                                    color: '#e5ebe2',

                                    borderDash: [3, 3]

                                },


                                ticks: {

                                    color: '#8a938b',

                                    font: {

                                        size: 10

                                    },


                                    callback: function (value) {

                                        return '$' + new Intl.NumberFormat('es-CL').format(
                                            value
                                        );

                                    }

                                }

                            }

                        }

                    }

                });

            });

        </script>

    @endif

</x-layouts::app>