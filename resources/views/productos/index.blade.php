<x-layouts::app :title="__('Productos')">

    <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-8 px-6 py-10">

        {{-- Encabezado --}}
        <div class="flex items-start gap-4">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50">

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
                        d="M3 4h18v16H3z"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7 8h10M7 12h10M7 16h6"
                    />
                </svg>

            </div>


            <div>

                <h1 class="text-3xl font-bold tracking-tight text-zinc-900">
                    Productos
                </h1>

                <p class="mt-1 text-zinc-500">
                    Explora los productos disponibles y consulta sus precios.
                </p>

            </div>

        </div>


        {{-- Buscador --}}
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-6">

            <div class="mb-4">

                <h2 class="text-lg font-semibold text-zinc-900">
                    Buscar productos
                </h2>

                <p class="mt-1 text-sm text-zinc-500">
                    Busca por nombre, marca o código de barras.
                </p>

            </div>


            <form
                method="GET"
                action="{{ route('productos.index') }}"
                class="flex flex-col gap-3 sm:flex-row"
            >

                <div class="relative flex-1">

                    <svg
                        class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-zinc-400"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            cx="11"
                            cy="11"
                            r="7"
                        />

                        <path
                            stroke-linecap="round"
                            d="m20 20-4-4"
                        />
                    </svg>


                    <input
                        type="text"
                        name="buscar"
                        value="{{ $buscar ?? '' }}"
                        placeholder="Busca un producto, marca o código de barras..."
                        class="w-full rounded-xl border border-zinc-200 bg-white py-3 pl-12 pr-4 text-sm text-zinc-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >

                </div>


                <button
                    type="submit"
                    class="rounded-xl bg-[#3f5428] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#33451f]"
                >
                    Buscar
                </button>

            </form>

        </div>


        {{-- Productos disponibles --}}
        <div>

            <div class="mb-5 flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-bold text-zinc-900">
                        Productos disponibles
                    </h2>

                    <p class="mt-1 text-sm text-zinc-500">
                        Selecciona un producto para comparar sus precios.
                    </p>

                </div>


                <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-semibold text-emerald-700">
                    {{ $productos->count() }}
                    {{ $productos->count() === 1 ? 'producto' : 'productos' }}
                </span>

            </div>


            @if ($productos->isEmpty())

                {{-- Sin resultados --}}
                <div class="rounded-2xl border border-zinc-200 bg-white p-10 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100">

                        <svg
                            class="h-8 w-8 text-zinc-400"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                cx="11"
                                cy="11"
                                r="7"
                            />

                            <path
                                stroke-linecap="round"
                                d="m20 20-4-4"
                            />
                        </svg>

                    </div>


                    <h3 class="mt-4 text-lg font-semibold text-zinc-900">
                        No encontramos productos
                    </h3>

                    <p class="mt-1 text-sm text-zinc-500">
                        Intenta buscar con otro nombre, marca o código de barras.
                    </p>

                </div>

            @else

                {{-- Grid --}}
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($productos as $producto)

                        <div
                            class="group overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md"
                        >

                            {{-- Icono --}}
                            <div class="flex h-36 items-center justify-center bg-emerald-50">

                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white shadow-sm">

                                    <svg
                                        class="h-10 w-10 text-emerald-600"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M6 8h12l1 12H5L6 8Z"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 8V6a3 3 0 0 1 6 0v2"
                                        />
                                    </svg>

                                </div>

                            </div>


                            {{-- Información --}}
                            <div class="p-5">

                                @if ($producto->categoria['nombre'] ?? false)

                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        {{ $producto->categoria['nombre'] }}
                                    </span>

                                @endif


                                <h3 class="mt-3 text-lg font-bold text-zinc-900">
                                    {{ $producto->nombre }}
                                </h3>


                                <p class="mt-1 text-sm text-zinc-500">
                                    {{ $producto->marca ?? 'Sin marca' }}
                                </p>


                                <p class="mt-3 text-xs text-zinc-400">
                                    Código:

                                    <span class="font-mono">
                                        {{ $producto->codigo_barra }}
                                    </span>
                                </p>


                                <a
                                    href="{{ route('productos.show', $producto->id) }}"
                                    class="mt-5 flex w-full items-center justify-center rounded-xl bg-[#3f5428] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#33451f]"
                                >
                                    Ver precios

                                    <span class="ml-2 transition-transform group-hover:translate-x-1">
                                        →
                                    </span>

                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>


        {{-- Información --}}
        <div class="grid gap-4 md:grid-cols-3">

            {{-- Comparar --}}
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-emerald-600 shadow-sm">

                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            cx="11"
                            cy="11"
                            r="7"
                        />

                        <path
                            stroke-linecap="round"
                            d="m20 20-4-4"
                        />
                    </svg>

                </div>


                <h3 class="mt-4 font-semibold text-zinc-900">
                    Compara fácilmente
                </h3>

                <p class="mt-1 text-sm text-zinc-500">
                    Encuentra rápidamente los precios disponibles.
                </p>

            </div>


            {{-- Tiempo --}}
            <div class="rounded-2xl border border-amber-100 bg-amber-50/60 p-5">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-amber-600 shadow-sm">

                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            cx="12"
                            cy="12"
                            r="8"
                        />

                        <path
                            stroke-linecap="round"
                            d="M12 8v4l2.5 2"
                        />
                    </svg>

                </div>


                <h3 class="mt-4 font-semibold text-zinc-900">
                    Ahorra tiempo
                </h3>

                <p class="mt-1 text-sm text-zinc-500">
                    Revisa rápidamente dónde conviene comprar.
                </p>

            </div>


            {{-- Compra informado --}}
            <div class="rounded-2xl border border-rose-100 bg-rose-50/60 p-5">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-rose-500 shadow-sm">

                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            d="M6 20V10M12 20V4M18 20v-7"
                        />
                    </svg>

                </div>


                <h3 class="mt-4 font-semibold text-zinc-900">
                    Compra informado
                </h3>

                <p class="mt-1 text-sm text-zinc-500">
                    Toma decisiones basadas en los precios disponibles.
                </p>

            </div>

        </div>

    </div>

</x-layouts::app>