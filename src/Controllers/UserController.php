<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class UserController extends BaseController
{
    public function index(): void
    {
        Auth::need('admin');
        View::render('users/index', ['title' => 'Users', 'users' => (new User())->all()]);
    }

    public function form(): void
    {
        Auth::need('admin');
        $id = $this->intParam($_GET, 'id');
        $user = (new User())->find($id) ?? $this->notFound();
        $this->show($user, []);
    }

    public function save(): void
    {
        Auth::need('admin');
        Csrf::guard();
        $id = $this->intParam($_POST, 'user_id');
        $model = new User();
        $existing = $model->find($id);
        if (!$existing) { Flash::error('User not found.'); redirect('users'); }

        $isSelf = $id === Auth::id();
        $input = [
            'user_id' => $id,
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            // an admin cannot change their own role (avoids locking everyone out)
            'role' => $isSelf ? $existing['role'] : (string)($_POST['role'] ?? ''),
        ];
        $password = (string)($_POST['password'] ?? '');
        $errors = Validator::userEdit($input + ['password' => $password], $id);
        if ($errors) { $this->show($input, $errors); return; }

        $model->update($id, $input['username'], $input['email'], $input['role'], $password);
        if ($isSelf) $_SESSION['user']['username'] = $input['username'];
        Flash::success('User updated.');
        redirect('users');
    }

    public function delete(): void
    {
        Auth::need('admin');
        Csrf::guard();
        $id = $this->intParam($_POST, 'id');
        if ($id === Auth::id()) { Flash::error('You cannot delete your own account.'); redirect('users'); }
        Flash::set(...((new User())->delete($id) ? ['success', 'User deleted.'] : ['error', 'User not found.']));
        redirect('users');
    }

    private function show(array $input, array $errors): void
    {
        View::render('users/form', [
            'title' => 'Edit user', 'input' => $input, 'errors' => $errors,
            'roles' => User::ROLES, 'isSelf' => (int)$input['user_id'] === Auth::id(),
        ]);
    }
}
