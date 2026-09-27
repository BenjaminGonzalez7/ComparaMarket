<x-layouts::app :title="__('Administrar productos')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Administración de productos
            </h1>

            <p class="mt-1 text-zinc-600 dark:text-zinc-400">
                Gestiona los productos disponibles en ComparaMarket.
            </p>
        </div>


        {{-- Navegación --}}
        <div>
            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100"
            >
                ← Volver a productos
            </a>
        </div>


        {{-- Mensaje de éxito --}}
        @if (session('success'))

            <div
                class="rounded-lg border border-green-300 bg-green-50 p-4 font-semibold"
                style="color: #166534;"
            >
                {{ session('success') }}
            </div>

        @endif


        {{-- Contenedor principal --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <div class="mb-5 flex items-center justify-between">

                <div>
                    <h2 class="text-xl font-semibold text-black">
                        Productos
                    </h2>

                    <p class="mt-1 text-sm text-zinc-600">
                        Se muestran productos activos e inactivos.
                    </p>
                </div>


                {{-- Crear nuevo producto --}}
                <a
                    href="{{ route('admin.productos.create') }}"
                    class="inline-flex items-center rounded-lg bg-zinc-800 px-5 py-2 font-semibold text-white hover:bg-zinc-700"
                >
                    + Nuevo producto
                </a>

            </div>


            @if ($productos->isEmpty())

                <div class="rounded-lg border border-neutral-200 p-6">
                    <p class="text-center text-zinc-600">
                        No existen productos registrados.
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
                                    Estado
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Acciones
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-neutral-200 bg-white">

                            @foreach ($productos as $producto)

                                <tr class="bg-white text-black transition hover:bg-zinc-100">

                                    {{-- Nombre --}}
                                    <td class="px-4 py-4 font-medium text-black">
                                        {{ $producto->nombre }}
                                    </td>


                                    {{-- Marca --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $producto->marca ?? 'Sin marca' }}
                                    </td>


                                    {{-- Categoría --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                    </td>


                                    {{-- Código de barra --}}
                                    <td class="px-4 py-4 font-mono text-black">
                                        {{ $producto->codigo_barra }}
                                    </td>


                                    {{-- Estado --}}
                                    <td class="px-4 py-4">

                                        @if ($producto->activo)

                                            <span
                                                class="inline-flex rounded-full border border-green-300 bg-green-50 px-3 py-1 text-sm font-semibold"
                                                style="color: #166534;"
                                            >
                                                Activo
                                            </span>

                                        @else

                                            <span
                                                class="inline-flex rounded-full border border-red-300 bg-red-50 px-3 py-1 text-sm font-semibold"
                                                style="color: #991b1b;"
                                            >
                                                Inactivo
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Acciones --}}
                                    <td class="px-4 py-4">

                                        <div class="flex flex-wrap gap-2">

                                            {{-- Editar --}}
                                            <a
                                                href="{{ route('admin.productos.edit', $producto->id_producto) }}"
                                                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm font-semibold text-black hover:bg-zinc-100"
                                            >
                                                Editar
                                            </a>


                                            {{-- Activar / Desactivar --}}
                                            <form
                                                method="POST"
                                                action="{{ route('admin.productos.estado', $producto->id_producto) }}"
                                            >

                                                @csrf
                                                @method('PATCH')


                                                @if ($producto->activo)

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-sm font-semibold hover:bg-red-100"
                                                        style="color: #991b1b;"
                                                    >
                                                        Desactivar
                                                    </button>

                                                @else

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-sm font-semibold hover:bg-green-100"
                                                        style="color: #166534;"
                                                    >
                                                        Activar
                                                    </button>

                                                @endif

                                            </form>

                                        </div>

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