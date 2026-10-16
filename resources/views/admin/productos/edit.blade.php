<x-layouts::app :title="__('Editar producto')">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Encabezado --}}
        <div>

            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Editar producto
            </h1>

            <p class="mt-1 text-zinc-600 dark:text-zinc-400">
                Modifica los datos del producto seleccionado.
            </p>

        </div>


        {{-- Volver --}}
        <div>

            <a
                href="{{ route('admin.productos.index') }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100"
            >
                ← Volver a administración
            </a>

        </div>


        {{-- Formulario --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <h2 class="mb-5 text-xl font-semibold text-black">
                Datos del producto
            </h2>


            {{-- Errores --}}
            @if ($errors->any())

                <div
                    class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4"
                    style="color: #991b1b;"
                >

                    <p class="font-semibold">
                        No se pudo actualizar el producto:
                    </p>

                    <ul class="mt-2 list-disc pl-5">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form
                method="POST"
                action="{{ route('admin.productos.update', $producto->id) }}"
            >

                @csrf

                @method('PUT')


                <div class="grid gap-5 md:grid-cols-2">


                    {{-- Código --}}
                    <div>

                        <label
                            for="codigo_barra"
                            class="mb-2 block font-semibold text-black"
                        >
                            Código de barra
                        </label>

                        <input
                            type="text"
                            id="codigo_barra"
                            name="codigo_barra"
                            value="{{ old('codigo_barra', $producto->codigo_barra) }}"
                            required
                            class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                        >

                    </div>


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
                            value="{{ old('nombre', $producto->nombre) }}"
                            required
                            class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                        >

                    </div>


                    {{-- Marca --}}
                    <div>

                        <label
                            for="marca"
                            class="mb-2 block font-semibold text-black"
                        >
                            Marca
                        </label>

                        <input
                            type="text"
                            id="marca"
                            name="marca"
                            value="{{ old('marca', $producto->marca) }}"
                            class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                        >

                    </div>


                    {{-- Categoría --}}
                    <div>

                        <label
                            for="id_categoria"
                            class="mb-2 block font-semibold text-black"
                        >
                            Categoría
                        </label>

                        <select
                            id="id_categoria"
                            name="id_categoria"
                            required
                            class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                        >

                            <option value="">
                                Selecciona una categoría
                            </option>


                            @foreach ($categorias as $categoria)

                                <option
                                    value="{{ $categoria->_id }}"
                                    @selected(
                                        old(
                                            'id_categoria',
                                            $producto->categoria['_id'] ?? null
                                        ) == $categoria->_id
                                    )
                                >
                                    {{ $categoria->nombre }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- Descripción --}}
                <div class="mt-5">

                    <label
                        for="descripcion"
                        class="mb-2 block font-semibold text-black"
                    >
                        Descripción
                    </label>

                    <textarea
                        id="descripcion"
                        name="descripcion"
                        rows="4"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                    >{{ old('descripcion', $producto->descripcion) }}</textarea>

                </div>


                {{-- Botones --}}
                <div class="mt-6 flex gap-3">

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-800 px-6 py-2 font-semibold text-white hover:bg-zinc-700"
                    >
                        Guardar cambios
                    </button>


                    <a
                        href="{{ route('admin.productos.index') }}"
                        class="rounded-lg border border-neutral-300 bg-white px-6 py-2 font-semibold text-black hover:bg-zinc-100"
                    >
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts::app>