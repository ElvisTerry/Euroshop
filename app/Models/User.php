<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password, phone, address, city, postal_code, country, role)
            VALUES (:name, :email, :password, :phone, :address, :city, :postal_code, :country, :role)
        ");
        $stmt->execute([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'password'    => password_hash($data['password'], PASSWORD_DEFAULT),
            'phone'       => $data['phone']       ?? null,
            'address'     => $data['address']     ?? null,
            'city'        => $data['city']        ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'country'     => $data['country']     ?? 'France',
            'role'        => $data['role']        ?? 'client',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users SET name=:name, phone=:phone, address=:address,
                             city=:city, postal_code=:postal_code, country=:country
            WHERE id=:id
        ");
        return $stmt->execute([
            'id'          => $id,
            'name'        => $data['name'],
            'phone'       => $data['phone']       ?? null,
            'address'     => $data['address']     ?? null,
            'city'        => $data['city']        ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'country'     => $data['country']     ?? 'France',
        ]);
    }

    /**
 * Liste tous les clients avec stats commandes.
 */
public function allWithStats(): array
{
    $stmt = $this->db->query("
        SELECT u.*,
               COUNT(o.id) AS orders_count,
               COALESCE(SUM(CASE WHEN o.status != 'annulee' THEN o.total ELSE 0 END), 0) AS total_spent,
               MAX(o.created_at) AS last_order_at
        FROM users u
        LEFT JOIN orders o ON o.user_id = u.id
        GROUP BY u.id
        ORDER BY total_spent DESC, u.created_at DESC
    ");
    return $stmt->fetchAll();
}

/**
 * Détail d'un utilisateur avec ses commandes.
 */
public function getDetail(int $id): ?array
{
    $user = $this->find($id);
    if (!$user) return null;

    $stmt = $this->db->prepare("
        SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC
    ");
    $stmt->execute([$id]);
    $user['orders'] = $stmt->fetchAll();

    $stmt = $this->db->prepare("
        SELECT COUNT(*) AS total,
               COALESCE(SUM(CASE WHEN status != 'annulee' THEN total ELSE 0 END), 0) AS spent
        FROM orders WHERE user_id = ?
    ");
    $stmt->execute([$id]);
    $stats = $stmt->fetch();
    $user['orders_count'] = (int) $stats['total'];
    $user['total_spent']  = (float) $stats['spent'];

    return $user;
}

public function updateRole(int $id, string $role): bool
{
    if (!in_array($role, ['client', 'admin'])) return false;
    $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
    return $stmt->execute([$role, $id]);
}

public function countClients(): int
{
    return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
}

// Marque l'adresse email comme confirmée (sans effet si elle l'est déjà)
public function markEmailVerified(int $id): bool
{
    $stmt = $this->db->prepare("UPDATE users SET email_verified_at = NOW() WHERE id = ? AND email_verified_at IS NULL");
    return $stmt->execute([$id]);
}

// Change le mot de passe (haché avec l'algorithme par défaut de PHP)
public function updatePassword(int $id, string $plainPassword): bool
{
    $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
    return $stmt->execute([password_hash($plainPassword, PASSWORD_DEFAULT), $id]);
}

// Vrai si l'email du compte est confirmé (résultat mis en cache pour la requête ; vrai si la colonne n'existe pas encore)
public static function isEmailVerified(int $id): bool
{
    static $cache = [];
    if (array_key_exists($id, $cache)) {
        return $cache[$id];
    }
    try {
        $stmt = \App\Config\Database::getInstance()->prepare("SELECT email_verified_at IS NOT NULL FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $value = $stmt->fetchColumn();
        return $cache[$id] = ($value === false) ? true : (bool) $value;
    } catch (\Throwable $e) {
        return true;
    }
}

}
