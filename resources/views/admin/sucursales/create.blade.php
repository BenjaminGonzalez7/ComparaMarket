<x-layouts::app :title="__('Nueva sucursal')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Nueva sucursal
            </h1>

            <p class="mt-1 text-zinc-600 dark:text-zinc-400">
                Registra una nueva sucursal en ComparaMarket.
            </p>
        </div>


        {{-- Volver --}}
        <div>
            <a
                href="{{ route('admin.sucursales.index') }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100"
            >
                ← Volver a administración de sucursales
            </a>
        </div>


        {{-- Formulario --}}
        <div class="max-w-3xl rounded-xl border border-neutral-200 bg-white p-6">

            <form
                method="POST"
                action="{{ route('admin.sucursales.store') }}"
                class="flex flex-col gap-5"
            >

                @csrf


                {{-- Nombre --}}
                <div>

                    <label
                        for="nombre"
                        class="mb-2 block font-semibold text-black"
                    >
                        Nombre
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre') }}"
                        placeholder="Ej: Sucursal Sur"
                        required
                        maxlength="150"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                    >

                    @error('nombre')
                        <p
                            class="mt-1 text-sm font-medium"
                            style="color: #991b1b;"
                        >
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Dirección --}}
                <div>

                    <label
                        for="direccion"
                        class="mb-2 block font-semibold text-black"
                    >
                        Dirección
                    </label>

                    <input
                        type="text"
                        id="direccion"
                        name="direccion"
                        value="{{ old('direccion') }}"
                        placeholder="Ej: Av. Principal 789"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                    >

                    @error('direccion')
                        <p
                            class="mt-1 text-sm font-medium"
                            style="color: #991b1b;"
                        >
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Comuna --}}
                <div>

                    <label
                        for="comuna"
                        class="mb-2 block font-semibold text-black"
                    >
                        Comuna
                    </label>

                    <input
                        type="text"
                        id="comuna"
                        name="comuna"
                        value="{{ old('comuna') }}"
                        placeholder="Ej: Quilpué"
                        required
                        maxlength="100"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                    >

                    @error('comuna')
                        <p
                            class="mt-1 text-sm font-medium"
                            style="color: #991b1b;"
                        >
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Botones --}}
                <div class="flex items-center gap-3 pt-2">

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-800 px-5 py-2 font-semibold text-white hover:bg-zinc-700"
                    >
                        Guardar sucursal
                    </button>

                    <a
                        href="{{ route('admin.sucursales.index') }}"
                        class="rounded-lg border border-neutral-300 bg-white px-5 py-2 font-semibold text-black hover:bg-zinc-100"
                    >
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts::app>