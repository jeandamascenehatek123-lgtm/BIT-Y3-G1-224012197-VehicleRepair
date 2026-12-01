<?php
declare(strict_types=1);
namespace App\Support;

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf" value="' . e(self::token()) . '">';
    }

    public static function valid(): bool
    {
        $sent = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return is_string($sent) && hash_equals($_SESSION['csrf'] ?? '', $sent);
    }

    /** Every state change calls this first: POST only + valid token. */
    public static function guard(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); exit('POST required'); }
        if (!self::valid()) { http_response_code(403); exit('Forbidden'); }
    }
}
