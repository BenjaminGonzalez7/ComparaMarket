<x-layouts::app :title="__('Administrar productos')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- ============================================================
             ENCABEZADO
        ============================================================ --}}
        <div class="flex items-start gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50">
                <svg
                    class="h-6 w-6 text-emerald-600"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 7.5 5 3h14l2 4.5M4 7.5h16M5 7.5v11a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-11M9 11h6"
                    />
                </svg>
            </div>

            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">
                    Administración de productos
                </h1>

                <p class="mt-1 text-sm text-zinc-500">
                    Gestiona los productos disponibles en ComparaMarket.
                </p>
            </div>

        </div>


        {{-- ============================================================
             NAVEGACIÓN
        ============================================================ --}}
        <div>

            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 shadow-sm transition hover:border-zinc-300 hover:bg-zinc-50"
            >

                <svg
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m15 18-6-6 6-6"
                    />
                </svg>

                Volver a productos

            </a>

        </div>


        {{-- ============================================================
             MENSAJE DE ÉXITO
        ============================================================ --}}
        @if (session('success'))

            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white">

                    <svg
                        class="h-5 w-5 text-emerald-600"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m5 12 4 4L19 6"
                        />
                    </svg>

                </div>

                <div>

                    <p class="text-sm font-semibold text-emerald-800">
                        Operación realizada correctamente
                    </p>

                    <p class="text-sm text-emerald-700">
                        {{ session('success') }}
                    </p>

                </div>

            </div>

        @endif


        {{-- ============================================================
             CONTENEDOR PRINCIPAL
        ============================================================ --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm">

            {{-- Cabecera --}}
            <div class="flex flex-col gap-4 border-b border-zinc-100 p-6 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-start gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50">

                        <svg
                            class="h-5 w-5 text-emerald-600"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 4h12v16H6z"
                            />

                            <path
                                stroke-linecap="round"
                                d="M9 8h6M9 12h6M9 16h4"
                            />
                        </svg>

                    </div>

                    <div>

                        <h2 class="text-lg font-bold text-zinc-900">
                            Productos
                        </h2>

                        <p class="mt-1 text-sm text-zinc-500">
                            Administra los productos activos e inactivos.
                        </p>

                    </div>

                </div>


                {{-- Contador --}}
                <div class="flex items-center gap-3">

                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                        {{ $productos->count() }}
                        {{ $productos->count() === 1 ? 'producto' : 'productos' }}

                    </span>


                    {{-- Crear nuevo producto --}}
                    <a
                        href="{{ route('admin.productos.create') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#40552d] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#354724]"
                    >

                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 5v14M5 12h14"
                            />
                        </svg>

                        Nuevo producto

                    </a>

                </div>

            </div>


            {{-- ========================================================
                 SIN PRODUCTOS
            ========================================================= --}}
            @if ($productos->isEmpty())

                <div class="p-10">

                    <div class="mx-auto flex max-w-md flex-col items-center text-center">

                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50">

                            <svg
                                class="h-8 w-8 text-emerald-600"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 4h12v16H6z"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="M9 8h6M9 12h6M9 16h4"
                                />
                            </svg>

                        </div>

                        <h3 class="mt-4 text-base font-bold text-zinc-900">
                            No hay productos registrados
                        </h3>

                        <p class="mt-1 text-sm text-zinc-500">
                            Actualmente no existen productos registrados en ComparaMarket.
                        </p>

                        <a
                            href="{{ route('admin.productos.create') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#40552d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#354724]"
                        >

                            <svg
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 5v14M5 12h14"
                                />
                            </svg>

                            Crear producto

                        </a>

                    </div>

                </div>

            @else


                {{-- ====================================================
                     TABLA
                ===================================================== --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[950px] text-left">

                        {{-- Encabezado --}}
                        <thead>

                            <tr class="bg-[#40552d] text-white">

                                <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wide">
                                    Producto
                                </th>

                                <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wide">
                                    Marca
                                </th>

                                <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wide">
                                    Categoría
                                </th>

                                <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wide">
                                    Código de barra
                                </th>

                                <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wide">
                                    Estado
                                </th>

                                <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wide">
                                    Acciones
                                </th>

                            </tr>

                        </thead>


                        {{-- Cuerpo --}}
                        <tbody class="divide-y divide-zinc-100">

                            @foreach ($productos as $producto)

                                <tr class="transition hover:bg-zinc-50">

                                    {{-- Producto --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50">

                                                <svg
                                                    class="h-5 w-5 text-emerald-600"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.7"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M6 4h12v16H6z"
                                                    />

                                                    <path
                                                        stroke-linecap="round"
                                                        d="M9 8h6M9 12h6M9 16h4"
                                                    />
                                                </svg>

                                            </div>

                                            <div>

                                                <p class="font-semibold text-zinc-900">
                                                    {{ $producto->nombre }}
                                                </p>

                                                @if ($producto->descripcion)

                                                    <p class="mt-0.5 max-w-[220px] truncate text-xs text-zinc-500">
                                                        {{ $producto->descripcion }}
                                                    </p>

                                                @endif

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Marca --}}
                                    <td class="px-5 py-4 text-sm text-zinc-600">

                                        {{ $producto->marca ?? 'Sin marca' }}

                                    </td>


                                    {{-- Categoría --}}
                                    <td class="px-5 py-4">

                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">

                                            {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}

                                        </span>

                                    </td>


                                    {{-- Código --}}
                                    <td class="px-5 py-4">

                                        <span class="rounded-md bg-zinc-50 px-2.5 py-1 font-mono text-xs text-zinc-600">

                                            {{ $producto->codigo_barra }}

                                        </span>

                                    </td>


                                    {{-- Estado --}}
                                    <td class="px-5 py-4">

                                        @if ($producto->activo)

                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">

                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                                Activo

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">

                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                                Inactivo

                                            </span>

                                        @endif

                                    </td>


                                    {{-- Acciones --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center justify-end gap-2">

                                            {{-- Editar --}}
                                            <a
                                                href="{{ route('admin.productos.edit', $producto->id) }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold text-zinc-700 transition hover:border-zinc-300 hover:bg-zinc-50"
                                            >

                                                <svg
                                                    class="h-3.5 w-3.5"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="m16.862 3.487 3.651 3.651M5 20h4l10.5-10.5a2.121 2.121 0 0 0-3-3L6 17v3Z"
                                                    />
                                                </svg>

                                                Editar

                                            </a>


                                            {{-- Activar / Desactivar --}}
                                            <form
                                                method="POST"
                                                action="{{ route('admin.productos.estado', $producto->id) }}"
                                            >

                                                @csrf
                                                @method('PATCH')


                                                @if ($producto->activo)

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                                    >

                                                        <svg
                                                            class="h-3.5 w-3.5"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                            viewBox="0 0 24 24"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M5 5h14M7 5v14h10V5M10 9v6M14 9v6"
                                                            />
                                                        </svg>

                                                        Desactivar

                                                    </button>

                                                @else

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100"
                                                    >

                                                        <svg
                                                            class="h-3.5 w-3.5"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                            viewBox="0 0 24 24"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                d="M12 5v14M5 12h14"
                                                            />
                                                        </svg>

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


        {{-- ============================================================
             INFORMACIÓN
        ============================================================ --}}
        <div class="flex items-start gap-3 rounded-xl border border-sky-100 bg-sky-50 px-4 py-3.5">

            <svg
                class="mt-0.5 h-5 w-5 shrink-0 text-sky-600"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
            >
                <circle cx="12" cy="12" r="9" />

                <path
                    stroke-linecap="round"
                    d="M12 10v6M12 7.5v.5"
                />
            </svg>

            <p class="text-sm text-sky-700">
                Desde esta sección puedes administrar los productos registrados,
                modificar su información y controlar si se encuentran activos.
            </p>

        </div>

    </div>

</x-layouts::app>