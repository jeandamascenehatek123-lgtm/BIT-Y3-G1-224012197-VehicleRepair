<?php
declare(strict_types=1);
namespace App\Models;

final class Vehicle extends BaseModel
{
    /** List or search by plate, model or owner name. */
    public function search(string $q = ''): array
    {
        $s = $this->db->prepare(
            'SELECT v.vehicle_id, v.plate_no, v.model, v.year, v.customer_id, c.full_name AS owner
             FROM vehicles v JOIN customers c ON c.customer_id = v.customer_id
             WHERE v.plate_no LIKE :q1 OR v.model LIKE :q2 OR c.full_name LIKE :q3
             ORDER BY v.plate_no'
        );
        $like = '%' . $q . '%';   // native prepares need a unique name per placeholder
        $s->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
        return $s->fetchAll();
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM vehicles WHERE vehicle_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }
    public function options(): array
    {
        return $this->db->query('SELECT vehicle_id, plate_no, model FROM vehicles ORDER BY plate_no')->fetchAll();
    }
    public function create(array $d): int
    {
        $s = $this->db->prepare('INSERT INTO vehicles (customer_id, plate_no, model, year) VALUES (:c, :p, :m, :y)');
        $s->execute([':c' => $d['customer_id'], ':p' => $d['plate_no'], ':m' => $d['model'], ':y' => $d['year']]);
        return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $d): int
    {
        $s = $this->db->prepare('UPDATE vehicles SET customer_id = :c, plate_no = :p, model = :m, year = :y WHERE vehicle_id = :id');
        $s->execute([':c' => $d['customer_id'], ':p' => $d['plate_no'], ':m' => $d['model'], ':y' => $d['year'], ':id' => $id]);
        return $s->rowCount();
    }
    public function delete(int $id): int
    {
        $s = $this->db->prepare('DELETE FROM vehicles WHERE vehicle_id = :id');
        $s->execute([':id' => $id]);
        return $s->rowCount();
    }
    public function plateTaken(string $v, int $ex = 0): bool { return $this->taken('vehicles', 'plate_no', 'vehicle_id', $v, $ex); }
    public function count(): int { return (int)$this->db->query('SELECT COUNT(*) FROM vehicles')->fetchColumn(); }
}
