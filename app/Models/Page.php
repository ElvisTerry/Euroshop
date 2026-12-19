<?php
namespace App\Models;

use App\Core\Model;

class Page extends Model
{
    protected string $table = 'pages';

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM pages WHERE slug = ? AND is_published = 1 LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function allPublished(): array
    {
        return $this->db->query("SELECT id, slug, title, updated_at FROM pages WHERE is_published = 1 ORDER BY title ASC")->fetchAll();
    }

    public function allForAdmin(): array
    {
        return $this->db->query("SELECT * FROM pages ORDER BY title ASC")->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO pages (slug, title, content, meta_description, is_published)
            VALUES (?,?,?,?,?)
        ");
        $stmt->execute([
            $this->slugify($data['slug'] ?: $data['title']),
            $data['title'],
            $data['content'] ?? '',
            $data['meta_description'] ?? null,
            isset($data['is_published']) ? (int) $data['is_published'] : 1,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE pages 
            SET slug=?, title=?, content=?, meta_description=?, is_published=?
            WHERE id=?
        ");
        return $stmt->execute([
            $this->slugify($data['slug'] ?: $data['title']),
            $data['title'],
            $data['content'] ?? '',
            $data['meta_description'] ?? null,
            isset($data['is_published']) ? (int) $data['is_published'] : 1,
            $id,
        ]);
    }

    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $text));
        return trim($text, '-');
    }
}
