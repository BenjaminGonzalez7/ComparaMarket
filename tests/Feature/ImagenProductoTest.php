<?php

use App\Models\Producto;
use App\Models\User;
use App\Services\ImagenProducto;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\UnableToWriteFile;
use MongoDB\BSON\ObjectId;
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
    $this->r2 = Storage::fake('r2');
    config([
        'filesystems.disks.r2.key' => 'clave-simulada',
        'filesystems.disks.r2.secret' => 'secreto-simulado',
        'filesystems.disks.r2.bucket' => 'fotos-prueba',
        'filesystems.disks.r2.endpoint' => 'https://simulado.r2.cloudflarestorage.com',
        'filesystems.disks.r2.url' => 'https://fotos.example.test',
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

test('el administrador crea un producto con una foto y el catálogo sirve la URL pública', function (string $formato, string $extension) {
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $datos = array_replace($this->datos, ['codigo_barra' => 'NUEVA-'.Str::uuid()]);
    $archivo = fotoDePrueba($formato);
    $this->get(route('admin.productos.create'))->assertOk()->assertSee('multipart/form-data', false);
    $this->post($this->alta, $datos + ['imagen' => $archivo])
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.productos.index'));

    $producto = $this->productos->findOne(['codigo_barra' => $datos['codigo_barra']]);
    $clave = $producto['imagen_clave'];
    expect($clave)->toMatch('/^productos\/[a-f0-9-]{36}\.'.preg_quote($extension, '/').'$/');
    $this->r2->assertExists($clave);
    expect($this->r2->get($clave))->toBe(file_get_contents($archivo->getPathname()));
    $url = 'https://fotos.example.test/'.$clave;

    $this->get(route('productos.index', ['buscar' => $datos['nombre']]))
        ->assertOk()->assertSee($url, false)->assertSee('loading="lazy"', false);
    $this->get(route('dashboard', ['buscar' => $datos['nombre']]))
        ->assertOk()->assertSee($url, false);
    $this->get(route('productos.show', $producto['_id']))
        ->assertOk()->assertSee($url, false)->assertSee('loading="eager"', false)
        ->assertDontSee('simulado.r2.cloudflarestorage.com');
})->with([['png', 'png'], ['jpeg', 'jpg'], ['webp', 'webp']]);

test('los invitados y usuarios normales no pueden subir archivos', function () {
    $datos = array_replace($this->datos, ['codigo_barra' => 'DENEGADA-'.Str::uuid()]);
    $this->post($this->alta, $datos + ['imagen' => fotoDePrueba()])->assertRedirect(route('login'));
    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])->assertRedirect(route('login'));
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'usuario']]));
    $this->post($this->alta, $datos + ['imagen' => fotoDePrueba()])->assertForbidden();
    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])->assertForbidden();

    expect($this->r2->allFiles())->toBe([])
        ->and($this->productos->countDocuments(['codigo_barra' => $datos['codigo_barra']]))->toBe(0)
        ->and(isset($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave']))->toBeFalse();
});

test('el formulario rechaza archivos falsos, extensiones incompatibles, SVG y exceso de tamaño', function () {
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

    expect($this->r2->allFiles())->toBe([])
        ->and(isset($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave']))->toBeFalse();
});

test('editar sin archivo conserva la clave y reemplazar conserva el objeto anterior', function () {
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $anterior = 'productos/'.Str::uuid().'.png';
    $this->r2->put($anterior, 'imagen anterior');
    $this->productos->updateOne(['_id' => $this->idProducto], ['$set' => ['imagen_clave' => $anterior]]);

    $this->get(route('admin.productos.edit', (string) $this->idProducto))->assertOk()->assertSee('multipart/form-data', false);
    $this->put($this->edicion, $this->datos + ['imagen_clave' => 'ignorada'])->assertSessionHasNoErrors();
    expect($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave'])->toBe($anterior);

    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba('webp')])->assertSessionHasNoErrors();
    $nueva = $this->productos->findOne(['_id' => $this->idProducto])['imagen_clave'];
    expect($nueva)->not->toBe($anterior);
    $this->r2->assertExists([$anterior, $nueva]);
});

test('un error de almacenamiento conserva la referencia y no crea un producto incompleto', function () {
    $this->actingAs(User::factory()->make(['rol' => ['nombre' => 'administrador']]));
    $anterior = 'productos/'.Str::uuid().'.png';
    $this->r2->put($anterior, 'imagen anterior');
    $this->productos->updateOne(['_id' => $this->idProducto], ['$set' => ['imagen_clave' => $anterior]]);
    $disco = Mockery::mock(FilesystemAdapter::class);
    $disco->shouldReceive('putFileAs')->once()->andThrow(UnableToWriteFile::atLocation('simulada', 'Error simulado'));
    $disco->shouldReceive('putFileAs')->once()->andReturn(false);
    Storage::set('r2', $disco);

    $this->put($this->edicion, $this->datos + ['imagen' => fotoDePrueba()])
        ->assertSessionHasErrors(['imagen' => 'No se pudo guardar la imagen. Intenta nuevamente.']);
    $datos = array_replace($this->datos, ['codigo_barra' => 'FALLIDA-'.Str::uuid()]);
    $this->post($this->alta, $datos + ['imagen' => fotoDePrueba()])->assertSessionHasErrors('imagen');

    expect($this->productos->findOne(['_id' => $this->idProducto])['imagen_clave'])->toBe($anterior)
        ->and($this->productos->countDocuments(['codigo_barra' => $datos['codigo_barra']]))->toBe(0);
    $this->r2->assertExists($anterior);
});

test('los productos históricos conservan el icono y la URL nunca cae al endpoint S3', function () {
    $this->get(route('productos.show', (string) $this->idProducto))
        ->assertOk()->assertSee('class="pd-product-icon"', false)
        ->assertSee('M6 8h12l1 12H5L6 8Z', false)->assertDontSee('https://fotos.example.test', false);

    $clave = 'productos/'.Str::uuid().'.png';
    expect(ImagenProducto::url('productos/../privado.jpg'))->toBeNull();
    config(['filesystems.disks.r2.url' => 'https://simulado.r2.cloudflarestorage.com']);
    expect(ImagenProducto::url($clave))->toBeNull();
    config(['filesystems.disks.r2.url' => null]);
    expect(ImagenProducto::url($clave))->toBeNull();
});

test('el adaptador S3 genera una subida sin ACL y con el MIME correcto sin abrir una conexión', function () {
    $peticion = null;
    config(['filesystems.disks.r2.http_handler' => function (RequestInterface $request) use (&$peticion) {
        $peticion = $request;

        return Create::promiseFor(new Response(200));
    }]);
    Storage::forgetDisk('r2');

    $clave = ImagenProducto::subir(fotoDePrueba());

    expect($peticion->getMethod())->toBe('PUT')
        ->and($peticion->getUri()->getPath())->toBe('/fotos-prueba/'.$clave)
        ->and($peticion->getHeaderLine('Content-Type'))->toBe('image/png')
        ->and($peticion->hasHeader('x-amz-acl'))->toBeFalse();
});
