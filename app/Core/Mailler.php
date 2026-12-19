<?php
namespace App\Core;

use App\Config\Database;

class Mailer
{
    /**
     * Envoie un email simulé :
     *  1. Enregistre en BDD (table email_logs) pour consultation admin
     *  2. Écrit un fichier HTML dans /storage/mails/
     *  3. Log dans le fichier de logs PHP
     */
    public static function send(string $to, string $subject, string $body, string $toName = ''): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("
                INSERT INTO email_logs (to_email, to_name, subject, body)
                VALUES (?,?,?,?)
            ");
            $stmt->execute([$to, $toName, $subject, $body]);

            // Écrire un fichier HTML
            $dir = BASE_PATH . '/storage/mails';
            if (!is_dir($dir)) mkdir($dir, 0777, true);

            $filename = date('Ymd-His') . '_' . preg_replace('/[^a-z0-9]/i', '_', $to) . '.html';
            $html = self::wrapTemplate($to, $subject, $body);
            file_put_contents($dir . '/' . $filename, $html);

            // Log dans le fichier
            $logDir = BASE_PATH . '/storage/logs';
            if (!is_dir($logDir)) mkdir($logDir, 0777, true);
            file_put_contents(
                $logDir . '/mail.log',
                date('[Y-m-d H:i:s] ') . "To: $to | Subject: $subject" . PHP_EOL,
                FILE_APPEND
            );

            return true;
        } catch (\Exception $e) {
            error_log('Mailer error: ' . $e->getMessage());
            return false;
        }
    }

    private static function wrapTemplate(string $to, string $subject, string $body): string
    {
        $appName = APP_NAME;
        $year = date('Y');
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>{$subject}</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:Arial,sans-serif;color:#1a1a1a">
<div style="max-width:600px;margin:40px auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06)">
    <div style="background:#1a1a1a;color:#fff;padding:24px 32px">
        <h1 style="margin:0;font-size:22px;letter-spacing:0.02em">{$appName}</h1>
    </div>
    <div style="padding:32px;line-height:1.65;font-size:15px">
        {$body}
    </div>
    <div style="background:#fafafa;padding:20px 32px;font-size:12px;color:#999;border-top:1px solid #eee">
        <p style="margin:0">Email envoyé à {$to}</p>
        <p style="margin:4px 0 0">&copy; {$year} {$appName} — Projet pédagogique Laragon</p>
    </div>
</div>
</body>
</html>
HTML;
    }

    public static function orderConfirmation(array $order, array $items, string $toEmail, string $toName): bool
    {
        $reference = htmlspecialchars($order['reference']);
        $total = number_format((float) $order['total'], 0, ',', ' ') . ' FCFA';
        $rows = '';
        foreach ($items as $it) {
            $rows .= '<tr>
                <td style="padding:10px 0;border-bottom:1px solid #eee">' . htmlspecialchars($it['product_name']) . '</td>
                <td style="padding:10px 0;border-bottom:1px solid #eee;text-align:center">' . (int)$it['quantity'] . '</td>
                <td style="padding:10px 0;border-bottom:1px solid #eee;text-align:right">' . number_format((float)$it['price'] * (int)$it['quantity'], 0, ',', ' ') . ' FCFA</td>
            </tr>';
        }
        $body = <<<HTML
<h2 style="margin-top:0">Merci pour votre commande, {$toName} !</h2>
<p>Votre commande <strong>{$reference}</strong> a bien été enregistrée.</p>
<p><strong>Total :</strong> {$total}</p>
<h3>Détail des articles</h3>
<table style="width:100%;border-collapse:collapse;font-size:14px">
    <thead>
        <tr style="background:#fafafa">
            <th style="text-align:left;padding:8px 0;font-size:12px;text-transform:uppercase;color:#666">Produit</th>
            <th style="text-align:center;padding:8px 0;font-size:12px;text-transform:uppercase;color:#666">Qté</th>
            <th style="text-align:right;padding:8px 0;font-size:12px;text-transform:uppercase;color:#666">Total</th>
        </tr>
    </thead>
    <tbody>{$rows}</tbody>
</table>
<p style="margin-top:24px">Vous recevrez un email dès l'expédition de votre colis.</p>
<p>À bientôt sur {$toEmail} !</p>
HTML;
        return self::send($toEmail, "Confirmation de votre commande {$reference}", $body, $toName);
    }
}
