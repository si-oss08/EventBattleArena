<?php

declare(strict_types=1);
use Illuminate\Contracts\Console\Kernel;

if (($_GET['key'] ?? '') !== 'battlearena-diag-9f3c2a') {
    http_response_code(404);
    exit;
}

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

header('Content-Type: text/plain; charset=utf-8');

$root = dirname(__DIR__);

echo 'PHP: '.PHP_VERSION."\n";
echo 'SAPI: '.PHP_SAPI."\n";
echo 'open_basedir: '.ini_get('open_basedir')."\n";
echo 'sys_temp_dir: '.sys_get_temp_dir()."\n";
echo 'upload_tmp_dir: '.ini_get('upload_tmp_dir')."\n";
echo "\n";

$extensions = [
    'grpc', 'mbstring', 'openssl', 'pdo', 'pdo_sqlite', 'curl',
    'fileinfo', 'dom', 'xml', 'tokenizer', 'ctype', 'json',
    'bcmath', 'intl', 'zip', 'sodium',
];

foreach ($extensions as $extension) {
    echo $extension.': '.(extension_loaded($extension) ? 'yes' : 'NO')."\n";
}

echo "\n";

$paths = [
    '.env',
    'vendor/autoload.php',
    'vendor/composer/autoload_static.php',
    'vendor/composer/autoload_classmap.php',
    'bootstrap/app.php',
    'bootstrap/cache',
    'storage',
    'storage/logs',
    'storage/framework/views',
    'public/build/manifest.json',
    'storage/app/private/firebase/firebase-service-account.json',
];

foreach ($paths as $path) {
    $full = $root.'/'.$path;

    echo $path.': '.(file_exists($full) ? 'exists' : 'MISSING')
        .(is_writable($full) ? ' writable' : ' not-writable')
        .(is_file($full) ? ' size='.filesize($full) : '')
        ."\n";
}

echo "\n";

try {
    require $root.'/vendor/autoload.php';

    echo "autoload: OK\n";

    $app = require $root.'/bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();

    echo "bootstrap: OK\n";
    echo 'environment: '.$app->environment()."\n";
    echo 'debug: '.(config('app.debug') ? 'true' : 'false')."\n";
    echo 'app.key: '.(config('app.key') ? 'set' : 'MISSING')."\n";
    echo 'database.default: '.config('database.default')."\n";
    echo 'firestore.transport: '.config('firebase.projects.'.config('firebase.default').'.firestore.transport')."\n";
} catch (Throwable $exception) {
    echo "bootstrap: FAILED\n";
    echo get_class($exception).': '.$exception->getMessage()."\n";
    echo $exception->getFile().':'.$exception->getLine()."\n\n";
    echo $exception->getTraceAsString()."\n";
}

$log = $root.'/storage/logs/laravel.log';

if (is_file($log)) {
    echo "\n--- laravel.log (last 80 lines) ---\n";
    $lines = file($log, FILE_IGNORE_NEW_LINES);

    if ($lines !== false) {
        echo implode("\n", array_slice($lines, -80))."\n";
    }
}
