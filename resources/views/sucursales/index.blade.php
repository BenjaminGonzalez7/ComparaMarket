<x-layouts::app :title="__('Sucursales')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Sucursales
            </h1>

            <p class="mt-1 text-zinc-600 dark:text-zinc-400">
                Consulta las sucursales disponibles del supermercado.
            </p>
        </div>


        {{-- Botón para volver --}}
        <div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100">

                ← Volver a productos

            </a>
        </div>


        {{-- Contenedor de sucursales --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <h2 class="mb-4 text-xl font-semibold text-black">
                Sucursales disponibles
            </h2>


            {{-- Si no existen sucursales activas --}}
            @if ($sucursales->isEmpty())

                <div class="rounded-lg border border-neutral-200 p-6">

                    <p class="text-center text-zinc-600">
                        No hay sucursales disponibles actualmente.
                    </p>

                </div>

            @else

                {{-- Tabla --}}
                <div class="overflow-x-auto rounded-lg border border-neutral-300">

                    <table class="w-full text-left">

                        <thead class="bg-zinc-800">

                            <tr class="text-white">

                                <th class="px-4 py-3 font-semibold">
                                    Sucursal
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Dirección
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Comuna
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-neutral-200 bg-white">

                            @foreach ($sucursales as $sucursal)

                                <tr class="bg-white text-black transition hover:bg-zinc-100">

                                    <td class="px-4 py-4 font-medium text-black">
                                        {{ $sucursal->nombre }}
                                    </td>

                                    <td class="px-4 py-4 text-black">
                                        {{ $sucursal->direccion }}
                                    </td>

                                    <td class="px-4 py-4 text-black">
                                        {{ $sucursal->comuna }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</x-layouts::app>