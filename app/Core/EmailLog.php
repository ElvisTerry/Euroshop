<?php
namespace App\Models;

use App\Core\Model;

class EmailLog extends Model
{
    protected string $table = 'email_logs';

    public function recent(int $limit = 50): array
    {
        $stmt = $this->db->prepare("SELECT * FROM email_logs ORDER BY created_at DESC LIMIT " . (int) $limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
