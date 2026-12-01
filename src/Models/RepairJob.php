<?php
declare(strict_types=1);
namespace App\Models;

final class RepairJob extends BaseModel
{
    public const STATUSES = ['pending', 'in_progress', 'completed', 'cancelled'];

    public function all(string $status = ''): array
    {
        $sql = 'SELECT j.*, v.plate_no, v.model, u.username AS mechanic
                FROM repair_jobs j
                JOIN vehicles v ON v.vehicle_id = j.vehicle_id
                LEFT JOIN users u ON u.user_id = j.mechanic_id';
        $p = [];
        if (in_array($status, self::STATUSES, true)) { $sql .= ' WHERE j.status = :s'; $p[':s'] = $status; }
        $s = $this->db->prepare($sql . ' ORDER BY j.job_id DESC');
        $s->execute($p);
        return $s->fetchAll();
    }
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM repair_jobs WHERE job_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }
    public function create(array $d): int
    {
        $s = $this->db->prepare('INSERT INTO repair_jobs (vehicle_id, mechanic_id, description, cost, status) VALUES (:v, :m, :d, :c, :s)');
        $s->execute([':v' => $d['vehicle_id'], ':m' => $d['mechanic_id'], ':d' => $d['description'], ':c' => $d['cost'], ':s' => $d['status']]);
        return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $d): int
    {
        $s = $this->db->prepare('UPDATE repair_jobs SET vehicle_id = :v, mechanic_id = :m, description = :d, cost = :c, status = :s WHERE job_id = :id');
        $s->execute([':v' => $d['vehicle_id'], ':m' => $d['mechanic_id'], ':d' => $d['description'], ':c' => $d['cost'], ':s' => $d['status'], ':id' => $id]);
        return $s->rowCount();
    }
    public function delete(int $id): int
    {
        $s = $this->db->prepare('DELETE FROM repair_jobs WHERE job_id = :id');
        $s->execute([':id' => $id]);
        return $s->rowCount();
    }
    public function statusCounts(): array
    {
        $rows = $this->db->query('SELECT status, COUNT(*) AS n FROM repair_jobs GROUP BY status')->fetchAll();
        $out = array_fill_keys(self::STATUSES, 0);
        foreach ($rows as $r) $out[$r['status']] = (int)$r['n'];
        return $out;
    }
}
