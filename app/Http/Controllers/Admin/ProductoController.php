<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;
use MongoDB\Operation\FindOneAndUpdate;

class ProductoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Buscar producto por identificador numérico u ObjectId
    |--------------------------------------------------------------------------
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

        return Producto::where('_id', $productoId)->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Obtener categorías existentes
    |--------------------------------------------------------------------------
    |
    | Admitimos categoria.id y categoria._id.
    | Las categorías continúan embebidas en los productos.
    |
    */

    private function obtenerCategorias()
    {
        $categorias = Producto::raw(function ($collection) {
            return $collection->aggregate([
                [
                    '$project' => [
                        'categoria_id' => [
                            '$ifNull' => [
                                '$categoria.id',
                                '$categoria._id',
                            ],
                        ],
                        'categoria_nombre' => '$categoria.nombre',
                    ],
                ],
                [
                    '$match' => [
                        'categoria_id' => [
                            '$type' => ['int', 'long'],
                        ],
                        'categoria_nombre' => [
                            '$type' => 'string',
                        ],
                    ],
                ],
                [
                    '$group' => [
                        '_id' => '$categoria_id',
                        'nombre' => [
                            '$first' => '$categoria_nombre',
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

        return collect($categorias)
            ->map(function ($categoria) {
                return (object) [
                    '_id' => (int) $categoria['_id'],
                    'nombre' => (string) $categoria['nombre'],
                ];
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Buscar una categoría existente
    |--------------------------------------------------------------------------
    */

    private function buscarCategoria(int $id): ?array
    {
        $categoria = $this->obtenerCategorias()
            ->first(function ($categoria) use ($id) {
                return (int) $categoria->_id === $id;
            });

        if (!$categoria) {
            return null;
        }

        return [
            'id' => (int) $categoria->_id,
            '_id' => (int) $categoria->_id,
            'nombre' => $categoria->nombre,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Generar ID numérico para categorías nuevas
    |--------------------------------------------------------------------------
    */

    private function generarIdCategoria(): int
    {
        $categorias = $this->obtenerCategorias();

        $ultimoId = (int) $categorias->max(
            fn ($categoria) => (int) $categoria->_id
        );

        $contadores = DB::connection('mongodb')
            ->getDatabase()
            ->selectCollection('contadores');

        $contadores->updateOne(
            ['_id' => 'categorias'],
            [
                '$max' => [
                    'secuencia' => $ultimoId,
                ],
            ],
            ['upsert' => true]
        );

        $contador = $contadores->findOneAndUpdate(
            ['_id' => 'categorias'],
            [
                '$inc' => [
                    'secuencia' => 1,
                ],
            ],
            [
                'returnDocument' =>
                    FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
            ]
        );

        if ($contador === null || !isset($contador['secuencia'])) {
            throw new \RuntimeException(
                'No se pudo generar el identificador de la categoría.'
            );
        }

        return (int) $contador['secuencia'];
    }

    /*
    |--------------------------------------------------------------------------
    | Generar ID numérico para productos nuevos
    |--------------------------------------------------------------------------
    |
    | Se consulta el mayor ID numérico existente.
    | Los ObjectId históricos no afectan la secuencia.
    |
    | El contador evita reutilizar identificadores anteriores.
    |
    */

    private function generarIdProducto(): int
    {
        $mongo = DB::connection('mongodb')->getDatabase();

        $productos = $mongo->selectCollection('productos');

        $contadores = $mongo->selectCollection('contadores');

        /*
         * Buscar el mayor ID numérico existente.
         */

        $ultimoProducto = $productos->findOne(
            [
                '_id' => [
                    '$type' => ['int', 'long'],
                ],
            ],
            [
                'sort' => [
                    '_id' => -1,
                ],
                'projection' => [
                    '_id' => 1,
                ],
            ]
        );

        $ultimoId = $ultimoProducto !== null
            ? (int) $ultimoProducto['_id']
            : 0;

        /*
         * Inicializar o sincronizar el contador.
         *
         * Si ya existe con un valor mayor,
         * no se reduce su secuencia.
         */

        $contadores->updateOne(
            ['_id' => 'productos'],
            [
                '$max' => [
                    'secuencia' => $ultimoId,
                ],
            ],
            ['upsert' => true]
        );

        /*
         * Incrementar el contador de manera atómica.
         */

        $contador = $contadores->findOneAndUpdate(
            ['_id' => 'productos'],
            [
                '$inc' => [
                    'secuencia' => 1,
                ],
            ],
            [
                'returnDocument' =>
                    FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
            ]
        );

        if ($contador === null || !isset($contador['secuencia'])) {
            throw new \RuntimeException(
                'No se pudo generar el identificador del producto.'
            );
        }

        return (int) $contador['secuencia'];
    }

    /*
    |--------------------------------------------------------------------------
    | Listado administrativo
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
            'modo_categoria' => [
                'nullable',
                'in:existente,nueva',
            ],
            'id_categoria' => [
                'nullable',
                'integer',
            ],
            'nueva_categoria' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $modoCategoria = $datos['modo_categoria'] ?? 'existente';

        /*
         * Verificar que el código de barras no exista.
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
         * Resolver categoría existente o nueva.
         */

        if ($modoCategoria === 'nueva') {

            $nombreCategoria = trim(
                $datos['nueva_categoria'] ?? ''
            );

            if ($nombreCategoria === '') {
                return back()
                    ->withErrors([
                        'nueva_categoria' =>
                            'Debes ingresar el nombre de la nueva categoría.',
                    ])
                    ->withInput();
            }

            $categoriaRepetida = $this->obtenerCategorias()
                ->first(function ($categoria) use ($nombreCategoria) {
                    return mb_strtolower(trim($categoria->nombre))
                        === mb_strtolower($nombreCategoria);
                });

            if ($categoriaRepetida) {
                return back()
                    ->withErrors([
                        'nueva_categoria' =>
                            'Esta categoría ya existe. Selecciónala en la lista.',
                    ])
                    ->withInput();
            }

            $nuevoIdCategoria = $this->generarIdCategoria();

            $categoriaProducto = [
                'id' => $nuevoIdCategoria,
                '_id' => $nuevoIdCategoria,
                'nombre' => $nombreCategoria,
            ];

        } else {

            if (empty($datos['id_categoria'])) {
                return back()
                    ->withErrors([
                        'id_categoria' =>
                            'Debes seleccionar una categoría.',
                    ])
                    ->withInput();
            }

            $categoriaProducto = $this->buscarCategoria(
                (int) $datos['id_categoria']
            );

            if (!$categoriaProducto) {
                return back()
                    ->withErrors([
                        'id_categoria' =>
                            'La categoría seleccionada no existe.',
                    ])
                    ->withInput();
            }
        }

        /*
         * Generar el siguiente ID numérico del producto.
         */

        $nuevoProductoId = $this->generarIdProducto();

        /*
         * Crear producto usando el ID generado.
         *
         * A diferencia de antes, no dejamos que MongoDB
         * genere automáticamente un ObjectId.
         */

        Producto::create([
            '_id' => $nuevoProductoId,
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'activo' => true,
            'categoria' => $categoriaProducto,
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
    | Formulario de edición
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
         * Verificar código de barras duplicado.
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
         * Obtener categoría seleccionada.
         */

        $categoriaProducto = $this->buscarCategoria(
            (int) $datos['id_categoria']
        );

        if (!$categoriaProducto) {
            return back()
                ->withErrors([
                    'id_categoria' =>
                        'La categoría seleccionada no existe.',
                ])
                ->withInput();
        }

        /*
         * Guardar cambios.
         */

        $producto->update([
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'categoria' => $categoriaProducto,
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
