<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Serverless (Vercel) : le système de fichiers est en lecture seule sauf /tmp.
// On redirige le dossier storage de Laravel vers /tmp pour les vues compilées,
// le cache et les sessions éventuelles.
$tmpStorage = '/tmp/storage';
foreach ([
    'framework/views',
    'framework/cache/data',
    'framework/sessions',
    'logs',
    'app/public',
] as $dir) {
    if (!is_dir("$tmpStorage/$dir")) {
        @mkdir("$tmpStorage/$dir", 0755, true);
    }
}

require __DIR__ . '/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->useStoragePath($tmpStorage);

$app->handleRequest(Request::capture());
