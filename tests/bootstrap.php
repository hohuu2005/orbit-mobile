<?php

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';

$envFile = $root.'/.env';
$databaseEnv = [];

if (is_file($envFile)) {
    $databaseEnv = Dotenv\Dotenv::createArrayBacked($root)->load();
}

foreach (['DB_HOST', 'DB_PORT', 'DB_USERNAME', 'DB_PASSWORD', 'DB_SOCKET'] as $key) {
    if (array_key_exists($key, $databaseEnv)) {
        putenv($key.'='.$databaseEnv[$key]);
        $_ENV[$key] = $databaseEnv[$key];
        $_SERVER[$key] = $databaseEnv[$key];
    }
}

foreach ([
    'APP_ENV' => 'testing',
    'DB_CONNECTION' => 'mysql',
    'DB_DATABASE' => 'orbit_store_test',
    'DB_URL' => '',
] as $key => $value) {
    putenv($key.'='.$value);
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

if (getenv('DB_CONNECTION') !== 'mysql' || getenv('DB_DATABASE') !== 'orbit_store_test' || getenv('DB_URL') !== '') {
    throw new RuntimeException('Tests must use the MySQL database orbit_store_test.');
}

$socket = getenv('DB_SOCKET') ?: '';
$dsn = $socket !== ''
    ? 'mysql:unix_socket='.$socket.';dbname=orbit_store_test;charset=utf8mb4'
    : 'mysql:host='.(getenv('DB_HOST') ?: '127.0.0.1').';port='.(getenv('DB_PORT') ?: '3306').';dbname=orbit_store_test;charset=utf8mb4';
$pdo = new PDO($dsn, getenv('DB_USERNAME') ?: 'root', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== 'orbit_store_test') {
    throw new RuntimeException('The active database is not orbit_store_test.');
}
