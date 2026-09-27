<x-layouts::app :title="__('ComparaMarket')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                ComparaMarket
            </h1>

            <p class="mt-1 text-zinc-600 dark:text-zinc-400">
                Consulta los productos disponibles y compara sus precios.
            </p>
        </div>

        {{-- Productos --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <h2 class="mb-4 text-xl font-semibold text-zinc-900">
                Productos disponibles
            </h2>

            {{-- Buscador --}}
            <form method="GET" action="{{ route('dashboard') }}" class="mb-6">

                <div class="flex gap-3">

                    <input
                        type="text"
                        name="buscar"
                        value="{{ $buscar ?? '' }}"
                        placeholder="Buscar por producto, marca o código de barra..."
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                    >

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-800 px-6 py-2 font-semibold text-white hover:bg-zinc-700"
                    >
                        Buscar
                    </button>

                    @if (!empty($buscar))
                        <a
                            href="{{ route('dashboard') }}"
                            class="rounded-lg border border-neutral-300 bg-white px-6 py-2 font-semibold text-black hover:bg-zinc-100"
                        >
                            Limpiar
                        </a>
                    @endif

                </div>

            </form>

            {{-- Resultados --}}
            @if ($productos->isEmpty())

                <div class="rounded-lg border border-neutral-200 p-6">
                    <p class="text-center text-zinc-600">
                        No se encontraron productos.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto rounded-lg border border-neutral-300">

                    <table class="w-full text-left">

                        <thead class="bg-zinc-800">
                            <tr class="text-white">

                                <th class="px-4 py-3 font-semibold">
                                    Producto
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Marca
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Categoría
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Código de barra
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Acción
                                </th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-neutral-200 bg-white">

                            @foreach ($productos as $producto)

                                <tr class="bg-white text-black transition hover:bg-zinc-100">

                                    <td class="px-4 py-4 font-medium text-black">
                                        {{ $producto->nombre }}
                                    </td>

                                    <td class="px-4 py-4 text-black">
                                        {{ $producto->marca ?? 'Sin marca' }}
                                    </td>

                                    <td class="px-4 py-4 text-black">
                                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                    </td>

                                    <td class="px-4 py-4 font-mono text-black">
                                        {{ $producto->codigo_barra }}
                                    </td>

                                    {{-- Botón para consultar los precios --}}
                                    <td class="px-4 py-4">
                                        <a
                                            href="{{ route('productos.show', $producto->id_producto) }}"
                                            class="inline-flex rounded-lg bg-zinc-800 px-4 py-2 font-semibold text-white hover:bg-zinc-700"
                                        >
                                            Ver precios
                                        </a>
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