<?php

namespace App\Services;

use Aws\CommandInterface;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use League\Flysystem\FilesystemException;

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
        $mime = $archivo->getMimeType();
        $nombre = Str::uuid().'.'.self::FORMATOS[$mime];
        $opciones = [
            'ContentType' => $mime,
            // R2 controla el acceso desde el bucket y no mediante ACL por objeto.
            'before_upload' => static function (CommandInterface $comando): void {
                unset($comando['ACL']);
            },
        ];

        // Una configuración incompleta debe fallar antes de inicializar el cliente S3.
        foreach (['key', 'secret', 'bucket', 'endpoint'] as $campo) {
            if (! filled(config('filesystems.disks.r2.'.$campo))) {
                throw self::errorSubida();
            }
        }

        try {
            $clave = Storage::disk('r2')->putFileAs('productos', $archivo, $nombre, $opciones);
        } catch (FilesystemException|InvalidArgumentException) {
            throw self::errorSubida();
        }

        if ($clave === false) {
            throw self::errorSubida();
        }

        return $clave;
    }

    public static function url(mixed $clave): ?string
    {
        if (! is_string($clave) || ! preg_match('/\Aproductos\/[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}\.(?:jpg|png|webp)\z/', $clave)) {
            return null;
        }

        $base = config('filesystems.disks.r2.url');
        if (! is_string($base) || filter_var($base, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $partes = parse_url($base);
        $host = strtolower(rtrim($partes['host'] ?? '', '.'));
        $endpoint = parse_url((string) config('filesystems.disks.r2.endpoint'), PHP_URL_HOST);
        if (($partes['scheme'] ?? null) !== 'https' || $host === '' || isset($partes['user']) || isset($partes['pass'])
            || isset($partes['query']) || isset($partes['fragment']) || $host === strtolower(rtrim((string) $endpoint, '.'))
            || $host === 'r2.cloudflarestorage.com' || str_ends_with($host, '.r2.cloudflarestorage.com')) {
            return null;
        }

        return rtrim($base, '/').'/'.$clave;
    }

    private static function errorSubida(): ValidationException
    {
        return ValidationException::withMessages([
            'imagen' => 'No se pudo guardar la imagen. Intenta nuevamente.',
        ]);
    }
}
