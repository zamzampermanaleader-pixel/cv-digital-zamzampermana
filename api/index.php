<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

try {
    $stage = 'composer autoload';
    require __DIR__.'/../vendor/autoload.php';

    putenv('LOG_CHANNEL=stderr');
    $_ENV['LOG_CHANNEL'] = 'stderr';
    $_SERVER['LOG_CHANNEL'] = 'stderr';

    $stage = 'Laravel bootstrap';
    $app = require_once __DIR__.'/../bootstrap/app.php';

    $stage = 'temporary storage setup';
    $storagePath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'laravel-storage';

    foreach ([
        'app/private',
        'app/public',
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

    $app->useStoragePath($storagePath);

    $stage = 'Laravel request handling';
    $app->handleRequest(Request::capture());
} catch (Throwable $exception) {
    error_log(sprintf(
        'Laravel Vercel entry point failed during %s: %s: %s',
        $stage ?? 'startup',
        get_class($exception),
        $exception->getMessage()
    ));

    throw $exception;
}
