<?php
declare(strict_types=1);
namespace App\Models;

final class Customer extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM customers ORDER BY full_name')->fetchAll();
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM customers WHERE customer_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }
    public function create(array $d): int
    {
        $s = $this->db->prepare('INSERT INTO customers (full_name, phone, email) VALUES (:n, :p, :e)');
        $s->execute([':n' => $d['full_name'], ':p' => $d['phone'], ':e' => $d['email']]);
        return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $d): int
    {
        $s = $this->db->prepare('UPDATE customers SET full_name = :n, phone = :p, email = :e WHERE customer_id = :id');
        $s->execute([':n' => $d['full_name'], ':p' => $d['phone'], ':e' => $d['email'], ':id' => $id]);
        return $s->rowCount();
    }
    public function delete(int $id): int
    {
        $s = $this->db->prepare('DELETE FROM customers WHERE customer_id = :id');
        $s->execute([':id' => $id]);
        return $s->rowCount();
    }
    public function emailTaken(string $v, int $ex = 0): bool { return $this->taken('customers', 'email', 'customer_id', $v, $ex); }
    public function count(): int { return (int)$this->db->query('SELECT COUNT(*) FROM customers')->fetchColumn(); }
}
