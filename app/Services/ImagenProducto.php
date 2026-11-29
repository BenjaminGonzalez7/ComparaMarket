<?php

namespace App\Services;

use Closure;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Exception;

class ImagenProducto
{
    private const FORMATOS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function reglas(): array
    {
        return [
            'bail', 'nullable', 'file', 'max:2048', 'extensions:jpg,jpeg,png,webp',
            function (string $atributo, UploadedFile $archivo, Closure $fallar): void {
                $extension = strtolower($archivo->getClientOriginalExtension());
                $extension = $extension === 'jpeg' ? 'jpg' : $extension;
                $mime = $archivo->getMimeType();
                $imagen = @getimagesize($archivo->getPathname());

                if (($imagen['mime'] ?? null) !== $mime || (self::FORMATOS[$mime] ?? null) !== $extension) {
                    $fallar('Adjunta una imagen JPEG, PNG o WebP cuya extensión coincida con su contenido.');
                }
            },
        ];
    }

    public static function subir(UploadedFile $archivo): string
    {
        if (self::nombreCloud() === null || ! filled(config('services.cloudinary.api_key'))
            || ! filled(config('services.cloudinary.api_secret'))) {
            throw self::errorSubida();
        }

        $id = 'productos/'.Str::uuid();
        $extension = self::FORMATOS[$archivo->getMimeType()];

        try {
            $recurso = app(UploadApi::class)->upload($archivo->getPathname(), [
                'resource_type' => 'image',
                'type' => 'upload',
                'public_id' => $id,
                'overwrite' => false,
            ]);
        } catch (Exception) {
            throw self::errorSubida();
        }

        $version = $recurso['version'] ?? null;
        if (($recurso['public_id'] ?? null) !== $id || ($recurso['resource_type'] ?? null) !== 'image'
            || ($recurso['type'] ?? null) !== 'upload' || ($recurso['format'] ?? null) !== $extension
            || ! is_int($version) || $version <= 0) {
            throw self::errorSubida();
        }

        return "cloudinary:v{$version}/{$id}.{$extension}";
    }

    public static function url(mixed $clave): ?string
    {
        if (! is_string($clave)) {
            return null;
        }

        $patron = 'productos/[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}\.(?:jpg|png|webp)';
        if (preg_match('~\Acloudinary:(v[1-9][0-9]*/'.$patron.')\z~', $clave, $coincidencia)) {
            $cloud = self::nombreCloud();

            return $cloud === null ? null : 'https://res.cloudinary.com/'.$cloud.'/image/upload/'.$coincidencia[1];
        }

        // Las claves sin prefijo pertenecen a R2 y solo se conservan para lectura.
        $base = config('services.imagenes_r2.url');
        if (! preg_match('~\A'.$patron.'\z~', $clave) || ! is_string($base)
            || filter_var($base, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $partes = parse_url($base);
        $host = strtolower(rtrim($partes['host'] ?? '', '.'));
        if (($partes['scheme'] ?? null) !== 'https' || $host === '' || isset($partes['user']) || isset($partes['pass'])
            || isset($partes['query']) || isset($partes['fragment'])
            || $host === 'r2.cloudflarestorage.com' || str_ends_with($host, '.r2.cloudflarestorage.com')) {
            return null;
        }

        return rtrim($base, '/').'/'.$clave;
    }

    private static function nombreCloud(): ?string
    {
        $nombre = config('services.cloudinary.cloud_name');

        return is_string($nombre) && preg_match('/\A[a-zA-Z0-9_-]+\z/', $nombre) ? $nombre : null;
    }

    private static function errorSubida(): ValidationException
    {
        return ValidationException::withMessages([
            'imagen' => 'No se pudo guardar la imagen. Intenta nuevamente.',
        ]);
    }
}
