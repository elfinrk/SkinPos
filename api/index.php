<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

define('LARAVEL_START', microtime(true));

// On Vercel serverless, force writable /tmp paths and safe cookie/array drivers
$isVercel = (bool) ($_ENV['VERCEL'] ?? $_SERVER['VERCEL'] ?? getenv('VERCEL'));

if ($isVercel) {
    $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['VERCEL_URL'] ?? 'skin-pos.vercel.app';
    $vercelOverrides = [
        'APP_URL' => 'https://'.$host,
        'APP_CONFIG_CACHE' => '/tmp/config.php',
        'APP_EVENTS_CACHE' => '/tmp/events.php',
        'APP_PACKAGES_CACHE' => '/tmp/packages.php',
        'APP_ROUTES_CACHE' => '/tmp/routes.php',
        'APP_SERVICES_CACHE' => '/tmp/services.php',
        'VIEW_COMPILED_PATH' => '/tmp/views',
        'SESSION_DRIVER' => 'cookie',
        'CACHE_STORE' => 'array',
        'LOG_CHANNEL' => 'stderr',
        'SANCTUM_STATEFUL_DOMAINS' => implode(',', array_unique(array_filter([
            'localhost',
            'localhost:3000',
            '127.0.0.1',
            '127.0.0.1:8000',
            $host,
            'skin-pos.vercel.app',
        ]))),
    ];

    $dbHost = $_ENV['DB_HOST'] ?? $_SERVER['DB_HOST'] ?? getenv('DB_HOST') ?: '';
    if ($dbHost === '' || $dbHost === '127.0.0.1' || $dbHost === 'localhost') {
        $vercelOverrides['DB_CONNECTION'] = 'sqlite';
        $vercelOverrides['DB_DATABASE'] = '/tmp/database.sqlite';
    }

    foreach ($vercelOverrides as $key => $val) {
        $_ENV[$key] = $val;
        $_SERVER[$key] = $val;
        putenv("{$key}={$val}");
    }

    // Prevent Symfony Request from stripping `/api` base path when invoked via `/api/index.php`
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}

$viewPath = $_ENV['VIEW_COMPILED_PATH'] ?? $_SERVER['VIEW_COMPILED_PATH'] ?? getenv('VIEW_COMPILED_PATH');
if ($viewPath && ! is_dir($viewPath)) {
    mkdir($viewPath, 0755, true);
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Auto-initialize ephemeral SQLite DB on Vercel when DB_CONNECTION=sqlite (for QA/QC without external DB)
$dbConnection = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION');
$dbPath = $_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/database.sqlite';

if ($dbConnection === 'sqlite' && $dbPath !== ':memory:') {
    $dir = dirname($dbPath);
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $needsFile = ! file_exists($dbPath) || filesize($dbPath) === 0;
    if ($needsFile) {
        touch($dbPath);
    }

    // Boot console kernel once to inspect schema and auto-migrate/seed if empty or incomplete
    $console = $app->make(Kernel::class);
    $console->bootstrap();

    $hasUsers = false;
    try {
        $hasUsers = Schema::hasTable('users') && DB::table('users')->count() > 0;
    } catch (Throwable $e) {
        $hasUsers = false;
    }

    if ($needsFile || ! $hasUsers) {
        try {
            $console->call('migrate', ['--force' => true]);
            $console->call('db:seed', ['--force' => true]);
        } catch (Throwable $e) {
            error_log('SKINPOS_BOOT_ERR: '.substr($e->getMessage(), 0, 500).' @ '.basename($e->getFile()).':'.$e->getLine());
            throw $e;
        }
    }
}

$app->handleRequest(Request::capture());
