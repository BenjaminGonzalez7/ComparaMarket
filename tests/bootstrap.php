<?php

use Composer\Semver\Semver;

require dirname(__DIR__).'/vendor/autoload.php';

$run = getenv('COMPARAMARKET_TEST_RUN') ?: '';
$port = getenv('COMPARAMARKET_TEST_PORT') ?: '';
$nonce = preg_match('/^comparamarket-test-([a-f0-9]{32})$/D', basename($run), $matches)
    ? $matches[1]
    : '';

if ($nonce === '' || ! ctype_digit($port) || (int) $port < 1024 || (int) $port > 65535) {
    throw new RuntimeException('Entorno de pruebas sin verificar. Usa tests/run-isolated.ps1.');
}

$uri = "mongodb://127.0.0.1:{$port}/?directConnection=true&serverSelectionTimeoutMS=500";
$database = 'cmp_test_'.$nonce;
$storage = realpath($run.'/data');

if ($storage === false || getenv('MONGODB_URI') !== $uri || getenv('MONGODB_DATABASE') !== $database) {
    throw new RuntimeException('Conexión MongoDB de pruebas rechazada. Se requiere la instancia temporal local.');
}

$mongoVersion = phpversion('mongodb');
if ($mongoVersion === false || ! extension_loaded('pdo_sqlite')) {
    throw new RuntimeException('PHP debe cargar mongodb y pdo_sqlite para ejecutar la suite.');
}

$lock = json_decode(file_get_contents(dirname(__DIR__).'/composer.lock'), true, flags: JSON_THROW_ON_ERROR);
foreach ([$lock['platform'], ...array_column($lock['packages'], 'require'), ...array_column($lock['packages-dev'], 'require')] as $requirements) {
    if ((isset($requirements['php']) && ! Semver::satisfies(PHP_VERSION, $requirements['php']))
        || (isset($requirements['ext-mongodb']) && ! Semver::satisfies($mongoVersion, $requirements['ext-mongodb']))) {
        throw new RuntimeException('La versión de PHP o de mongodb es incompatible con composer.lock.');
    }
}

try {
    $manager = new MongoDB\Driver\Manager($uri);
    $options = $manager->executeCommand('admin', new MongoDB\Driver\Command(['getCmdLineOpts' => 1]))->toArray()[0];
    $serverStorage = realpath($options->parsed->storage->dbPath ?? '');
} catch (MongoDB\Driver\Exception\Exception) {
    throw new RuntimeException('No se pudo verificar la instancia temporal de MongoDB.');
}

if ($serverStorage !== $storage || ($options->parsed->net->bindIp ?? null) !== '127.0.0.1'
    || (int) ($options->parsed->net->port ?? 0) !== (int) $port
    || ($options->parsed->replication->replSet ?? $options->parsed->replication->replSetName ?? null) !== 'cm-test-'.$nonce) {
    throw new RuntimeException('MongoDB no pertenece a la instancia temporal de esta ejecución.');
}

$setName = 'cm-test-'.$nonce;
$hello = new MongoDB\Driver\Command(['hello' => 1]);

try {
    $manager->executeCommand('admin', new MongoDB\Driver\Command([
        'replSetInitiate' => [
            '_id' => $setName,
            'members' => [['_id' => 0, 'host' => "127.0.0.1:{$port}"]],
        ],
    ]));
} catch (MongoDB\Driver\Exception\CommandException $e) {
    if ($e->getCode() !== 23) {
        throw $e;
    }
}

for ($attempt = 0; $attempt < 80; $attempt++) {
    $status = $manager->executeCommand('admin', $hello)->toArray()[0];
    if (($status->setName ?? null) === $setName && ($status->isWritablePrimary ?? false)) {
        break;
    }

    usleep(250_000);
}

if ($attempt === 80) {
    throw new RuntimeException('El replica set temporal no eligió un nodo primario.');
}

if (! is_file(dirname(__DIR__).'/.env.testing')) {
    throw new RuntimeException('Falta .env.testing. La suite se detuvo para evitar cargar .env.');
}

$environment = [
    'APP_ENV' => 'testing',
    'APP_CONFIG_CACHE' => $run.'/config.php',
    'APP_ROUTES_CACHE' => $run.'/routes.php',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_URL' => 'http://127.0.0.1',
    'AUTH_GUARD' => 'web',
    'AUTH_PASSWORD_BROKER' => 'users',
    'AUTH_MODEL' => App\Models\User::class,
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'SQL_AUTH_CONNECTION' => 'sqlite',
    'SQL_AUTH_DATABASE_URL' => '',
    'MONGODB_URI' => $uri,
    'MONGODB_DATABASE' => $database,
    'MAIL_MAILER' => 'array',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'JWT_SECRET' => bin2hex(random_bytes(32)),
];

if (is_file($environment['APP_CONFIG_CACHE']) || is_file($environment['APP_ROUTES_CACHE'])) {
    throw new RuntimeException('Se encontró una caché de Laravel en el directorio de pruebas.');
}

foreach ($environment as $name => $value) {
    putenv($name.'='.$value);
    $_ENV[$name] = $_SERVER[$name] = $value;
}
