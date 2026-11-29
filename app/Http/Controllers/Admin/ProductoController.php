<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Services\IdentificadoresCatalogo;
use App\Services\ImagenProducto;
use App\Services\ListadoCatalogo;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct(private IdentificadoresCatalogo $identificadores) {}

    private function buscarProducto(Request $request, string $id): Producto
    {
        return $this->identificadores->buscar(new Producto, $id, $request->query('tipo_id'));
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
                ['$sort' => ['_id' => 1]],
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
        $mayor = (int) $this->obtenerCategorias()->max('_id');

        return $this->identificadores->siguiente('categorias', $mayor);
    }

    /*
    |--------------------------------------------------------------------------
    | Listado administrativo
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $filtros = ListadoCatalogo::filtros($request, admin: true);
        $productos = ListadoCatalogo::consultar(
            Producto::query(), ['nombre', 'marca', 'codigo_barra', 'categoria.nombre'], $filtros, admin: true,
        )->paginate(ListadoCatalogo::POR_PAGINA)->appends($filtros);

        return view('admin.productos.index', [
            'productos' => $productos,
            'filtros' => $filtros,
            'total' => Producto::count(),
            'activos' => Producto::where('activo', true)->count(),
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
            'imagen' => ImagenProducto::reglas(),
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

        $nuevoProductoId = $this->identificadores->siguiente('productos');

        /*
         * Crear producto usando el ID generado.
         *
         * A diferencia de antes, no dejamos que MongoDB
         * genere automáticamente un ObjectId.
         */

        $imagen = isset($datos['imagen']) ? ['imagen_clave' => ImagenProducto::subir($datos['imagen'])] : [];

        Producto::create([
            '_id' => $nuevoProductoId,
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'activo' => true,
            'categoria' => $categoriaProducto,
            ...$imagen,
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

    public function edit(Request $request, string $id)
    {
        $producto = $this->buscarProducto($request, $id);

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

    public function update(Request $request, string $id)
    {
        $producto = $this->buscarProducto($request, $id);

        $datos = $request->validate([
            'imagen' => ImagenProducto::reglas(),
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
            ->whereRaw(['_id' => ['$ne' => IdentificadoresCatalogo::original($producto)]])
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

        $imagen = isset($datos['imagen']) ? ['imagen_clave' => ImagenProducto::subir($datos['imagen'])] : [];

        Producto::whereRaw(['_id' => IdentificadoresCatalogo::original($producto)])->update([
            'codigo_barra' => $datos['codigo_barra'],
            'nombre' => $datos['nombre'],
            'marca' => $datos['marca'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'categoria' => $categoriaProducto,
            ...$imagen,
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

    public function cambiarEstado(Request $request, string $id)
    {
        $producto = $this->buscarProducto($request, $id);

        $datos = $request->validate(['activo' => ['required', 'boolean']]);
        $activo = (bool) $datos['activo'];
        $filtros = ListadoCatalogo::filtros($request, admin: true);
        $pagina = $request->validate(['page' => ['sometimes', 'integer', 'min:1']]);

        Producto::whereRaw(['_id' => IdentificadoresCatalogo::original($producto)])->update(['activo' => $activo]);

        $mensaje = $activo
            ? 'Producto activado correctamente.'
            : 'Producto desactivado correctamente.';

        return redirect()
            ->route('admin.productos.index', $filtros + $pagina)
            ->with('success', $mensaje);
    }
}
