<?php
namespace App\Models;

use App\Core\Model;

class Wishlist extends Model
{
    protected string $table = 'wishlists';

    public function toggle(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $this->db->prepare("DELETE FROM wishlists WHERE id = ?")->execute([$existing['id']]);
            return false; // retiré
        }
        $this->db->prepare("INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)")
                 ->execute([$userId, $productId]);
        return true; // ajouté
    }

    public function has(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM wishlists WHERE user_id = ? AND product_id = ? LIMIT 1");
        $stmt->execute([$userId, $productId]);
        return (bool) $stmt->fetchColumn();
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, w.created_at AS added_at,
                   c.name AS category_name,
                   (SELECT filename FROM product_images 
                    WHERE product_id = p.id 
                    ORDER BY is_primary DESC, position ASC LIMIT 1) AS main_image
            FROM wishlists w
            JOIN products p ON p.id = w.product_id
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE w.user_id = ?
            ORDER BY w.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function countForUser(int $userId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM wishlists WHERE user_id = ?");
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
