<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use App\Services\CadenasSupermercado;
use App\Services\IdentificadoresCatalogo;
use App\Services\ListadoCatalogo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SucursalController extends Controller
{
    public function __construct(private IdentificadoresCatalogo $identificadores) {}

    private function buscarSucursal(Request $request, string $id): Sucursal
    {
        return $this->identificadores->buscar(new Sucursal, $id, $request->query('tipo_id'));
    }

    public function show(Request $request, string $id)
    {
        return response()->json(['data' => $this->datosApi($this->buscarSucursal($request, $id))]);
    }

    public function destroy(Request $request, string $id)
    {
        $sucursal = $this->buscarSucursal($request, $id);
        $this->establecerEstado($sucursal, false);

        return response()->noContent();
    }

    private function datosApi(Sucursal $sucursal): array
    {
        return IdentificadoresCatalogo::parametrosRuta($sucursal) + $sucursal->only([
            'nombre', 'direccion', 'comuna', 'cadena', 'activo',
        ]);
    }

    private function establecerEstado(Sucursal $sucursal, bool $activo): void
    {
        Sucursal::whereRaw(['_id' => IdentificadoresCatalogo::original($sucursal)])->update(['activo' => $activo]);
    }

    /*
    |--------------------------------------------------------------------------
    | Listado administrativo de sucursales
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $filtros = ListadoCatalogo::filtros($request, admin: true);
        $sucursales = ListadoCatalogo::consultar(
            Sucursal::query(), ['nombre', 'cadena.nombre', 'cadena', 'direccion', 'comuna'], $filtros, admin: true,
        )->paginate(ListadoCatalogo::POR_PAGINA)->appends($filtros);

        return view('admin.sucursales.index', [
            'sucursales' => $sucursales,
            'filtros' => $filtros,
            'total' => Sucursal::count(),
            'activas' => Sucursal::where('activo', true)->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Formulario de creación
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.sucursales.create', [
            'cadenas' => CadenasSupermercado::OPCIONES,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Guardar nueva sucursal
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
            ],
            'direccion' => [
                'required',
                'string',
                'max:255',
            ],
            'comuna' => [
                'required',
                'string',
                'max:100',
            ],
            'cadena_id' => [
                'required',
                'integer',
                Rule::in(array_keys(CadenasSupermercado::OPCIONES)),
            ],
        ]);

        /*
         * Convertir el identificador seleccionado
         * en un subdocumento embebido.
         */
        $cadenaId = (int) $datos['cadena_id'];
        unset($datos['cadena_id']);

        $datos['cadena'] = CadenasSupermercado::documento($cadenaId);

        $datos['_id'] = $this->identificadores->siguiente('sucursales');
        $datos['activo'] = true;

        $sucursal = Sucursal::create($datos);

        if ($request->routeIs('api.admin.sucursales.*')) {
            $ubicacion = route('api.admin.sucursales.show', IdentificadoresCatalogo::parametrosRuta($sucursal));

            return response()->json(['data' => $this->datosApi($sucursal)], 201, ['Location' => $ubicacion]);
        }

        return redirect()
            ->route('admin.sucursales.index')
            ->with('success', 'Sucursal registrada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | Formulario de edición
    |--------------------------------------------------------------------------
    */
    public function edit(Request $request, string $id)
    {
        $sucursal = $this->buscarSucursal($request, $id);

        return view('admin.sucursales.edit', [
            'sucursal' => $sucursal,
            'cadenas' => CadenasSupermercado::OPCIONES,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Actualizar una sucursal
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, string $id)
    {
        $sucursal = $this->buscarSucursal($request, $id);

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
            ],
            'direccion' => [
                'required',
                'string',
                'max:255',
            ],
            'comuna' => [
                'required',
                'string',
                'max:100',
            ],
            'cadena_id' => [
                'required',
                'integer',
                Rule::in(array_keys(CadenasSupermercado::OPCIONES)),
            ],
        ]);

        $cadenaId = (int) $datos['cadena_id'];
        unset($datos['cadena_id']);

        $datos['cadena'] = CadenasSupermercado::documento($cadenaId);

        Sucursal::whereRaw(['_id' => IdentificadoresCatalogo::original($sucursal)])->update($datos);

        if ($request->routeIs('api.admin.sucursales.*')) {
            return $this->show($request, $id);
        }

        return redirect()
            ->route('admin.sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | Activar o desactivar una sucursal
    |--------------------------------------------------------------------------
    */
    public function cambiarEstado(Request $request, string $id)
    {
        $sucursal = $this->buscarSucursal($request, $id);

        $datos = $request->validate(['activo' => ['required', 'boolean']]);
        $activo = (bool) $datos['activo'];
        $filtros = ListadoCatalogo::filtros($request, admin: true);
        $pagina = $request->validate(['page' => ['sometimes', 'integer', 'min:1']]);

        $this->establecerEstado($sucursal, $activo);

        $mensaje = $activo
            ? 'Sucursal activada correctamente.'
            : 'Sucursal desactivada correctamente.';

        return redirect()
            ->route('admin.sucursales.index', $filtros + $pagina)
            ->with('success', $mensaje);
    }
}
