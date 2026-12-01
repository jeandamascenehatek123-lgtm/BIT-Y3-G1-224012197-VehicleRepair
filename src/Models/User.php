<?php
declare(strict_types=1);
namespace App\Models;

final class User extends BaseModel
{
    public const ROLES = ['admin', 'mechanic', 'customer'];

    public function findByUsername(string $u): ?array
    {
        $s = $this->db->prepare('SELECT * FROM users WHERE username = :u');
        $s->execute([':u' => $u]);
        return $s->fetch() ?: null;
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }
    public function all(): array
    {
        return $this->db->query('SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id')->fetchAll();
    }
    public function mechanics(): array
    {
        return $this->db->query("SELECT user_id, username FROM users WHERE role IN ('mechanic','admin') ORDER BY username")->fetchAll();
    }
    public function create(string $username, string $email, string $password, string $role = 'customer'): int
    {
        $s = $this->db->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)');
        $s->execute([':u' => $username, ':e' => $email, ':p' => password_hash($password, PASSWORD_DEFAULT), ':r' => $role]);
        return (int)$this->db->lastInsertId();
    }
    /** Edit a user. An empty $password keeps the current password. */
    public function update(int $id, string $username, string $email, string $role, string $password = ''): int
    {
        $sql = 'UPDATE users SET username = :u, email = :e, role = :r'
             . ($password !== '' ? ', password_hash = :p' : '') . ' WHERE user_id = :id';
        $params = [':u' => $username, ':e' => $email, ':r' => $role, ':id' => $id];
        if ($password !== '') $params[':p'] = password_hash($password, PASSWORD_DEFAULT);
        $s = $this->db->prepare($sql);
        $s->execute($params);
        return $s->rowCount();
    }
    public function delete(int $id): int
    {
        $s = $this->db->prepare('DELETE FROM users WHERE user_id = :id');
        $s->execute([':id' => $id]);
        return $s->rowCount();
    }
    public function usernameTaken(string $v, int $ex = 0): bool { return $this->taken('users', 'username', 'user_id', $v, $ex); }
    public function emailTaken(string $v, int $ex = 0): bool { return $this->taken('users', 'email', 'user_id', $v, $ex); }
}
