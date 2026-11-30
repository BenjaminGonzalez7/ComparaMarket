<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\UsuarioSql;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UsuarioSqlController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate(['page' => ['sometimes', 'integer', 'min:1', 'max:2147483647']]);
        $usuarios = $this->usuarios()->orderBy('id_usuario')->paginate(25, ['id_usuario', 'correo']);

        return $this->json($usuarios->toArray());
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validar($request, creando: true);
        try {
            $rol = Rol::firstOrCreate(['nombre' => 'usuario']);
            $usuario = UsuarioSql::create($datos + ['id_rol' => $rol->getKey()]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['correo' => 'El correo ya está registrado.']);
        }

        return $this->json(['data' => $this->datos($usuario)], 201)
            ->header('Location', route('usuarios.show', ['id' => $usuario->getKey()]));
    }

    public function show(string $id): JsonResponse
    {
        return $this->json(['data' => $this->datos($this->buscar($id))]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $usuario = $this->buscar($id);
        $datos = $this->validar($request);
        try {
            $usuario->update($datos);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['correo' => 'El correo ya está registrado.']);
        }

        return $this->json(['data' => $this->datos($usuario)]);
    }

    public function destroy(string $id): Response
    {
        $this->buscar($id)->delete();

        return response()->noContent()->header('Cache-Control', 'no-store');
    }

    private function usuarios(): Builder
    {
        return UsuarioSql::query()->whereHas('rol', fn (Builder $rol) => $rol->where('nombre', 'usuario'));
    }

    private function buscar(string $id): UsuarioSql
    {
        abort_unless(preg_match('/\A[1-9][0-9]{0,9}\z/', $id) && (int) $id <= 2147483647, 404);

        return $this->usuarios()->findOrFail((int) $id);
    }

    private function validar(Request $request, bool $creando = false): array
    {
        $presencia = $creando ? 'required' : 'sometimes';
        $datos = $request->validate([
            'correo' => [$presencia, 'required', 'string', 'email', 'max:150'],
            'contrasena' => [$presencia, 'required', 'string', 'min:12', 'confirmed', static function (string $campo, mixed $valor, Closure $fallar): void {
                if (is_string($valor) && (strlen($valor) > 72 || str_contains($valor, "\0"))) {
                    $fallar('La contraseña admite hasta 72 bytes y no puede contener bytes nulos.');
                }
            }],
            'id_usuario' => ['missing'],
            'id_rol' => ['missing'],
            'rol' => ['missing'],
        ]);

        if ($datos === []) {
            throw ValidationException::withMessages(['datos' => 'Indica el correo o la contraseña que deseas actualizar.']);
        }
        if (isset($datos['correo'])) {
            $datos['correo'] = strtolower(trim($datos['correo']));
        }
        if (isset($datos['contrasena'])) {
            $datos['contrasena'] = Hash::make($datos['contrasena']);
        }

        return $datos;
    }

    private function datos(UsuarioSql $usuario): array
    {
        return $usuario->only(['id_usuario', 'correo']);
    }

    private function json(array $datos, int $estado = 200): JsonResponse
    {
        return response()->json($datos, $estado, ['Cache-Control' => 'no-store']);
    }
}
