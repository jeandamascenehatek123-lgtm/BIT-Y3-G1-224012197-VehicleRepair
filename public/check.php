<?php
declare(strict_types=1);
// Local diagnostic page: shows exactly why login fails. Only answers on localhost. Delete before deployment.
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) { http_response_code(404); exit('Not found'); }

$cfg = require __DIR__ . '/../config/config.php';
$db = $cfg['db'];
$rows = [];
$add = function (string $name, bool $ok, string $detail = '', string $fix = '') use (&$rows): void {
    $rows[] = [$name, $ok, $detail, $fix];
};

$add('PHP 8.0 or newer', PHP_VERSION_ID >= 80000, 'Version ' . PHP_VERSION, 'Install a newer XAMPP (PHP 8.0+).');
$add('Extension pdo_mysql', extension_loaded('pdo_mysql'), '', 'In php.ini remove the ";" before extension=pdo_mysql, then restart Apache.');
$add('Extension mbstring', extension_loaded('mbstring'), '', 'In php.ini remove the ";" before extension=mbstring, then restart Apache.');
$logDir = __DIR__ . '/../storage/logs';
$add('storage/logs is writable', is_dir($logDir) && is_writable($logDir), '', 'Create the folder storage/logs and make it writable.');

$pdo = null;
if (extension_loaded('pdo_mysql')) {
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    try {
        new PDO("mysql:host={$db['host']};port={$db['port']};charset=utf8mb4", $db['user'], $db['pass'], $opts);
        $add('MySQL server reachable with the configured user', true, "{$db['user']}@{$db['host']}:{$db['port']}");
    } catch (PDOException $e) {
        $add('MySQL server reachable with the configured user', false, $e->getMessage(),
            'Start MySQL in XAMPP. If the error says "Access denied", put the right password in config/config.local.php. Wrong port? Set DB_PORT.');
    }
    try {
        $pdo = new PDO("mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4", $db['user'], $db['pass'], $opts);
        $add("Database '{$db['name']}' exists", true);
    } catch (PDOException $e) {
        $add("Database '{$db['name']}' exists", false, $e->getMessage(), 'In phpMyAdmin > Import, import database/schema.sql.');
    }
}

if ($pdo) {
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach (['users', 'customers', 'vehicles', 'repair_jobs'] as $t) {
        $add("Table $t exists", in_array($t, $tables, true), '', 'Import database/schema.sql again.');
    }
    if (in_array('users', $tables, true)) {
        $n = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $add('Users exist (demo accounts)', $n > 0, "$n user(s)", 'Import database/seed.sql (after schema.sql), or register a new account.');
        $h = $pdo->query("SELECT password_hash FROM users WHERE username = 'admin'")->fetchColumn();
        $add("Demo login admin / password works", is_string($h) && password_verify('password', $h),
            $h ? '' : "No 'admin' user found", 'Import database/seed.sql.');
    }
}
$allOk = !in_array(false, array_column($rows, 1), true);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup check</title>
<style>body{font:16px/1.5 system-ui,Segoe UI,Arial,sans-serif;max-width:860px;margin:2rem auto;padding:0 1rem}
td,th{border-bottom:1px solid #ccc;padding:.4rem .6rem;text-align:left;vertical-align:top}.ok{color:#1e7a46}.bad{color:#b3261e}code{background:#eee;padding:0 .25rem}</style></head>
<body>
<h1>Setup check</h1>
<p class="<?= $allOk ? 'ok' : 'bad' ?>"><strong><?= $allOk ? 'Everything looks good. Go to the login page.' : 'Fix the failed items from top to bottom, then reload this page.' ?></strong></p>
<table>
<tr><th></th><th>Check</th><th>Details / how to fix</th></tr>
<?php foreach ($rows as [$name, $ok, $detail, $fix]): ?>
<tr><td class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? 'OK' : 'FAIL' ?></td>
    <td><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($detail, ENT_QUOTES, 'UTF-8') ?><?php if (!$ok && $fix !== ''): ?><br><strong>Fix:</strong> <?= htmlspecialchars($fix, ENT_QUOTES, 'UTF-8') ?><?php endif; ?></td></tr>
<?php endforeach; ?>
</table>
<p><a href="index.php">Open the application</a></p>
</body></html>
