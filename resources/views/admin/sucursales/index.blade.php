<x-layouts::app :title="__('Administrar sucursales')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Administración de sucursales
            </h1>

            <p class="mt-1 text-zinc-600 dark:text-zinc-400">
                Gestiona las sucursales disponibles en ComparaMarket.
            </p>
        </div>

        {{-- Navegación --}}
        <div>
            <a
                href="{{ route('sucursales.index') }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100"
            >
                ← Volver a sucursales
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

            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

                <div>
                    <h2 class="text-xl font-semibold text-black">
                        Sucursales
                    </h2>

                    <p class="mt-1 text-sm text-zinc-600">
                        Se muestran sucursales activas e inactivas.
                    </p>
                </div>

                {{-- Crear nueva sucursal --}}
                <a
                    href="{{ route('admin.sucursales.create') }}"
                    class="inline-flex items-center rounded-lg bg-zinc-800 px-5 py-2 font-semibold text-white hover:bg-zinc-700"
                >
                    + Nueva sucursal
                </a>

            </div>

            @if ($sucursales->isEmpty())

                <div class="rounded-lg border border-neutral-200 p-6">

                    <p class="text-center text-zinc-600">
                        No existen sucursales registradas.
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
                                    Cadena
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Dirección
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Comuna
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

                            @foreach ($sucursales as $sucursal)

                                <tr class="bg-white text-black transition hover:bg-zinc-100">

                                    {{-- Nombre --}}
                                    <td class="px-4 py-4 font-medium text-black">
                                        {{ $sucursal->nombre }}
                                    </td>

                                    {{-- Cadena --}}
                                    <td class="px-4 py-4">

                                        @if (data_get($sucursal->cadena, 'nombre'))

                                            <span class="inline-flex rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-900">
                                                {{ data_get($sucursal->cadena, 'nombre') }}
                                            </span>

                                        @else

                                            <span class="text-sm italic text-zinc-500">
                                                Sin asignar
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Dirección --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $sucursal->direccion }}
                                    </td>

                                    {{-- Comuna --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $sucursal->comuna }}
                                    </td>

                                    {{-- Estado --}}
                                    <td class="px-4 py-4">

                                        @if ($sucursal->activo)

                                            <span
                                                class="inline-flex rounded-full border border-green-300 bg-green-50 px-3 py-1 text-sm font-semibold"
                                                style="color: #166534;"
                                            >
                                                Activa
                                            </span>

                                        @else

                                            <span
                                                class="inline-flex rounded-full border border-red-300 bg-red-50 px-3 py-1 text-sm font-semibold"
                                                style="color: #991b1b;"
                                            >
                                                Inactiva
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Acciones --}}
                                    <td class="px-4 py-4">

                                        <div class="flex flex-wrap items-center gap-2">

                                            {{-- Editar --}}
                                            <a
                                                href="{{ route('admin.sucursales.edit', $sucursal->getKey()) }}"
                                                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm font-semibold text-black hover:bg-zinc-100"
                                            >
                                                Editar
                                            </a>

                                            {{-- Activar / Desactivar --}}
                                            <form
                                                method="POST"
                                                action="{{ route('admin.sucursales.estado', $sucursal->getKey()) }}"
                                            >

                                                @csrf
                                                @method('PATCH')

                                                @if ($sucursal->activo)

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
