<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Vehicle;
use App\Support\{Auth, View};

/** JSON endpoints (Day 9): stable shape {data, meta}, meaningful status codes, no debug output. */
final class ApiController extends BaseController
{
    public function vehicles(): void
    {
        if (!Auth::check()) View::json(['message' => 'Please log in.'], 401);
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') View::json(['message' => 'GET required.'], 405);
        $q = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($q) > 60) View::json(['message' => 'Search text is too long (max 60).'], 400);
        $rows = (new Vehicle())->search($q);
        View::json(['data' => $rows, 'meta' => ['count' => count($rows)]]);
    }
}
