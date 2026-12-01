<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\{Customer, RepairJob, User, Vehicle};

/** Server-side rules: plain array in, field-keyed error array out. No HTML, no redirects. */
final class Validator
{
    public static function register(array $in): array
    {
        $err = [];
        $u = trim($in['username'] ?? ''); $e = trim($in['email'] ?? '');
        $p = (string)($in['password'] ?? ''); $c = (string)($in['confirm'] ?? '');
        $users = new User();
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) $err['username'] = 'Use 3-30 letters, digits or underscores.';
        elseif ($users->usernameTaken($u)) $err['username'] = 'This username is already taken.';
        if (!filter_var($e, FILTER_VALIDATE_EMAIL) || strlen($e) > 120) $err['email'] = 'Enter a valid email address.';
        elseif ($users->emailTaken($e)) $err['email'] = 'This email is already registered.';
        if (strlen($p) < 8 || !preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) $err['password'] = 'Use at least 8 characters with a letter and a digit.';
        if ($p !== $c) $err['confirm'] = 'Passwords do not match.';
        return $err;
    }

    public static function userEdit(array $in, int $id): array
    {
        $err = [];
        $u = trim($in['username'] ?? ''); $e = trim($in['email'] ?? ''); $p = (string)($in['password'] ?? '');
        $users = new User();
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) $err['username'] = 'Use 3-30 letters, digits or underscores.';
        elseif ($users->usernameTaken($u, $id)) $err['username'] = 'Another user already has this username.';
        if (!filter_var($e, FILTER_VALIDATE_EMAIL) || strlen($e) > 120) $err['email'] = 'Enter a valid email address.';
        elseif ($users->emailTaken($e, $id)) $err['email'] = 'Another user already has this email.';
        if (!in_array($in['role'] ?? '', User::ROLES, true)) $err['role'] = 'Choose a valid role.';
        if ($p !== '' && (strlen($p) < 8 || !preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p))) {
            $err['password'] = 'A new password needs at least 8 characters with a letter and a digit (or leave it empty).';
        }
        return $err;
    }

    public static function customer(array $in, int $excludeId = 0): array
    {
        $err = [];
        $n = trim($in['full_name'] ?? ''); $ph = trim($in['phone'] ?? ''); $e = trim($in['email'] ?? '');
        if (mb_strlen($n) < 2 || mb_strlen($n) > 100) $err['full_name'] = 'Enter the full name (2-100 characters).';
        if (!preg_match('/^\+?[0-9 ]{7,15}$/', $ph)) $err['phone'] = 'Enter a valid phone number, e.g. +250788123456.';
        if (!filter_var($e, FILTER_VALIDATE_EMAIL) || strlen($e) > 120) $err['email'] = 'Enter a valid email address.';
        elseif ((new Customer())->emailTaken($e, $excludeId)) $err['email'] = 'Another customer already uses this email.';
        return $err;
    }

    public static function vehicle(array $in, int $excludeId = 0): array
    {
        $err = [];
        $plate = strtoupper(trim($in['plate_no'] ?? '')); $model = trim($in['model'] ?? '');
        $year = filter_var($in['year'] ?? '', FILTER_VALIDATE_INT);
        $cid = filter_var($in['customer_id'] ?? '', FILTER_VALIDATE_INT);
        if (!preg_match('/^[A-Z0-9 -]{3,15}$/', $plate)) $err['plate_no'] = 'Plate must be 3-15 letters, digits, spaces or dashes.';
        elseif ((new Vehicle())->plateTaken($plate, $excludeId)) $err['plate_no'] = 'This plate number is already registered.';
        if (mb_strlen($model) < 2 || mb_strlen($model) > 60) $err['model'] = 'Enter the model (2-60 characters).';
        if ($year === false || $year < 1950 || $year > (int)date('Y') + 1) $err['year'] = 'Enter a year between 1950 and ' . ((int)date('Y') + 1) . '.';
        if ($cid === false || (new Customer())->find($cid) === null) $err['customer_id'] = 'Choose an existing customer.';
        return $err;
    }

    /** $privileged = admin/mechanic (may set mechanic, cost, status). Customers only book. */
    public static function job(array $in, bool $privileged): array
    {
        $err = [];
        $vid = filter_var($in['vehicle_id'] ?? '', FILTER_VALIDATE_INT);
        $desc = trim($in['description'] ?? '');
        if ($vid === false || (new Vehicle())->find($vid) === null) $err['vehicle_id'] = 'Choose an existing vehicle.';
        if (mb_strlen($desc) < 5 || mb_strlen($desc) > 1000) $err['description'] = 'Describe the problem (5-1000 characters).';
        if ($privileged) {
            $cost = $in['cost'] ?? '';
            if (!is_numeric($cost) || (float)$cost < 0 || (float)$cost > 99999999) $err['cost'] = 'Enter a cost of 0 or more.';
            if (!in_array($in['status'] ?? '', RepairJob::STATUSES, true)) $err['status'] = 'Choose a valid status.';
            $mid = $in['mechanic_id'] ?? '';
            if ($mid !== '') {
                $m = filter_var($mid, FILTER_VALIDATE_INT);
                $user = $m === false ? null : (new User())->find($m);
                if (!$user || !in_array($user['role'], ['mechanic', 'admin'], true)) $err['mechanic_id'] = 'Choose a mechanic from the list.';
            }
        }
        return $err;
    }
}
