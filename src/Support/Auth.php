<?php
declare(strict_types=1);
namespace App\Support;

final class Auth
{
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function role(): string { return self::user()['role'] ?? ''; }
    public static function id(): int { return (int)(self::user()['user_id'] ?? 0); }
    public static function is(string ...$roles): bool { return in_array(self::role(), $roles, true); }

    public static function login(array $u): void
    {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION['user'] = ['user_id' => (int)$u['user_id'], 'username' => $u['username'], 'role' => $u['role']];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function need(string ...$roles): void
    {
        if (!self::check()) { Flash::error('Please log in first.'); redirect('login'); }
        if ($roles && !self::is(...$roles)) { http_response_code(403); View::render('errors/403', ['title' => 'Forbidden']); exit; }
    }
}
