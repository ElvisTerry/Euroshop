<?php
namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    /**
     * Récupère un produit avec sa catégorie, ses images et son image principale.
     */
    public function getWithDetails(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) return null;

        // Images secondaires
        $stmt = $this->db->prepare("
            SELECT * FROM product_images 
            WHERE product_id = ? 
            ORDER BY is_primary DESC, position ASC
        ");
        $stmt->execute([$id]);
        $product['images'] = $stmt->fetchAll();

        // Image principale
        $product['main_image'] = null;
        foreach ($product['images'] as $img) {
            if ($img['is_primary']) {
                $product['main_image'] = $img['filename'];
                break;
            }
        }
        if (!$product['main_image'] && !empty($product['images'])) {
            $product['main_image'] = $product['images'][0]['filename'];
        }

        return $product;
    }

    /**
     * Liste paginée avec image principale chargée.
     */
    public function paginateWithImages(int $limit = 12, int $offset = 0, ?int $categoryId = null, ?string $search = null): array
    {
        $sql = "SELECT p.*, c.name AS category_name,
                (SELECT filename FROM product_images 
                 WHERE product_id = p.id 
                 ORDER BY is_primary DESC, position ASC LIMIT 1) AS main_image
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1";
        $params = [];

        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }
        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY p.created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countFiltered(?int $categoryId = null, ?string $search = null): int
    {
        $sql = "SELECT COUNT(*) FROM products WHERE is_active = 1";
        $params = [];
        if ($categoryId) { $sql .= " AND category_id = ?"; $params[] = $categoryId; }
        if ($search) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%$search%"; $params[] = "%$search%";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (category_id, name, slug, description, price, old_price, stock, is_active)
            VALUES (:category_id, :name, :slug, :description, :price, :old_price, :stock, :is_active)
        ");
        $stmt->execute([
            'category_id' => $data['category_id'] ?: null,
            'name'        => $data['name'],
            'slug'        => $this->slugify($data['name']),
            'description' => $data['description'] ?? '',
            'price'       => $data['price'],
            'old_price'   => $data['old_price'] ?: null,
            'stock'       => $data['stock'] ?? 0,
            'is_active'   => $data['is_active'] ?? 1,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products SET category_id=:category_id, name=:name, slug=:slug,
                description=:description, price=:price, old_price=:old_price,
                stock=:stock, is_active=:is_active
            WHERE id=:id
        ");
        return $stmt->execute([
            'id'          => $id,
            'category_id' => $data['category_id'] ?: null,
            'name'        => $data['name'],
            'slug'        => $this->slugify($data['name']),
            'description' => $data['description'] ?? '',
            'price'       => $data['price'],
            'old_price'   => $data['old_price'] ?: null,
            'stock'       => $data['stock'] ?? 0,
            'is_active'   => $data['is_active'] ?? 1,
        ]);
    }

    public function addImage(int $productId, string $filename, bool $isPrimary = false): int
    {
        if ($isPrimary) {
            $this->db->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?")
                     ->execute([$productId]);
        }
        $stmt = $this->db->prepare("
            INSERT INTO product_images (product_id, filename, is_primary) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$productId, $filename, $isPrimary ? 1 : 0]);
        return (int) $this->db->lastInsertId();
    }

    public function removeImage(int $imageId): void
    {
        $stmt = $this->db->prepare("SELECT filename FROM product_images WHERE id = ?");
        $stmt->execute([$imageId]);
        $file = $stmt->fetchColumn();
        if ($file && file_exists(UPLOAD_DIR . '/' . $file)) {
            @unlink(UPLOAD_DIR . '/' . $file);
        }
        $this->db->prepare("DELETE FROM product_images WHERE id = ?")->execute([$imageId]);
    }

    public function decrementStock(int $id, int $qty): void
    {
        $stmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$qty, $id]);
    }

    
/**
 * Produits en vente flash (actifs).
 */
public function flashSales(int $limit = 4): array
{
    $stmt = $this->db->prepare("
        SELECT p.*, 
               c.name AS category_name,
               (SELECT filename FROM product_images 
                WHERE product_id = p.id 
                ORDER BY is_primary DESC LIMIT 1) AS main_image
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.is_flash_sale = 1 
          AND p.is_active = 1
          AND p.flash_sale_ends_at > NOW()
        ORDER BY p.flash_sale_ends_at ASC
        LIMIT " . (int) $limit
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Prix effectif (tient compte des ventes flash).
 */
public static function effectivePrice(array $product): float
{
    if (!empty($product['is_flash_sale']) 
        && !empty($product['flash_sale_price'])
        && !empty($product['flash_sale_ends_at'])
        && strtotime($product['flash_sale_ends_at']) > time()) {
        return (float) $product['flash_sale_price'];
    }
    return (float) $product['price'];
}


    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $text));
        return trim($text, '-') . '-' . substr(md5(uniqid('', true)), 0, 5);
    }

    /**
 * Liste complète pour l'admin, avec filtres.
 */
public function adminFilter(array $filters = []): array
{
    $sql = "SELECT p.*, c.name AS category_name,
            (SELECT filename FROM product_images 
             WHERE product_id = p.id 
             ORDER BY is_primary DESC LIMIT 1) AS main_image
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['search'])) {
        $sql .= " AND (p.name LIKE ? OR p.slug LIKE ?)";
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    if (!empty($filters['category_id'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = $filters['category_id'];
    }
    if (isset($filters['status']) && $filters['status'] !== '') {
        $sql .= " AND p.is_active = ?";
        $params[] = $filters['status'];
    }
    if (!empty($filters['stock_filter'])) {
        if ($filters['stock_filter'] === 'out') {
            $sql .= " AND p.stock = 0";
        } elseif ($filters['stock_filter'] === 'low') {
            $sql .= " AND p.stock > 0 AND p.stock <= 10";
        }
    }

    $sort = $filters['sort'] ?? 'recent';
    $sql .= match($sort) {
        'name_asc'   => " ORDER BY p.name ASC",
        'name_desc'  => " ORDER BY p.name DESC",
        'price_asc'  => " ORDER BY p.price ASC",
        'price_desc' => " ORDER BY p.price DESC",
        'stock_asc'  => " ORDER BY p.stock ASC",
        default      => " ORDER BY p.created_at DESC",
    };

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Produits en alerte stock (rupture ou < seuil).
 */
public function lowStock(int $threshold = 10): array
{
    $stmt = $this->db->prepare("
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.stock <= ? AND p.is_active = 1
        ORDER BY p.stock ASC
    ");
    $stmt->execute([$threshold]);
    return $stmt->fetchAll();
}

/**
 * Mise à jour rapide (stock, prix, actif) sans passer par le formulaire complet.
 */
public function quickUpdate(int $id, string $field, $value): bool
{
    $allowed = ['stock', 'price', 'old_price', 'is_active'];
    if (!in_array($field, $allowed)) return false;
    $stmt = $this->db->prepare("UPDATE products SET {$field} = ? WHERE id = ?");
    return $stmt->execute([$value, $id]);
}

/**
 * Actions groupées.
 */
public function bulkAction(array $ids, string $action): int
{
    if (empty($ids)) return 0;
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    return match($action) {
        'activate'   => $this->db->prepare("UPDATE products SET is_active = 1 WHERE id IN ($placeholders)")
                             ->execute($ids) ? count($ids) : 0,
        'deactivate' => $this->db->prepare("UPDATE products SET is_active = 0 WHERE id IN ($placeholders)")
                             ->execute($ids) ? count($ids) : 0,
        'delete'     => $this->db->prepare("DELETE FROM products WHERE id IN ($placeholders)")
                             ->execute($ids) ? count($ids) : 0,
        default      => 0,
    };
}

/**
 * Export CSV de tous les produits.
 */
public function exportCsv(): void
{
    $products = $this->adminFilter();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="produits_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($out, ['ID', 'Nom', 'Catégorie', 'Prix (FCFA)', 'Ancien prix', 'Stock', 'Actif'], ';');
    foreach ($products as $p) {
        fputcsv($out, [
            $p['id'],
            $p['name'],
            $p['category_name'] ?? '',
            number_format($p['price'], 0, ',', ''),
            $p['old_price'] ? number_format($p['old_price'], 0, ',', '') : '',
            $p['stock'],
            $p['is_active'] ? 'Oui' : 'Non',
        ], ';');
    }
    fclose($out);
    exit;
}
public function paginateAdvanced(array $f, int $limit, int $offset): array
{
    [$sql, $params] = $this->buildAdvancedQuery($f, true);
    $sql .= " ORDER BY " . $this->sortClause($f['sort'] ?? 'recent');
    $sql .= " LIMIT " . (int) $limit . " OFFSET " . (int) $offset;

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

public function countAdvanced(array $f): int
{
    [$sql, $params] = $this->buildAdvancedQuery($f, false);
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

private function buildAdvancedQuery(array $f, bool $withSelect): array
{
    $params = [];
    if ($withSelect) {
        $sql = "SELECT p.*, c.name AS category_name,
                (SELECT filename FROM product_images 
                 WHERE product_id = p.id 
                 ORDER BY is_primary DESC, position ASC LIMIT 1) AS main_image
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1";
    } else {
        $sql = "SELECT COUNT(*) FROM products p WHERE p.is_active = 1";
    }

    if (!empty($f['categoryId'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = $f['categoryId'];
    }
    if (!empty($f['search'])) {
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $params[] = '%' . $f['search'] . '%';
        $params[] = '%' . $f['search'] . '%';
    }
    if (isset($f['minPrice']) && $f['minPrice'] !== null) {
        $sql .= " AND p.price >= ?";
        $params[] = $f['minPrice'];
    }
    if (isset($f['maxPrice']) && $f['maxPrice'] !== null) {
        $sql .= " AND p.price <= ?";
        $params[] = $f['maxPrice'];
    }
    if (!empty($f['inStock'])) {
        $sql .= " AND p.stock > 0";
    }
    if (!empty($f['onSale'])) {
        $sql .= " AND p.old_price IS NOT NULL AND p.old_price > p.price";
    }

    return [$sql, $params];
}

private function sortClause(string $sort): string
{
    return match ($sort) {
        'price_asc'  => "p.price ASC",
        'price_desc' => "p.price DESC",
        'name_asc'   => "p.name ASC",
        'name_desc'  => "p.name DESC",
        'popular'    => "p.stock DESC",
        default      => "p.created_at DESC",
    };
}

}
