<?php
namespace App\Models;

use App\Core\Model;

/**
 * Jetons à usage limité (réinitialisation de mot de passe, vérification d'email).
 * Le jeton en clair n'est jamais stocké : seule son empreinte SHA-256 l'est.
 */
class UserToken extends Model
{
    protected string $table = 'user_tokens';

    public const TYPE_RESET  = 'password_reset';
    public const TYPE_VERIFY = 'email_verify';

    public const RESET_TTL_MIN  = 60;     // Validité d'un lien de réinitialisation (minutes)
    public const VERIFY_TTL_MIN = 1440;   // Validité d'un lien de vérification (24 h)

    public const MAX_PER_USER_PER_HOUR = 3;    // Demandes par compte et par heure
    public const MAX_PER_IP_PER_HOUR   = 10;   // Demandes par adresse IP et par heure

    // Crée un jeton (invalide les précédents non utilisés du même type) et retourne le jeton en clair
    public function issue(int $userId, string $type, int $ttlMinutes, ?string $ip = null): string
    {
        // Nettoyage des jetons de plus de 30 jours
        $this->db->exec("DELETE FROM user_tokens WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");

        // Un seul lien actif à la fois : on invalide les précédents (ils restent comptés pour la limite)
        $this->db->prepare("UPDATE user_tokens SET used_at = NOW() WHERE user_id = ? AND type = ? AND used_at IS NULL")
                 ->execute([$userId, $type]);

        $raw = bin2hex(random_bytes(32));
        $this->db->prepare("
            INSERT INTO user_tokens (user_id, type, token_hash, expires_at, requested_ip)
            VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE), ?)
        ")->execute([$userId, $type, hash('sha256', $raw), $ttlMinutes, $ip]);

        return $raw;
    }

    // Retourne la ligne du jeton s'il existe, correspond au type, n'est pas utilisé et n'a pas expiré
    public function findValid(string $rawToken, string $type): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $rawToken)) {
            return null;
        }
        $stmt = $this->db->prepare("
            SELECT * FROM user_tokens
            WHERE token_hash = ? AND type = ? AND used_at IS NULL AND expires_at > NOW()
            LIMIT 1
        ");
        $stmt->execute([hash('sha256', $rawToken), $type]);
        return $stmt->fetch() ?: null;
    }

    // Marque le jeton comme utilisé (atomique) ; false si quelqu'un l'a déjà consommé
    public function consume(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE user_tokens SET used_at = NOW() WHERE id = ? AND used_at IS NULL");
        $stmt->execute([$id]);
        return $stmt->rowCount() === 1;
    }

    // Vrai si le compte ou l'adresse IP a atteint la limite de demandes sur la dernière heure
    public function isRateLimited(int $userId, string $type, ?string $ip = null): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM user_tokens
            WHERE user_id = ? AND type = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ");
        $stmt->execute([$userId, $type]);
        if ((int) $stmt->fetchColumn() >= self::MAX_PER_USER_PER_HOUR) {
            return true;
        }

        if ($ip !== null && $ip !== '') {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) FROM user_tokens
                WHERE requested_ip = ? AND type = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
            ");
            $stmt->execute([$ip, $type]);
            if ((int) $stmt->fetchColumn() >= self::MAX_PER_IP_PER_HOUR) {
                return true;
            }
        }
        return false;
    }
}
