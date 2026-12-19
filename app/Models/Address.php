<?php
namespace App\Models;

use App\Core\Model;

class Address extends Model
{
    protected string $table = 'addresses';

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM addresses WHERE user_id = ? 
            ORDER BY is_default DESC, created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function default(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC LIMIT 1");
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $userId, array $data): int
    {
        if (!empty($data['is_default'])) {
            $this->db->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?")->execute([$userId]);
        }
        $stmt = $this->db->prepare("
            INSERT INTO addresses (user_id, label, full_name, phone, address, city, postal_code, country, is_default)
            VALUES (?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $userId,
            $data['label']       ?? 'Mon adresse',
            $data['full_name'],
            $data['phone'],
            $data['address'],
            $data['city'],
            $data['postal_code'] ?? null,
            $data['country']     ?? 'Cameroun',
            !empty($data['is_default']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool
    {
        if (!empty($data['is_default'])) {
            $this->db->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?")->execute([$userId]);
        }
        $stmt = $this->db->prepare("
            UPDATE addresses 
            SET label=?, full_name=?, phone=?, address=?, city=?, postal_code=?, country=?, is_default=?
            WHERE id=? AND user_id=?
        ");
        return $stmt->execute([
            $data['label']       ?? 'Mon adresse',
            $data['full_name'],
            $data['phone'],
            $data['address'],
            $data['city'],
            $data['postal_code'] ?? null,
            $data['country']     ?? 'Cameroun',
            !empty($data['is_default']) ? 1 : 0,
            $id,
            $userId,
        ]);
    }
}
