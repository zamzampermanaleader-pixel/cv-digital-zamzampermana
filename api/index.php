<?php

use Illuminate\Http\Request;

$storagePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'laravel-storage';
$cachePath = $storagePath.DIRECTORY_SEPARATOR.'bootstrap-cache';

foreach ([
    'app/private',
    'app/public',
    'bootstrap-cache',
    'framework/cache/data',
    'framework/sessions',
    'framework/views',
    'logs',
] as $directory) {
    $path = $storagePath.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $directory);

    if (! is_dir($path) && ! mkdir($path, 0755, true) && ! is_dir($path)) {
        throw new RuntimeException("Unable to create Laravel runtime directory: {$path}");
    }
}

$runtimeEnvironment = [
    'LOG_CHANNEL' => 'stderr',
    'LARAVEL_STORAGE_PATH' => $storagePath,
];

// Laravel's cache-path normalizer treats drive-letter paths as relative on Windows.
$cacheFilePath = $cachePath;

if (DIRECTORY_SEPARATOR === '\\'
    && strlen($cachePath) > 2
    && $cachePath[1] === ':'
    && ($cachePath[2] === '\\' || $cachePath[2] === '/')) {
    $cacheFilePath = substr($cachePath, 2);
}

foreach ([
    'APP_CONFIG_CACHE' => 'config.php',
    'APP_EVENTS_CACHE' => 'events.php',
    'APP_PACKAGES_CACHE' => 'packages.php',
    'APP_ROUTES_CACHE' => 'routes.php',
    'APP_SERVICES_CACHE' => 'services.php',
] as $name => $filename) {
    $runtimeEnvironment[$name] = $cacheFilePath.DIRECTORY_SEPARATOR.$filename;
}

foreach ($runtimeEnvironment as $name => $value) {
    putenv("{$name}={$value}");
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
}

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($storagePath);
$app->handleRequest(Request::capture());
