<?php
declare(strict_types=1);

if (PHP_VERSION_ID < 80000) {
    exit('This project needs PHP 8.0 or newer. Your PHP version is ' . PHP_VERSION . '.');
}
foreach (['pdo_mysql', 'mbstring'] as $ext) {
    if (!extension_loaded($ext)) exit("PHP extension '$ext' is not enabled. Enable it in php.ini and restart Apache.");
}

// PSR-4 style autoloader: App\Models\Vehicle -> src/Models/Vehicle.php
spl_autoload_register(static function (string $class): void {
    if (strncmp($class, 'App\\', 4) !== 0) return;
    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';

ini_set('display_errors', $GLOBALS['config']['debug'] ? '1' : '0');
error_reporting(E_ALL);

session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function url(string $route, array $params = []): string {
    return 'index.php?' . http_build_query(['route' => $route] + $params);
}

function redirect(string $route, array $params = []): void {
    header('Location: ' . url($route, $params));
    exit;
}

function log_error(Throwable $t): void {
    $dir = dirname($GLOBALS['config']['log_file']);
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $line = sprintf("[%s] %s: %s in %s:%d\n%s\n", date('c'), get_class($t), $t->getMessage(), $t->getFile(), $t->getLine(), $t->getTraceAsString());
    @file_put_contents($GLOBALS['config']['log_file'], $line, FILE_APPEND | LOCK_EX);
}

// Public response is generic; details go to the private log (Day 10).
set_exception_handler(static function (Throwable $t): void {
    log_error($t);
    http_response_code(500);
    $json = str_starts_with($_GET['route'] ?? '', 'api-');
    if ($json) {
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Server error. Please try again later.']);
    } elseif ($GLOBALS['config']['debug']) {
        echo '<pre>' . e((string)$t) . '</pre>';
    } elseif ($t instanceof PDOException) {
        // Generic hint only: no SQL, host or credentials are shown. Details are in the log.
        echo '<h1>Database problem</h1><p>The application cannot use its database. Make sure MySQL is running and that '
           . '<code>database/schema.sql</code> then <code>database/seed.sql</code> were imported (see README). '
           . 'On localhost you can open <code>check.php</code> for a step-by-step diagnosis.</p>';
    } else {
        echo '<h1>Something went wrong</h1><p>Please try again later.</p>';
    }
});
