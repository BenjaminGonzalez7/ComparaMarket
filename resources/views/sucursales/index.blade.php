<x-layouts::app :title="__('Sucursales')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>
            <div class="flex items-center gap-3">

                {{-- Icono --}}
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-6 w-6">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 21h18" />

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 21V9l7-5 7 5v12" />

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 21v-5h6v5" />

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10h.01M12 10h.01M16 10h.01" />

                    </svg>

                </div>

                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-zinc-900">
                        Sucursales
                    </h1>

                    <p class="mt-1 text-sm text-zinc-500">
                        Consulta las sucursales disponibles de los supermercados.
                    </p>
                </div>

            </div>
        </div>


        {{-- Botón para volver --}}
        <div>
            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-700 shadow-sm transition hover:border-zinc-300 hover:bg-zinc-50"
            >

                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="h-4 w-4">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 19l-7-7 7-7" />

                </svg>

                Volver a productos

            </a>
        </div>


        {{-- Contenedor principal --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm">

            {{-- Cabecera de la sección --}}
            <div class="border-b border-zinc-100 px-6 py-5">

                <div class="flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3">

                        {{-- Icono de ubicación --}}
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                class="h-5 w-5">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z" />

                                <circle cx="12"
                                    cy="10"
                                    r="2.5" />

                            </svg>

                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-zinc-900">
                                Sucursales disponibles
                            </h2>

                            <p class="mt-0.5 text-sm text-zinc-500">
                                Revisa la cadena y ubicación de cada sucursal.
                            </p>
                        </div>

                    </div>


                    {{-- Cantidad de sucursales --}}
                    @if (!$sucursales->isEmpty())

                        <div class="hidden rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 sm:block">

                            {{ $sucursales->count() }}
                            {{ $sucursales->count() === 1 ? 'sucursal' : 'sucursales' }}

                        </div>

                    @endif

                </div>

            </div>


            {{-- Contenido --}}
            <div class="p-6">

                {{-- Si no existen sucursales --}}
                @if ($sucursales->isEmpty())

                    <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 px-6 py-10">

                        <div class="flex flex-col items-center text-center">

                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-zinc-400 shadow-sm">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    class="h-6 w-6">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 9v4" />

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 17h.01" />

                                    <circle cx="12"
                                        cy="12"
                                        r="9" />

                                </svg>

                            </div>

                            <p class="mt-3 font-semibold text-zinc-700">
                                No hay sucursales disponibles
                            </p>

                            <p class="mt-1 text-sm text-zinc-500">
                                No existen sucursales activas actualmente.
                            </p>

                        </div>

                    </div>

                @else

                    {{-- Tabla --}}
                    <div class="overflow-hidden rounded-xl border border-zinc-200">

                        <div class="overflow-x-auto">

                            <table class="w-full text-left">

                                {{-- Encabezado --}}
                                <thead class="bg-[#40552d]">

                                    <tr class="text-sm text-white">

                                        <th class="px-5 py-4 font-semibold">
                                            Sucursal
                                        </th>

                                        <th class="px-5 py-4 font-semibold">
                                            Cadena
                                        </th>

                                        <th class="px-5 py-4 font-semibold">
                                            Dirección
                                        </th>

                                        <th class="px-5 py-4 font-semibold">
                                            Comuna
                                        </th>

                                    </tr>

                                </thead>


                                {{-- Filas --}}
                                <tbody class="divide-y divide-zinc-100 bg-white">

                                    @foreach ($sucursales as $sucursal)

                                        <tr class="group transition hover:bg-emerald-50/40">

                                            {{-- Sucursal --}}
                                            <td class="px-5 py-4">

                                                <div class="flex items-center gap-3">

                                                    {{-- Icono supermercado --}}
                                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-100">

                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="1.7"
                                                            class="h-4.5 w-4.5">

                                                            <path stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M4 10h16" />

                                                            <path stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M5 10v9h14v-9" />

                                                            <path stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M3 10l2-5h14l2 5" />

                                                            <path stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M9 19v-5h6v5" />

                                                        </svg>

                                                    </div>

                                                    <div>

                                                        <p class="font-semibold text-zinc-900">
                                                            {{ $sucursal->nombre }}
                                                        </p>

                                                        <p class="mt-0.5 text-xs text-zinc-400">
                                                            Sucursal disponible
                                                        </p>

                                                    </div>

                                                </div>

                                            </td>


                                            {{-- Cadena de supermercado --}}
                                            <td class="px-5 py-4">

                                                @if (data_get($sucursal->cadena, 'nombre'))

                                                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">

                                                        {{ data_get($sucursal->cadena, 'nombre') }}

                                                    </span>

                                                @else

                                                    <span class="text-sm italic text-zinc-400">
                                                        Sin asignar
                                                    </span>

                                                @endif

                                            </td>


                                            {{-- Dirección --}}
                                            <td class="px-5 py-4">

                                                <div class="flex items-center gap-2 text-sm text-zinc-600">

                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="1.7"
                                                        class="h-4 w-4 shrink-0 text-zinc-400">

                                                        <path stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z" />

                                                        <circle cx="12"
                                                            cy="10"
                                                            r="2.5" />

                                                    </svg>

                                                    {{ $sucursal->direccion }}

                                                </div>

                                            </td>


                                            {{-- Comuna --}}
                                            <td class="px-5 py-4">

                                                <span class="inline-flex items-center rounded-full bg-zinc-100 px-3 py-1.5 text-xs font-medium text-zinc-700">

                                                    {{ $sucursal->comuna }}

                                                </span>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                @endif

            </div>

        </div>


        {{-- Información inferior --}}
        @if (!$sucursales->isEmpty())

            <div class="rounded-xl border border-sky-100 bg-sky-50 px-5 py-4">

                <div class="flex items-start gap-3">

                    <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-sky-600">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            class="h-4 w-4">

                            <circle cx="12"
                                cy="12"
                                r="9" />

                            <path stroke-linecap="round"
                                d="M12 10v6" />

                            <path stroke-linecap="round"
                                d="M12 7h.01" />

                        </svg>

                    </div>

                    <p class="text-sm leading-6 text-sky-800">
                        Estas son las sucursales actualmente disponibles para consultar
                        y comparar los precios de los productos.
                    </p>

                </div>

            </div>

        @endif

    </div>

</x-layouts::app>
