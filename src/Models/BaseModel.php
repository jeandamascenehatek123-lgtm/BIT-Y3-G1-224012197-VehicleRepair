<?php
declare(strict_types=1);
namespace App\Models;

use App\Support\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $db;
    public function __construct() { $this->db = Database::pdo(); }

    /** True when $value is already used by another row (excludeId = current row when editing). */
    protected function taken(string $table, string $col, string $idCol, string $value, int $excludeId): bool
    {
        $s = $this->db->prepare("SELECT COUNT(*) FROM $table WHERE $col = :v AND $idCol <> :id");
        $s->execute([':v' => $value, ':id' => $excludeId]);
        return (int)$s->fetchColumn() > 0;
    }
}
