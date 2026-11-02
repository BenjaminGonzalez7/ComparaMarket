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
         * El ID recibido desde la URL llega como string.
         * Nuestros _id de MongoDB son enteros.
         */
        $id = (int) $id;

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
            ],

            'valor' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ]);

        /*
         * Buscamos la sucursal activa en MongoDB.
         */
        $sucursal = Sucursal::where('_id', (int) $datos['id_sucursal'])
            ->where('activo', true)
            ->firstOrFail();

        /*
         * Creamos un NUEVO documento en precios.
         *
         * No modificamos el precio anterior.
         * De esta forma mantenemos el historial.
         *
         * La información de la sucursal queda
         * embebida dentro del documento.
         */
        Precio::create([
            'producto_id' => (int) $producto->id,

            'sucursal' => [
                '_id' => (int) $sucursal->id,
                'nombre' => $sucursal->nombre,
                'comuna' => $sucursal->comuna,
            ],

            'usuario_id' => (int) $request->user()->id,

            'valor' => $datos['valor'],

            'fecha_hora' => now('UTC'),
        ]);

        /*
         * Regresamos al detalle del producto.
         */
        return redirect()
            ->route('productos.show', $producto->id)
            ->with(
                'success',
                'Precio registrado correctamente.'
            );
    }
}