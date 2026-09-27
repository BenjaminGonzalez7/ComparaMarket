<?php

namespace App\Http\Controllers;

use App\Models\Precio;
use App\Models\Producto;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class PrecioController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Registrar un nuevo precio
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, $id)
    {
        /*
         * Verificamos que el producto exista
         * y se encuentre activo.
         */
        $producto = Producto::where('activo', true)
            ->findOrFail($id);


        /*
         * Validamos los datos enviados desde
         * el formulario.
         */
        $datos = $request->validate([

            'id_sucursal' => [
                'required',
                'integer',
                'exists:sucursal,id_sucursal',
            ],

            'valor' => [
                'required',
                'numeric',
                'gt:0',
            ],

        ]);


        /*
         * Además de existir, la sucursal
         * seleccionada debe encontrarse activa.
         */
        Sucursal::where('id_sucursal', $datos['id_sucursal'])
            ->where('activo', true)
            ->firstOrFail();


        /*
         * Creamos un NUEVO registro en precio.
         *
         * No hacemos UPDATE sobre un precio anterior.
         * Esto permite conservar el historial.
         *
         * fecha_hora no se envía porque MySQL
         * utiliza CURRENT_TIMESTAMP automáticamente.
         */
        Precio::create([
            'valor' => $datos['valor'],
            'id_usuario' => $request->user()->id_usuario,
            'id_producto' => $producto->id_producto,
            'id_sucursal' => $datos['id_sucursal'],
        ]);


        /*
         * Después del registro regresamos
         * a la comparación del producto.
         */
        return redirect()
            ->route('productos.show', $producto->id_producto)
            ->with('success', 'Precio registrado correctamente.');
    }
}