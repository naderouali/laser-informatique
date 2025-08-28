<?php
declare(strict_types=1);

// Composer autoload (works after running composer install)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
}

// Simple class autoloader fallback if composer isn't installed yet
spl_autoload_register(function (string $className): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $className, $len) !== 0) {
        return;
    }
    $relativeClass = substr($className, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    try {
        (Dotenv\Dotenv::createImmutable(__DIR__))->safeLoad();
    } catch (Throwable $e) {
        // ignore
    }
}

// Default headers
header('Content-Type: application/json');


