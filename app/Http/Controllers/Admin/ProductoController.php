<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class ProductoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Buscar producto por su identificador real
    |--------------------------------------------------------------------------
    |
    | Compatible con identificadores numericos y ObjectId.
    | Se utiliza where() para evitar conversiones de find().
    |
    */

    private function buscarProducto($id): Producto
    {
        $id = (string) $id;

        if (preg_match('/^[a-f0-9]{24}$/i', $id)) {
            $productoId = new ObjectId($id);
        } elseif (ctype_digit($id)) {
            $productoId = (int) $id;
        } else {
            abort(404);
        }

        $producto = Producto::where('_id', $productoId)->first();

        if (!$producto) {
            abort(404);
        }

        return $producto;
    }

    /*
    |--------------------------------------------------------------------------
    | Obtener categorias existentes
    |--------------------------------------------------------------------------
    */

    private function obtenerCategorias()
    {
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

        return collect($categorias);
    }

    /*
    |--------------------------------------------------------------------------
    | Listado administrativo de productos
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $productos = Producto::orderBy('nombre')->get();

        return view('admin.productos.index', [
            'productos' => $productos,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Formulario para crear producto
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.productos.create', [
            'categorias' => $this->obtenerCategorias(),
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
         * Verificar codigo de barras unico.
         */

        $codigoExiste = Producto::where(
            'codigo_barra',
            $datos['codigo_barra']
        )->exists();

        if ($codigoExiste) {
            return back()
                ->withErrors([
                    'codigo_barra' =>
                        'El código de barras ya está registrado.',
                ])
                ->withInput();
        }

        /*
         * Verificar que la categoria exista.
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
         * Crear producto.
         *
         * MongoDB puede generar un ObjectId cuando
         * no se proporciona manualmente el campo _id.
         */

        Producto::create([
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'activo' => true,
            'categoria' => [
                '_id' => (int) $datos['id_categoria'],
                'nombre' =>
                    $productoCategoria->categoria['nombre'],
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
    | Formulario para editar producto
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $producto = $this->buscarProducto($id);

        return view('admin.productos.edit', [
            'producto' => $producto,
            'categorias' => $this->obtenerCategorias(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Actualizar producto
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $producto = $this->buscarProducto($id);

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
         * Verificar que otro producto no tenga
         * el mismo codigo de barras.
         */

        $otroProducto = Producto::where(
            'codigo_barra',
            $datos['codigo_barra']
        )
            ->where('_id', '!=', $producto->getKey())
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
         * Verificar categoria seleccionada.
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
         * Actualizar informacion.
         */

        $producto->update([
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'categoria' => [
                '_id' => (int) $datos['id_categoria'],
                'nombre' =>
                    $productoCategoria->categoria['nombre'],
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
        $producto = $this->buscarProducto($id);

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
