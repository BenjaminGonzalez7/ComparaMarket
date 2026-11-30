<?php

namespace App\Http\Middleware;

use App\Models\UsuarioSql;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarJwtSql
{
    /**
     * Verificar JWT y comprobar el usuario en SQL.
     */
    public function handle(Request $request, Closure $next, ?string $rolRequerido = null): Response
    {
        // Obtener la clave privada configurada.
        $secreto = config('jwt.secret');

        if (!is_string($secreto) || strlen($secreto) < 64) {
            return response()->json([
                'message' => 'Autenticacion no disponible.',
            ], 503);
        }

        // Obtener el token del encabezado Authorization.
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'message' => 'Token de autenticacion requerido.',
            ], 401);
        }

        try {
            // Verificar firma y restricciones temporales del JWT.
            $datos = JWT::decode(
                $token,
                new Key($secreto, 'HS256')
            );
        } catch (\UnexpectedValueException | \DomainException $e) {
            return response()->json([
                'message' => 'Token invalido o expirado.',
            ], 401);
        }

        // Comprobar los campos obligatorios del token.
        if (
            !isset(
                $datos->iss,
                $datos->aud,
                $datos->sub,
                $datos->iat,
                $datos->nbf,
                $datos->exp
            ) ||
            $datos->iss !== config('jwt.issuer') ||
            $datos->aud !== config('jwt.audience') ||
            !is_string($datos->sub) ||
            !preg_match('/^[1-9][0-9]{0,18}$/', $datos->sub) ||
            !is_int($datos->iat) ||
            !is_int($datos->nbf) ||
            !is_int($datos->exp)
        ) {
            return response()->json([
                'message' => 'Datos del token invalidos.',
            ], 401);
        }

        // Consultar al usuario en la base de datos SQL.
        $usuario = UsuarioSql::with('rol')->find($datos->sub);

        if (!$usuario) {
            return response()->json([
                'message' => 'Usuario no autorizado.',
            ], 401);
        }

        // Comprobar que tenga un rol SQL asociado.
        if (!$usuario->rol) {
            return response()->json([
                'message' => 'Usuario sin rol autorizado.',
            ], 403);
        }

        if ($rolRequerido !== null && $usuario->rol->nombre !== $rolRequerido) {
            return response()->json(['message' => 'No tienes permisos para esta operación.'], 403);
        }

        // Compartir el usuario SQL con la ruta protegida.
        $request->attributes->set('usuario_sql', $usuario);

        // Permitir continuar la solicitud.
        return $next($request);
    }
}
