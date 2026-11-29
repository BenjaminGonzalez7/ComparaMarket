<?php

use App\Models\User;
use App\Services\ImagenProducto;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;

function fotoDePrueba(string $extension = 'png', ?string $nombre = null): UploadedFile
{
    $contenido = match ($extension) {
        'png' => 'iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAC0lEQVQImWNgQAYAAA4AAbGa6gYAAAAASUVORK5CYII=',
        'jpeg' => '/9j/4AAQSkZJRgABAQEAYABgAAD//gA+Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBkZWZhdWx0IHF1YWxpdHkK/9sAQwAIBgYHBgUIBwcHCQkICgwUDQwLCwwZEhMPFB0aHx4dGhwcICQuJyAiLCMcHCg3KSwwMTQ0NB8nOT04MjwuMzQy/9sAQwEJCQkMCwwYDQ0YMiEcITIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIy/8AAEQgAAgACAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A+f6KKKAP/9k=',
        'webp' => 'UklGRiQAAABXRUJQVlA4IBgAAAAwAQCdASoCAAIAAUAmJaQAA3AA/v02aAA=',
    };

    return UploadedFile::fake()->createWithContent($nombre ?? 'foto.'.$extension, base64_decode($contenido, strict: true));
}

beforeEach(function () {
    $this->cliente = Mockery::mock(UploadApi::class);
    $this->app->instance(UploadApi::class, $this->cliente);
    config([
        'services.cloudinary.cloud_name' => 'nube-simulada',
        'services.cloudinary.api_key' => 'clave-simulada',
        'services.cloudinary.api_secret' => 'secreto-simulado',
        'services.imagenes_r2.url' => 'https://fotos.example.test',
    ]);

    $this->productos = DB::connection('mongodb')->getCollection('productos');
    $this->categoria = fake()->unique()->numberBetween(1000, 2000000000);
    $this->idProducto = new ObjectId;
    $this->datos = [
        'codigo_barra' => 'FOTO-'.Str::uuid(),
        'nombre' => 'Foto '.Str::uuid(),
        'id_categoria' => $this->categoria,
    ];
    $this->productos->insertOne([
        '_id' => $this->idProducto,
        'codigo_barra' => $this->datos['codigo_barra'],
        'nombre' => 'Producto histórico '.Str::uuid(),
        'categoria' => ['_id' => $this->categoria, 'nombre' => 'Categoría de prueba'],
        'activo' => true,
    ]);
    $this->alta = route('admin.productos.store');
    $this->edicion = route('admin.productos.update', (string) $this->idProducto);
});

test('el administrador crea el producto y sus vistas sirven la URL HTTPS de Cloudinary', function (string $formato, string $extension) {
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $datos = array_replace($this->datos, ['codigo_barra' => 'NUEVA-'.Str::uuid()]);
    $archivo = fotoDePrueba($formato);
    $this->cliente->shouldReceive('upload')->once()->andReturnUsing(function (string $path, array $opciones) use ($archivo, $extension) {
        expect(file_get_contents($path))->toBe(file_get_contents($archivo->getPathname()))
            ->and($opciones['public_id'])->toMatch('~^productos/[a-f0-9-]{36}$~')
            ->and($opciones['resource_type'])->toBe('image')
            ->and($opciones['type'])->toBe('upload')
            ->and($opciones['overwrite'])->toBeFalse();

        return new ApiResponse([
            'public_id' => $opciones['public_id'], 'resource_type' => 'image',
            'type' => 'upload', 'format' => $extension, 'version' => 1234567890,
            'secure_url' => 'https://url-ignorada.example.test/',
        ], []);
    });

    $this->get(route('admin.productos.create'))->assertOk()->assertSee('multipart/form-data', false);
    $this->post($this->alta, $datos + ['imagen' => $archivo])
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.productos.index'));

    $producto = $this->productos->findOne(['codigo_barra' => $datos['codigo_barra']]);
    $clave = $producto['imagen_clave'];
    expect($clave)->toMatch('~^cloudinary:v1234567890/productos/[a-f0-9-]{36}\.'.preg_quote($extension, '~').'$~');
    $url = 'https://res.cloudinary.com/nube-simulada/image/upload/'.substr($clave, strlen('cloudinary:'));

    $this->get(route('productos.index', ['buscar' => $datos['nombre']]))
        ->assertOk()->assertSee($url, false)->assertSee('loading="lazy"', false);
    $this->get(route('dashboard', ['buscar' => $datos['nombre']]))
        ->assertOk()->assertSee($url, false);
    $this->get(route('productos.show', $producto['_id']))
        ->assertOk()->assertSee($url, false)->assertSee('loading="eager"', false)
        ->assertDontSee('url-ignorada.example.test')->assertDontSee('secreto-simulado');
})->with([['png', 'png'], ['jpeg', 'jpg'], ['webp', 'webp']]);

test('los invitados y usuarios normales no pueden usar el cliente Cloudinary', function () {
    $this->cliente->shouldNotReceive('upload');
    $datos = array_replace($this->datos, ['codigo_barra' => 'DENEGADA-'.Str::uuid()]);
    $this->post($this->alta, $datos + ['imagen' => fotoDePrueba()])->assertRedirect(route('login'));
    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])->assertRedirect(route('login'));
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'usuario']]));
    $this->post($this->alta, $datos + ['imagen' => fotoDePrueba()])->assertForbidden();
    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])->assertForbidden();

    expect($this->productos->countDocuments(['codigo_barra' => $datos['codigo_barra']]))->toBe(0)
        ->and(isset($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave']))->toBeFalse();
});

test('el formulario rechaza archivos falsos, extensiones incompatibles, SVG y exceso de tamaño', function () {
    $this->cliente->shouldNotReceive('upload');
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $png = fotoDePrueba();
    $invalidos = [
        UploadedFile::fake()->createWithContent('falso.png', 'contenido de texto'),
        fotoDePrueba('png', 'incorrecto.jpg'),
        UploadedFile::fake()->createWithContent('vector.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
        UploadedFile::fake()->createWithContent('grande.png', file_get_contents($png->getPathname()).str_repeat('0', 2097152)),
    ];

    foreach ($invalidos as $archivo) {
        $this->put($this->edicion, $this->datos + ['imagen' => $archivo])
            ->assertRedirect()->assertSessionHasErrors('imagen');
    }

    expect(isset($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave']))->toBeFalse();
});

test('editar sin archivo conserva la clave y reemplazar no elimina la foto anterior', function () {
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $anterior = 'productos/'.Str::uuid().'.png';
    $this->productos->updateOne(['_id' => $this->idProducto], ['$set' => ['imagen_clave' => $anterior]]);
    $this->cliente->shouldReceive('upload')->once()->andReturnUsing(fn ($path, $opciones) => new ApiResponse([
        'public_id' => $opciones['public_id'], 'resource_type' => 'image', 'type' => 'upload',
        'version' => 1234567890, 'format' => 'webp',
    ], []));
    $this->cliente->shouldNotReceive('destroy');

    $this->get(route('admin.productos.edit', (string) $this->idProducto))->assertOk()->assertSee('multipart/form-data', false);
    $this->put($this->edicion, $this->datos + ['imagen_clave' => 'ignorada'])->assertSessionHasNoErrors();
    expect($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave'])->toBe($anterior);

    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba('webp')])->assertSessionHasNoErrors();
    $nueva = $this->productos->findOne(['_id' => $this->idProducto])['imagen_clave'];
    expect($nueva)->toStartWith('cloudinary:v1234567890/productos/')->toEndWith('.webp');
});

test('una subida fallida o inesperada mantiene la referencia y el alta no guarda el producto', function () {
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $anterior = 'cloudinary:v1234567890/productos/'.Str::uuid().'.png';
    $this->productos->updateOne(['_id' => $this->idProducto], ['$set' => ['imagen_clave' => $anterior]]);
    $this->cliente->shouldReceive('upload')->once()->andThrow(new RuntimeException('Error simulado'));
    $this->cliente->shouldReceive('upload')->once()->andReturn(new ApiResponse(['public_id' => 'inesperado'], []));

    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])
        ->assertSessionHasErrors(['imagen' => 'No se pudo guardar la imagen. Intenta nuevamente.']);
    $datos = array_replace($this->datos, ['codigo_barra' => 'FALLIDA-'.Str::uuid()]);
    $this->post($this->alta, $datos + ['imagen' => fotoDePrueba()])->assertSessionHasErrors('imagen');

    expect($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave'])->toBe($anterior)
        ->and($this->productos->countDocuments(['codigo_barra' => $datos['codigo_barra']]))->toBe(0);
});

test('los productos históricos conservan el icono o la foto de R2 cuando hay URL pública', function () {
    $this->cliente->shouldNotReceive('upload');
    $ruta = route('productos.show', (string) $this->idProducto);
    $this->get($ruta)->assertOk()->assertSee('class="pd-product-icon"', false)
        ->assertSee('M6 8h12l1 12H5L6 8Z', false)->assertDontSee('res.cloudinary.com', false);

    $clave = 'productos/'.Str::uuid().'.png';
    $this->productos->updateOne(['_id' => $this->idProducto], ['$set' => ['imagen_clave' => $clave]]);
    $this->get($ruta)->assertOk()->assertSee('https://fotos.example.test/'.$clave, false);
    config(['services.imagenes_r2.url' => 'https://simulado.r2.cloudflarestorage.com']);
    $this->get($ruta)->assertOk()->assertSee('M6 8h12l1 12H5L6 8Z', false)
        ->assertDontSee('simulado.r2.cloudflarestorage.com', false);
    expect(ImagenProducto::url('cloudinary:v4/productos/../privado.jpg'))->toBeNull();
});

test('la falta de credenciales impide instanciar el cliente de subida', function () {
    config(['services.cloudinary.api_secret' => null]);
    $this->cliente->shouldNotReceive('upload');
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])->assertSessionHasErrors('imagen');

    expect(isset($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave']))->toBeFalse();
});

test('el SDK firma la solicitud al entorno configurado usando un transporte simulado', function () {
    $this->app->forgetInstance(UploadApi::class);
    $sdk = $this->app->make(UploadApi::class);
    $transporte = Mockery::mock(ClientInterface::class);
    $transporte->shouldReceive('sendRequest')->once()->andReturnUsing(function (RequestInterface $peticion) {
        expect($peticion->getMethod())->toBe('POST')
            ->and((string) $peticion->getUri())->toBe('https://api.cloudinary.com/v1_1/nube-simulada/image/upload');
        $cuerpo = (string) $peticion->getBody();
        expect($cuerpo)->toContain('name="signature"', 'name="api_key"')
            ->not->toContain('secreto-simulado');
        preg_match('~name="public_id"[^\r\n]*\r\n(?:[^\r\n]+\r\n)*\r\n(productos/[a-f0-9-]{36})\r\n~', $cuerpo, $id);

        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'public_id' => $id[1], 'resource_type' => 'image', 'type' => 'upload',
            'format' => 'png', 'version' => 1234567890,
        ], JSON_THROW_ON_ERROR));
    });
    $this->app->instance(UploadApi::class, $sdk->setHttpClient($transporte));

    expect(ImagenProducto::subir(fotoDePrueba()))->toStartWith('cloudinary:v1234567890/productos/');
});
