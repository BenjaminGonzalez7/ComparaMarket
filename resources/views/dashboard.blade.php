<x-layouts::app :title="__('ComparaMarket')">

    <div class="min-h-full bg-[#F3F8F3]">

        <div class="mx-auto w-full max-w-5xl px-6 py-10 lg:px-8">

            {{-- ========================================================= --}}
            {{-- HERO --}}
            {{-- ========================================================= --}}

            <section
                class="relative overflow-hidden rounded-3xl border border-[#D8E8D8] bg-[#EAF7EE] px-8 py-10 shadow-sm"
            >

                {{-- Decoración --}}
                <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-[#CA7771]/30"></div>
                <div class="pointer-events-none absolute right-10 top-16 h-24 w-24 rounded-full bg-[#EBCB9A]/70"></div>
                <div class="pointer-events-none absolute bottom-[-45px] right-12 h-28 w-28 rounded-full bg-[#5B7438]"></div>

                <div class="relative grid items-center gap-8 md:grid-cols-[1.2fr_0.8fr]">

                    {{-- Texto --}}
                    <div>

                        <div class="mb-4 flex items-center gap-3">
                            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#0F8A4B]">
                                Compara y ahorra
                            </span>

                            <span class="h-px w-8 bg-[#0F8A4B]"></span>
                        </div>

                        <h1 class="max-w-xl text-4xl font-bold leading-tight tracking-tight text-[#18352A] md:text-5xl">
                            Encuentra el mejor precio
                        </h1>

                        <p class="mt-4 max-w-lg text-base leading-6 text-[#587064]">
                            Compara precios entre supermercados y descubre dónde te conviene comprar.
                        </p>


                        {{-- Buscador --}}
                        <form
                            method="GET"
                            action="{{ route('dashboard') }}"
                            class="mt-7"
                        >

                            <div class="flex max-w-2xl items-center rounded-2xl border border-[#D8E4DA] bg-white p-1.5 shadow-sm">

                                <div class="flex flex-1 items-center gap-3 px-3">

                                    <x-icons.search class="h-5 w-5 shrink-0 text-[#0F8A4B]" />

                                    <input
                                        type="text"
                                        name="buscar"
                                        value="{{ $buscar ?? '' }}"
                                        placeholder="Busca un producto, marca o código de barras..."
                                        class="w-full border-0 bg-transparent text-sm text-[#18352A] outline-none placeholder:text-[#9AA9A0] focus:ring-0"
                                    >

                                </div>

                                <button
                                    type="submit"
                                    class="rounded-xl bg-[#404831] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#31372A]"
                                >
                                    Buscar
                                </button>

                            </div>

                        </form>

                    </div>


                    {{-- Elemento decorativo del hero --}}
                    <div class="hidden min-h-[230px] items-center justify-center md:flex">

                        <div class="relative h-56 w-64">

                            <div class="absolute left-10 top-3 h-24 w-24 rounded-full bg-[#CA7771]/80"></div>

                            <div class="absolute right-4 top-12 h-20 w-20 rounded-full bg-[#E9BE8D]"></div>

                            <div class="absolute bottom-0 left-16 h-24 w-24 rounded-full bg-[#5B7438]"></div>


                            <div class="absolute left-5 top-16 z-10 flex h-32 w-36 flex-col items-center justify-center rounded-2xl border border-white/80 bg-white/95 p-4 text-center shadow-lg">

                                <div class="mb-2 flex h-12 w-12 items-center justify-center rounded-xl bg-[#F3F8F3]">
                                    <x-icons.shopping-bag class="h-9 w-9 text-[#0F8A4B]" />
                                </div>

                                <p class="text-xs font-bold text-[#18352A]">
                                    Compara antes de comprar
                                </p>

                                <p class="mt-1 text-[10px] leading-4 text-[#718078]">
                                    Mismos productos, mejores precios.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            {{-- ========================================================= --}}
            {{-- BÚSQUEDAS FRECUENTES --}}
            {{-- ========================================================= --}}

            <section class="mt-5">

                <div class="flex flex-wrap items-center gap-2">

                    <span class="mr-1 text-xs font-semibold text-[#587064]">
                        Búsquedas frecuentes
                    </span>

                    {{-- Estas opciones son visuales por ahora --}}
                    <span class="rounded-full border border-[#D8E4DA] bg-white px-4 py-2 text-xs font-medium text-[#587064] shadow-sm">
                        Leche
                    </span>

                    <span class="rounded-full border border-[#D8E4DA] bg-white px-4 py-2 text-xs font-medium text-[#587064] shadow-sm">
                        Arroz
                    </span>

                    <span class="rounded-full border border-[#D8E4DA] bg-white px-4 py-2 text-xs font-medium text-[#587064] shadow-sm">
                        Aceite
                    </span>

                    <span class="rounded-full border border-[#D8E4DA] bg-white px-4 py-2 text-xs font-medium text-[#587064] shadow-sm">
                        Fideos
                    </span>

                    <span class="rounded-full border border-[#D8E4DA] bg-white px-4 py-2 text-xs font-medium text-[#587064] shadow-sm">
                        Huevos
                    </span>

                </div>

            </section>


            {{-- ========================================================= --}}
            {{-- CATEGORÍAS --}}
            {{-- ========================================================= --}}

            <section class="mt-8">

                <div class="mb-4">

                    <h2 class="text-xl font-bold tracking-tight text-[#18352A]">
                        Explora por categorías
                    </h2>

                    <p class="mt-1 text-sm text-[#718078]">
                        Encuentra rápidamente los productos que buscas.
                    </p>

                </div>


                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">


                    {{-- Abarrotes --}}
                    <div class="group rounded-2xl border border-[#D8E4DA] bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                        <div class="flex h-24 items-center justify-center rounded-xl bg-[#FFF8E8]">

                            <x-icons.category-icon
                                type="basket"
                                class="h-10 w-10 text-[#404831]"
                            />

                        </div>

                        <div class="mt-3 flex items-center justify-between px-1">

                            <span class="text-sm font-semibold text-[#18352A]">
                                Abarrotes
                            </span>

                            <span class="text-sm font-bold text-[#0F8A4B]">
                                →
                            </span>

                        </div>

                    </div>


                    {{-- Bebidas --}}
                    <div class="group rounded-2xl border border-[#D8E4DA] bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                        <div class="flex h-24 items-center justify-center rounded-xl bg-[#FFF8E8]">

                            <x-icons.category-icon
                                type="drink"
                                class="h-10 w-10 text-[#9A4542]"
                            />

                        </div>

                        <div class="mt-3 flex items-center justify-between px-1">

                            <span class="text-sm font-semibold text-[#18352A]">
                                Bebidas
                            </span>

                            <span class="text-sm font-bold text-[#0F8A4B]">
                                →
                            </span>

                        </div>

                    </div>


                    {{-- Lácteos --}}
                    <div class="group rounded-2xl border border-[#D8E4DA] bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                        <div class="flex h-24 items-center justify-center rounded-xl bg-[#FFF8E8]">

                            <x-icons.category-icon
                                type="milk"
                                class="h-10 w-10 text-[#404831]"
                            />

                        </div>

                        <div class="mt-3 flex items-center justify-between px-1">

                            <span class="text-sm font-semibold text-[#18352A]">
                                Lácteos
                            </span>

                            <span class="text-sm font-bold text-[#0F8A4B]">
                                →
                            </span>

                        </div>

                    </div>


                    {{-- Snacks --}}
                    <div class="group rounded-2xl border border-[#D8E4DA] bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                        <div class="flex h-24 items-center justify-center rounded-xl bg-[#FFF8E8]">

                            <x-icons.category-icon
                                type="snacks"
                                class="h-10 w-10 text-[#CA7771]"
                            />

                        </div>

                        <div class="mt-3 flex items-center justify-between px-1">

                            <span class="text-sm font-semibold text-[#18352A]">
                                Snacks
                            </span>

                            <span class="text-sm font-bold text-[#0F8A4B]">
                                →
                            </span>

                        </div>

                    </div>

                </div>

            </section>


            {{-- ========================================================= --}}
            {{-- PRODUCTOS --}}
            {{-- ========================================================= --}}

            <section class="mt-9">

                <div class="mb-4">

                    <h2 class="text-xl font-bold tracking-tight text-[#18352A]">
                        Productos disponibles
                    </h2>

                    <p class="mt-1 text-sm text-[#718078]">
                        Consulta productos y compara sus precios entre supermercados.
                    </p>

                </div>


                @if ($productos->isEmpty())

                    <div class="rounded-2xl border border-[#D8E4DA] bg-white p-10 text-center shadow-sm">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EAF7EE]">

                            <x-icons.search class="h-7 w-7 text-[#0F8A4B]" />

                        </div>

                        <p class="mt-4 font-semibold text-[#18352A]">
                            No se encontraron productos.
                        </p>

                        <p class="mt-1 text-sm text-[#718078]">
                            Intenta realizar otra búsqueda.
                        </p>

                    </div>

                @else

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">


                        @foreach ($productos as $producto)

                            <article
                                class="overflow-hidden rounded-2xl border border-[#D8E4DA] bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg"
                            >

                                {{-- Imagen / icono --}}
                                <div class="flex h-32 items-center justify-center bg-[#EAF7EE]">

                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-[#E1E9E2] bg-white shadow-sm">

                                        <x-imagen-producto :producto="$producto">
                                            <x-icons.shopping-bag
                                                class="h-10 w-10 text-[#0F8A4B]"
                                            />
                                        </x-imagen-producto>

                                    </div>

                                </div>


                                {{-- Información --}}
                                <div class="p-4">

                                    {{-- Categoría --}}
                                    <div class="mb-2">

                                        <span class="inline-flex rounded-full bg-[#EAF7EE] px-2.5 py-1 text-[10px] font-bold text-[#39704D]">

                                            {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}

                                        </span>

                                    </div>


                                    {{-- Nombre --}}
                                    <h3 class="truncate text-sm font-bold text-[#18352A]">
                                        {{ $producto->nombre }}
                                    </h3>


                                    {{-- Marca --}}
                                    <p class="mt-1 text-xs text-[#718078]">
                                        {{ $producto->marca ?? 'Sin marca' }}
                                    </p>


                                    {{-- Código --}}
                                    <p class="mt-3 font-mono text-[10px] text-[#9AA9A0]">
                                        Código: {{ $producto->codigo_barra }}
                                    </p>


                                    {{-- Botón --}}
                                    <a
                                        href="{{ route('productos.show', $producto->id) }}"
                                        class="mt-4 flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#404831] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#31372A]"
                                    >
                                        Ver precios
                                        <span>→</span>
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @endif

        <x-paginacion :paginador="$productos" />

            </section>


            {{-- ========================================================= --}}
            {{-- BENEFICIOS --}}
            {{-- ========================================================= --}}

            <section class="mt-9 overflow-hidden rounded-2xl border border-[#D8E4DA] bg-white shadow-sm">

                <div class="grid divide-y divide-[#E5EBE6] md:grid-cols-3 md:divide-x md:divide-y-0">


                    {{-- Comparar --}}
                    <div class="flex items-start gap-3 p-5">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF7EE]">

                            <x-icons.feature
                                type="search"
                                class="h-5 w-5 text-[#0F8A4B]"
                            />

                        </div>

                        <div>

                            <h3 class="text-sm font-bold text-[#18352A]">
                                Compara fácilmente
                            </h3>

                            <p class="mt-1 text-xs leading-5 text-[#718078]">
                                Revisa los precios disponibles en distintas sucursales.
                            </p>

                        </div>

                    </div>


                    {{-- Tiempo --}}
                    <div class="flex items-start gap-3 p-5">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FFF3DA]">

                            <x-icons.feature
                                type="clock"
                                class="h-5 w-5 text-[#9A4542]"
                            />

                        </div>

                        <div>

                            <h3 class="text-sm font-bold text-[#18352A]">
                                Ahorra tiempo
                            </h3>

                            <p class="mt-1 text-xs leading-5 text-[#718078]">
                                Encuentra rápidamente dónde conviene comprar.
                            </p>

                        </div>

                    </div>


                    {{-- Información --}}
                    <div class="flex items-start gap-3 p-5">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBE9E8]">

                            <x-icons.feature
                                type="chart"
                                class="h-5 w-5 text-[#CA7771]"
                            />

                        </div>

                        <div>

                            <h3 class="text-sm font-bold text-[#18352A]">
                                Compra informado
                            </h3>

                            <p class="mt-1 text-xs leading-5 text-[#718078]">
                                Toma decisiones basadas en los precios disponibles.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

        </div>

    </div>

</x-layouts::app>