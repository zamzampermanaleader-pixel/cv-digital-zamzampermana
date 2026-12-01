<?php

// Pastikan cache/view path mengarah ke /tmp bila diperlukan.
if (! getenv('APP_VIEW_COMPILED_PATH')) {
    putenv('APP_VIEW_COMPILED_PATH=/tmp/views');
    $_ENV['APP_VIEW_COMPILED_PATH'] = '/tmp/views';
    $_SERVER['APP_VIEW_COMPILED_PATH'] = '/tmp/views';
}

require __DIR__.'/../public/index.php';
