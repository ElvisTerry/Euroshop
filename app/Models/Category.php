<?php
namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    public function create(string $name, string $description = ''): int
    {
        $slug = $this->slugify($name);
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description) VALUES (?,?,?)");
        $stmt->execute([$name, $slug, $description]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $description = ''): bool
    {
        $stmt = $this->db->prepare("UPDATE categories SET name=?, slug=?, description=? WHERE id=?");
        return $stmt->execute([$name, $this->slugify($name), $description, $id]);
    }

    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $text));
        return trim($text, '-');
    }

    public function allWithCount(): array
{
    $stmt = $this->db->query("
        SELECT c.*, 
               (SELECT COUNT(*) FROM products WHERE category_id = c.id) AS products_count
        FROM categories c
        ORDER BY c.name ASC
    ");
    return $stmt->fetchAll();
}

}
