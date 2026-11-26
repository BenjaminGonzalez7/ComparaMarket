<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UsuarioSql;
use Firebase\JWT\JWT;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthSqlController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Inicio de sesión mediante usuarios SQL
    |--------------------------------------------------------------------------
    |
    | Verifica las credenciales almacenadas en SQL
    | y genera un JWT firmado cuando son correctas.
    |
    | No modifica la autenticación MongoDB existente.
    |
    */

    public function login(Request $request): JsonResponse
    {
        // Validar los datos recibidos.
        $datos = $request->validate([
            'correo' => ['required', 'email', 'max:150'],
            'contrasena' => ['required', 'string'],
        ]);

        // Comprobar que existe una clave JWT segura.
        $secreto = config('jwt.secret');

        if (!is_string($secreto) || strlen($secreto) < 64) {
            return response()->json([
                'message' => 'Autenticacion no disponible.',
            ], 503);
        }

        // Buscar el usuario en la base de datos SQL.
        $usuario = UsuarioSql::where(
            'correo',
            strtolower(trim($datos['correo']))
        )->first();

        // Verificar las credenciales sin revelar cuál es incorrecta.
        if (
            !$usuario ||
            !Hash::check(
                $datos['contrasena'],
                $usuario->getAuthPassword()
            )
        ) {
            return response()->json([
                'message' => 'Credenciales incorrectas.',
            ], 401);
        }

        // Configurar el vencimiento del token.
        $ahora = time();
        $duracion = (int) config('jwt.ttl', 900);

        // Datos firmados dentro del JWT.
        $payload = [
            'iss' => config('jwt.issuer'),
            'aud' => config('jwt.audience'),
            'sub' => (string) $usuario->getKey(),
            'iat' => $ahora,
            'nbf' => $ahora,
            'exp' => $ahora + $duracion,
            'jti' => bin2hex(random_bytes(16)),
        ];

        // Firmar el token con la clave configurada.
        $token = JWT::encode(
            $payload,
            $secreto,
            'HS256'
        );

        // Entregar el token al cliente autenticado.
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $duracion,
        ], 200, [
            'Cache-Control' => 'no-store',
            'Pragma' => 'no-cache',
        ]);
    }
}
