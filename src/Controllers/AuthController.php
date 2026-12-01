<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class AuthController extends BaseController
{
    public function login(): void
    {
        if (Auth::check()) redirect('dashboard');
        $errors = []; $input = [];
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            if (!Csrf::valid()) { http_response_code(403); exit('Forbidden'); }
            $input = ['username' => trim($_POST['username'] ?? '')];
            $user = (new User())->findByUsername($input['username']);
            if ($user && password_verify((string)($_POST['password'] ?? ''), $user['password_hash'])) {
                Auth::login($user);
                Flash::success('Welcome back, ' . $user['username'] . '.');
                redirect('dashboard');
            }
            $errors['login'] = 'Invalid username or password.';   // same message for both cases
        }
        View::render('auth/login', ['title' => 'Log in', 'errors' => $errors, 'input' => $input]);
    }

    public function register(): void
    {
        if (Auth::check()) redirect('dashboard');
        $errors = []; $input = [];
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            if (!Csrf::valid()) { http_response_code(403); exit('Forbidden'); }
            $input = ['username' => trim($_POST['username'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
            $errors = Validator::register($_POST);
            if (!$errors) {
                // Public sign-up always creates a "customer"; admins promote users later.
                (new User())->create($input['username'], $input['email'], (string)$_POST['password'], 'customer');
                Flash::success('Account created. You can log in now.');
                redirect('login');
            }
        }
        View::render('auth/register', ['title' => 'Create account', 'errors' => $errors, 'input' => $input]);
    }

    public function logout(): void
    {
        Csrf::guard();
        Auth::logout();
        session_start();
        Flash::success('You have been logged out.');
        redirect('login');
    }
}
