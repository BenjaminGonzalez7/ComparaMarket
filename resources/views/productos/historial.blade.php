<x-layouts::app :title="'Historial - ' . $producto->nombre">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Botón para volver al producto --}}
        <div>
            <a
                href="{{ route('productos.show', $producto->id) }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100"
            >
                ← Volver a comparación
            </a>
        </div>


        {{-- Información del producto --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <h1 class="text-2xl font-bold text-black">
                Historial de precios
            </h1>

            <p class="mt-2 text-black">
                <span class="font-semibold">Producto:</span>
                {{ $producto->nombre }}
            </p>

            <p class="mt-1 text-black">
                <span class="font-semibold">Marca:</span>
                {{ $producto->marca ?? 'Sin marca' }}
            </p>

            <p class="mt-1 text-black">
                <span class="font-semibold">Categoría:</span>
                {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}
            </p>

        </div>


        {{-- Historial --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <div class="mb-4">

                <h2 class="text-xl font-semibold text-black">
                    Registros históricos
                </h2>

                <p class="mt-1 text-sm text-zinc-600">
                    Se muestran todos los precios registrados, desde el más reciente al más antiguo.
                </p>

            </div>


            @if ($historial->isEmpty())

                <div class="rounded-lg border border-neutral-200 p-6">

                    <p class="text-center text-zinc-600">
                        No existen precios registrados para este producto.
                    </p>

                </div>

            @else

                <div class="overflow-x-auto rounded-lg border border-neutral-300">

                    <table class="w-full text-left">

                        <thead class="bg-zinc-800">

                            <tr class="text-white">

                                <th class="px-4 py-3 font-semibold">
                                    Sucursal
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Comuna
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Precio
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Fecha y hora
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Registrado por
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-neutral-200 bg-white">

                            @foreach ($historial as $precio)

                                <tr class="bg-white text-black hover:bg-zinc-100">

                                    {{-- Sucursal --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $precio->sucursal['nombre'] ?? 'Sin sucursal' }}
                                    </td>

                                    {{-- Comuna --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $precio->sucursal['comuna'] ?? 'Sin comuna' }}
                                    </td>

                                    {{-- Precio --}}
                                    <td class="px-4 py-4 font-semibold text-black">
                                        ${{ number_format($precio->valor, 0, ',', '.') }}
                                    </td>

                                    {{-- Fecha --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $precio->fecha_hora->format('d/m/Y H:i') }}
                                    </td>

                                    {{-- Usuario que registró el precio --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $precio->usuario->correo }}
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