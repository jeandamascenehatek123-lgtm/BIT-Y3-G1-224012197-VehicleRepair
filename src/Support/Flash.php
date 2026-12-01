<?php
declare(strict_types=1);
namespace App\Support;

final class Flash
{
    public static function set(string $type, string $message): void { $_SESSION['flash'] = ['type' => $type, 'message' => $message]; }
    public static function success(string $m): void { self::set('success', $m); }
    public static function error(string $m): void { self::set('error', $m); }
    public static function consume(): ?array
    {
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }
}
