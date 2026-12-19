<?php
namespace App\Models;

use App\Core\Model;

class Review extends Model
{
    protected string $table = 'reviews';

    public function byProduct(int $productId, bool $approvedOnly = true): array
    {
        $sql = "SELECT r.*, u.name AS user_name 
                FROM reviews r
                JOIN users u ON u.id = r.user_id
                WHERE r.product_id = ?";
        if ($approvedOnly) $sql .= " AND r.is_approved = 1";
        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function averageForProduct(int $productId): array
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(AVG(rating), 0) AS avg_rating, COUNT(*) AS total
            FROM reviews WHERE product_id = ? AND is_approved = 1
        ");
        $stmt->execute([$productId]);
        $row = $stmt->fetch();
        return [
            'avg'   => round((float) $row['avg_rating'], 1),
            'total' => (int) $row['total'],
        ];
    }

    public function distribution(int $productId): array
    {
        $stmt = $this->db->prepare("
            SELECT rating, COUNT(*) AS total FROM reviews 
            WHERE product_id = ? AND is_approved = 1
            GROUP BY rating
        ");
        $stmt->execute([$productId]);
        $result = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['rating']] = (int) $row['total'];
        }
        return $result;
    }

    public function userHasReviewed(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM reviews WHERE user_id = ? AND product_id = ? LIMIT 1");
        $stmt->execute([$userId, $productId]);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO reviews (product_id, user_id, order_id, rating, title, comment)
            VALUES (?,?,?,?,?,?)
        ");
        $stmt->execute([
            (int) $data['product_id'],
            (int) $data['user_id'],
            $data['order_id'] ?? null,
            max(1, min(5, (int) $data['rating'])),
            trim($data['title'] ?? ''),
            trim($data['comment']),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function pending(): array
    {
        $stmt = $this->db->query("
            SELECT r.*, u.name AS user_name, p.name AS product_name
            FROM reviews r
            JOIN users u ON u.id = r.user_id
            JOIN products p ON p.id = r.product_id
            WHERE r.is_approved = 0
            ORDER BY r.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function countPending(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM reviews WHERE is_approved = 0")->fetchColumn();
    }

    public function approve(int $id): bool
    {
        return $this->db->prepare("UPDATE reviews SET is_approved = 1 WHERE id = ?")->execute([$id]);
    }

    public function reject(int $id): bool
    {
        return $this->delete($id);
    }
}
