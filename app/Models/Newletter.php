<?php
namespace App\Models;

use App\Core\Model;

class Newsletter extends Model
{
    protected string $table = 'newsletter_subscribers';

    public function subscribe(string $email): array
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Adresse email invalide.'];
        }
        $stmt = $this->db->prepare("SELECT id, is_active FROM newsletter_subscribers WHERE email = ?");
        $stmt->execute([$email]);
        $existing = $stmt->fetch();

        if ($existing) {
            if ($existing['is_active']) {
                return ['success' => false, 'message' => 'Vous êtes déjà inscrit(e).'];
            }
            $this->db->prepare("UPDATE newsletter_subscribers SET is_active = 1 WHERE id = ?")->execute([$existing['id']]);
            return ['success' => true, 'message' => 'Bienvenue de retour !'];
        }
        $this->db->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)")->execute([$email]);
        return ['success' => true, 'message' => 'Merci pour votre inscription !'];
    }

    public function all(): array
    {
        return $this->db->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC")->fetchAll();
    }

    public function countActive(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active = 1")->fetchColumn();
    }

    public function exportCsv(): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="newsletter_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, ['Email', 'Statut', 'Inscrit le'], ';');
        foreach ($this->all() as $row) {
            fputcsv($out, [$row['email'], $row['is_active'] ? 'Actif' : 'Désinscrit', $row['created_at']], ';');
        }
        fclose($out);
        exit;
    }
}
