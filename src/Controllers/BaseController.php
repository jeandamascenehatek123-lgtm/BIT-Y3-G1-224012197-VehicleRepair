<?php
declare(strict_types=1);
namespace App\Controllers;

abstract class BaseController
{
    /** Positive integer from GET/POST, or 0 when missing/invalid. */
    protected function intParam(array $src, string $key): int
    {
        $v = filter_var($src[$key] ?? 0, FILTER_VALIDATE_INT);
        return ($v !== false && $v > 0) ? $v : 0;
    }

    protected function notFound(): void
    {
        http_response_code(404);
        \App\Support\View::render('errors/404', ['title' => 'Not found']);
        exit;
    }
}
