<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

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
    $needsBootstrap = ! file_exists($dbPath) || filesize($dbPath) === 0;
    if ($needsBootstrap) {
        $dir = dirname($dbPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        touch($dbPath);

        $console = $app->make(Kernel::class);
        $console->call('migrate', ['--force' => true]);
        $console->call('db:seed', ['--force' => true]);
    }
}

$app->handleRequest(Request::capture());
