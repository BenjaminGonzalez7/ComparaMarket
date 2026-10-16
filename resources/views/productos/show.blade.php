<x-layouts::app :title="$producto->nombre">

    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- Navegación --}}
        <div class="flex gap-3">

            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center rounded-lg border border-neutral-300 bg-white px-4 py-2 font-semibold text-black hover:bg-zinc-100"
            >
                ← Volver a productos
            </a>

            <a
                href="{{ route('productos.historial', $producto->id) }}"
                class="inline-flex items-center rounded-lg bg-zinc-800 px-4 py-2 font-semibold text-white hover:bg-zinc-700"
            >
                Ver historial de precios
            </a>

        </div>


        {{-- Información del producto --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <h1 class="text-2xl font-bold text-black">
                {{ $producto->nombre }}
            </h1>

            <div class="mt-4 grid gap-3 text-black">

                <p>
                    <span class="font-semibold">Marca:</span>
                    {{ $producto->marca ?? 'Sin marca' }}
                </p>

                <p>
                    <span class="font-semibold">Categoría:</span>
                    {{ $producto->categoria['nombre'] ?? 'Sin categoría' }}
                </p>

                <p>
                    <span class="font-semibold">Código de barra:</span>
                    {{ $producto->codigo_barra }}
                </p>

                @if ($producto->descripcion)
                    <p>
                        <span class="font-semibold">Descripción:</span>
                        {{ $producto->descripcion }}
                    </p>
                @endif

            </div>

        </div>


        {{-- Registrar nuevo precio --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <div class="mb-5">

                <h2 class="text-xl font-semibold text-black">
                    Registrar nuevo precio
                </h2>

                <p class="mt-1 text-sm text-zinc-600">
                    Selecciona una sucursal e ingresa el precio observado.
                </p>

            </div>


            {{-- Mensaje de éxito --}}
            @if (session('success'))

                <div
                    class="mb-5 rounded-lg border border-green-300 bg-green-50 p-4"
                    style="color: #166534;"
                >
                    {{ session('success') }}
                </div>

            @endif


            {{-- Errores de validación --}}
            @if ($errors->any())

                <div
                    class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4"
                    style="color: #991b1b;"
                >

                    <p class="font-semibold">
                        No se pudo registrar el precio:
                    </p>

                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            {{-- Formulario --}}
            <form
                method="POST"
                action="{{ route('productos.precios.store', $producto->id) }}"
            >

                @csrf

                <div class="grid gap-5 md:grid-cols-2">

                    {{-- Sucursal --}}
                    <div>

                        <label
                            for="id_sucursal"
                            class="mb-2 block font-semibold text-black"
                        >
                            Sucursal
                        </label>

                        <select
                            id="id_sucursal"
                            name="id_sucursal"
                            required
                            class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                        >

                            <option value="">
                                Selecciona una sucursal
                            </option>

                            @foreach ($sucursales as $sucursal)

                                <option
                                    value="{{ $sucursal->id }}"
                                    @selected(old('id_sucursal') == $sucursal->id)
                                >
                                    {{ $sucursal->nombre }}
                                    - {{ $sucursal->direccion }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Precio --}}
                    <div>

                        <label
                            for="valor"
                            class="mb-2 block font-semibold text-black"
                        >
                            Precio
                        </label>

                        <input
                            type="number"
                            id="valor"
                            name="valor"
                            min="1"
                            step="1"
                            value="{{ old('valor') }}"
                            placeholder="Ej: 1090"
                            required
                            class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-black"
                        >

                    </div>

                </div>


                {{-- Botón --}}
                <div class="mt-5">

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-800 px-6 py-2 font-semibold text-white hover:bg-zinc-700"
                    >
                        Registrar precio
                    </button>

                </div>

            </form>

        </div>


        {{-- Comparación de precios --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6">

            <div class="mb-4">

                <h2 class="text-xl font-semibold text-black">
                    Comparación de precios
                </h2>

                <p class="mt-1 text-sm text-zinc-600">
                    Se muestra el precio más reciente registrado en cada sucursal.
                </p>

            </div>


            @if ($preciosVigentes->isEmpty())

                <div class="rounded-lg border border-neutral-200 p-6">

                    <p class="text-center text-zinc-600">
                        Todavía no existen precios registrados para este producto.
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
                                    Dirección
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Precio vigente
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Última actualización
                                </th>

                                <th class="px-4 py-3 font-semibold">
                                    Estado
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-neutral-200 bg-white">

                            @foreach ($preciosVigentes as $precio)

                                <tr class="bg-white text-black hover:bg-zinc-100">

                                    {{-- Sucursal --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $precio->sucursal['nombre'] ?? 'Sin sucursal' }}
                                    </td>

                                    {{-- Dirección --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ $precio->sucursal['comuna'] ?? 'Sin comuna' }}
                                    </td>

                                    {{-- Precio vigente --}}
                                    <td class="px-4 py-4 font-semibold text-black">
                                        ${{ number_format((float) $precio->valor, 0, ',', '.') }}
                                    </td>

                                    {{-- Fecha --}}
                                    <td class="px-4 py-4 text-black">
                                        {{ \Carbon\Carbon::parse($precio->fecha_hora)->format('d/m/Y H:i') }}
                                    </td>

                                    {{-- Identificación del menor precio --}}
                                    <td class="px-4 py-4">

                                        @if ($precio->valor == $menorPrecio)

                                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-semibold !text-green-800">
                                                Más barato
                                            </span>

                                        @else

                                            <span class="text-zinc-500">
                                                —
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- Resumen del menor precio vigente --}}
                <div
                    class="mt-6 rounded-lg border border-neutral-300 bg-white p-4"
                    style="color: #000000;"
                >

                    <p
                        class="text-sm font-medium"
                        style="color: #000000;"
                    >
                        Menor precio vigente
                    </p>

                    <p
                        class="mt-1 text-2xl font-bold"
                        style="color: #000000;"
                    >
                        ${{ number_format((float) $menorPrecio, 0, ',', '.') }}
                    </p>

                </div>

            @endif

        </div>

    </div>

</x-layouts::app>