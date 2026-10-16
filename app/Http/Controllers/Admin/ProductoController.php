<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Listado administrativo de productos
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // Mostramos productos activos e inactivos.
        $productos = Producto::orderBy('nombre')
            ->get();

        return view('admin.productos.index', [
            'productos' => $productos,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Formulario para crear un producto
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        /*
         * Las categorías están embebidas en MongoDB.
         *
         * Obtenemos las categorías existentes desde
         * los documentos de productos.
         */
        $categorias = Producto::raw(function ($collection) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'categoria._id' => [
                            '$exists' => true,
                        ],
                    ],
                ],
                [
                    '$group' => [
                        '_id' => '$categoria._id',
                        'nombre' => [
                            '$first' => '$categoria.nombre',
                        ],
                    ],
                ],
                [
                    '$sort' => [
                        'nombre' => 1,
                    ],
                ],
            ]);
        });

        return view('admin.productos.create', [
            'categorias' => collect($categorias),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Guardar nuevo producto
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo_barra' => [
                'required',
                'string',
                'max:50',
            ],

            'nombre' => [
                'required',
                'string',
                'max:150',
            ],

            'marca' => [
                'nullable',
                'string',
                'max:100',
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:255',
            ],

            'id_categoria' => [
                'required',
                'integer',
            ],
        ]);

        /*
         * Verificamos que no exista otro producto
         * con el mismo código de barras.
         */
        if (
            Producto::where(
                'codigo_barra',
                $datos['codigo_barra']
            )->exists()
        ) {
            return back()
                ->withErrors([
                    'codigo_barra' =>
                        'El código de barras ya está registrado.',
                ])
                ->withInput();
        }

        /*
         * Buscamos un producto que tenga la categoría
         * seleccionada para obtener su nombre.
         */
        $productoCategoria = Producto::where(
            'categoria._id',
            (int) $datos['id_categoria']
        )->first();

        if (!$productoCategoria) {
            return back()
                ->withErrors([
                    'id_categoria' =>
                        'La categoría seleccionada no existe.',
                ])
                ->withInput();
        }

        /*
         * Creamos el nuevo producto.
         */
        Producto::create([
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'activo' => true,

            'categoria' => [
                '_id' => (int) $datos['id_categoria'],
                'nombre' => $productoCategoria->categoria['nombre'],
            ],
        ]);

        return redirect()
            ->route('admin.productos.index')
            ->with(
                'success',
                'Producto registrado correctamente.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Formulario para editar un producto
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        /*
         * Obtenemos las categorías existentes.
         */
        $categorias = Producto::raw(function ($collection) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'categoria._id' => [
                            '$exists' => true,
                        ],
                    ],
                ],
                [
                    '$group' => [
                        '_id' => '$categoria._id',
                        'nombre' => [
                            '$first' => '$categoria.nombre',
                        ],
                    ],
                ],
                [
                    '$sort' => [
                        'nombre' => 1,
                    ],
                ],
            ]);
        });

        return view('admin.productos.edit', [
            'producto' => $producto,
            'categorias' => collect($categorias),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Actualizar producto
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'codigo_barra' => [
                'required',
                'string',
                'max:50',
            ],

            'nombre' => [
                'required',
                'string',
                'max:150',
            ],

            'marca' => [
                'nullable',
                'string',
                'max:100',
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:255',
            ],

            'id_categoria' => [
                'required',
                'integer',
            ],
        ]);

        /*
         * Verificamos que el código de barras
         * no pertenezca a otro producto.
         */
        $otroProducto = Producto::where(
            'codigo_barra',
            $datos['codigo_barra']
        )
            ->where('_id', '!=', $producto->id)
            ->first();

        if ($otroProducto) {
            return back()
                ->withErrors([
                    'codigo_barra' =>
                        'El código de barras ya está registrado.',
                ])
                ->withInput();
        }

        /*
         * Buscamos la categoría seleccionada.
         */
        $productoCategoria = Producto::where(
            'categoria._id',
            (int) $datos['id_categoria']
        )->first();

        if (!$productoCategoria) {
            return back()
                ->withErrors([
                    'id_categoria' =>
                        'La categoría seleccionada no existe.',
                ])
                ->withInput();
        }

        /*
         * Actualizamos el producto.
         */
        $producto->update([
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,

            'categoria' => [
                '_id' => (int) $datos['id_categoria'],
                'nombre' => $productoCategoria->categoria['nombre'],
            ],
        ]);

        return redirect()
            ->route('admin.productos.index')
            ->with(
                'success',
                'Producto actualizado correctamente.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Activar o desactivar producto
    |--------------------------------------------------------------------------
    */
    public function cambiarEstado($id)
    {
        $producto = Producto::findOrFail($id);

        $producto->activo = !$producto->activo;

        $producto->save();

        $mensaje = $producto->activo
            ? 'Producto activado correctamente.'
            : 'Producto desactivado correctamente.';

        return redirect()
            ->route('admin.productos.index')
            ->with('success', $mensaje);
    }
}