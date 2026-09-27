<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $productos = Producto::with('categoria')
            ->orderBy('nombre')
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
        $categorias = Categoria::orderBy('nombre')
            ->get();

        return view('admin.productos.create', [
            'categorias' => $categorias,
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
                'unique:producto,codigo_barra',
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
                'exists:categoria,id_categoria',
            ],
        ]);

        // Todo producto nuevo comienza activo.
        $datos['activo'] = true;

        Producto::create($datos);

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

        $categorias = Categoria::orderBy('nombre')
            ->get();

        return view('admin.productos.edit', [
            'producto' => $producto,
            'categorias' => $categorias,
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

                Rule::unique('producto', 'codigo_barra')
                    ->ignore(
                        $producto->id_producto,
                        'id_producto'
                    ),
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
                'exists:categoria,id_categoria',
            ],
        ]);

        $producto->update($datos);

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
        /*
         * Buscamos el producto que el administrador
         * desea activar o desactivar.
         */
        $producto = Producto::findOrFail($id);

        /*
         * Invertimos su estado actual.
         *
         * true  -> false
         * false -> true
         */
        $producto->activo = !$producto->activo;

        /*
         * Guardamos el cambio en la base de datos.
         */
        $producto->save();


        /*
         * Preparamos un mensaje dependiendo
         * del nuevo estado.
         */
        $mensaje = $producto->activo
            ? 'Producto activado correctamente.'
            : 'Producto desactivado correctamente.';


        /*
         * Regresamos al listado administrativo.
         */
        return redirect()
            ->route('admin.productos.index')
            ->with('success', $mensaje);
    }
}