<?php
// Environment-specific values come from environment variables or config/config.local.php (git-ignored).
$local = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];
return array_replace_recursive([
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'vehicle_repair',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],
    'debug' => getenv('APP_DEBUG') === '1',   // never "1" in production
    'log_file' => __DIR__ . '/../storage/logs/app.log',
], $local);
