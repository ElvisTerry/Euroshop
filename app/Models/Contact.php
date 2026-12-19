<?php
namespace App\Models;

use App\Core\Model;

class Contact extends Model
{
    protected string $table = 'contact_messages';

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO contact_messages (name, email, subject, message)
            VALUES (?,?,?,?)
        ");
        $stmt->execute([
            trim($data['name']),
            trim($data['email']),
            trim($data['subject']),
            trim($data['message']),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function allOrdered(): array
    {
        return $this->db->query("SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC")->fetchAll();
    }

    public function countUnread(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
    }

    public function markRead(int $id): bool
    {
        return $this->db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([$id]);
    }
}
