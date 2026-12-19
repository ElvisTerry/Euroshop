<?php
namespace App\Core;

use App\Config\Database;
use App\Models\UserToken;

/**
 * Envoi d'emails : MAIL_DRIVER = 'smtp' (envoi réel) ou 'log' (simulation : journal admin + storage/mails).
 * Chaque envoi est journalisé dans email_logs (statut simulé / envoyé / échec).
 */
class Mailer
{
    /**
     * Envoie un email. $body est du HTML déjà échappé par l'appelant.
     * $sensitive = true : le contenu (lien secret) n'est pas conservé en base en mode smtp.
     */
    public static function send(string $to, string $subject, string $body, string $toName = '', bool $sensitive = false): bool
    {
        $to      = trim(str_replace(["\r", "\n"], '', $to));
        $subject = trim(str_replace(["\r", "\n"], ' ', $subject));
        $toName  = trim(str_replace(["\r", "\n"], ' ', $toName));
        $driver  = strtolower((string) MAIL_DRIVER);

        $status = 'simule';
        $error  = null;

        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $status = 'echec';
            $error  = 'Adresse destinataire invalide.';
        } elseif ($driver === 'smtp') {
            $smtp = new SmtpClient(
                (string) MAIL_HOST, (int) MAIL_PORT, strtolower((string) MAIL_ENCRYPTION),
                (string) MAIL_USERNAME, (string) MAIL_PASSWORD
            );
            $result = $smtp->send(
                (string) MAIL_FROM_ADDRESS, (string) MAIL_FROM_NAME,
                $to, $toName, $subject,
                self::wrapTemplate($to, $subject, $body),
                self::toText($body)
            );
            $status = $result['ok'] ? 'envoye' : 'echec';
            $error  = $result['ok'] ? null : $result['error'];
        } else {
            self::writeDevFile($to, $subject, $body);
        }

        // Journal admin : en mode smtp, un lien secret n'est jamais conservé en clair
        $logBody = ($sensitive && $driver === 'smtp')
            ? '<p><em>Contenu masqué : message contenant un lien sécurisé.</em></p>'
            : $body;
        self::logToDatabase($to, $toName, $subject, $logBody, $status, $error);
        self::logToFile($to, $subject, $status, $error);

        if ($status === 'echec') {
            error_log('Mailer : échec d\'envoi vers ' . $to . ' — ' . $error);
        }
        return $status !== 'echec';
    }

    // Échappement HTML (UTF-8)
    private static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    // Habille le contenu dans le gabarit HTML de la boutique
    private static function wrapTemplate(string $to, string $subject, string $body): string
    {
        $appName = self::e(APP_NAME);
        $year    = date('Y');
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . self::e($subject) . '</title></head>'
            . '<body style="margin:0;padding:0;background:#f5f5f5;font-family:Arial,sans-serif;color:#1a1a1a">'
            . '<div style="max-width:600px;margin:40px auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06)">'
            . '<div style="background:#1a1a1a;color:#fff;padding:24px 32px"><h1 style="margin:0;font-size:22px;letter-spacing:0.02em">' . $appName . '</h1></div>'
            . '<div style="padding:32px;line-height:1.65;font-size:15px">' . $body . '</div>'
            . '<div style="background:#fafafa;padding:20px 32px;font-size:12px;color:#999;border-top:1px solid #eee">'
            . '<p style="margin:0">Email envoyé à ' . self::e($to) . '</p>'
            . '<p style="margin:4px 0 0">&copy; ' . $year . ' ' . $appName . '</p>'
            . '</div></div></body></html>';
    }

    // Version texte brut (liens conservés entre parenthèses)
    private static function toText(string $html): string
    {
        $text = preg_replace('#<a [^>]*href="([^"]+)"[^>]*>(.*?)</a>#is', '$2 ($1)', $html);
        $text = preg_replace('#<(br|/p|/h[1-6]|/tr|/div)[^>]*>#i', "\n", (string) $text);
        $text = html_entity_decode(strip_tags((string) $text), ENT_QUOTES, 'UTF-8');
        $text = preg_replace("/[ \t]+/", ' ', $text);
        return preg_replace("/\n{3,}/", "\n\n", trim((string) $text));
    }

    // Mode simulation : écrit l'email dans storage/mails pour le consulter dans un navigateur
    private static function writeDevFile(string $to, string $subject, string $body): void
    {
        try {
            $dir = BASE_PATH . '/storage/mails';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $filename = date('Ymd-His') . '_' . preg_replace('/[^a-z0-9]/i', '_', $to) . '.html';
            file_put_contents($dir . '/' . $filename, self::wrapTemplate($to, $subject, $body));
        } catch (\Throwable $e) {
            error_log('Mailer (fichier) : ' . $e->getMessage());
        }
    }

    // Journal en base (email_logs) ; retombe sur l'ancien format si la migration n'est pas passée
    private static function logToDatabase(string $to, string $toName, string $subject, string $body, string $status, ?string $error): void
    {
        try {
            $db = Database::getInstance();
            try {
                $db->prepare("
                    INSERT INTO email_logs (to_email, to_name, subject, body, status, error_message)
                    VALUES (?,?,?,?,?,?)
                ")->execute([$to, $toName, $subject, $body, $status, $error !== null ? mb_substr($error, 0, 250) : null]);
            } catch (\PDOException $e) {
                $db->prepare("INSERT INTO email_logs (to_email, to_name, subject, body) VALUES (?,?,?,?)")
                   ->execute([$to, $toName, $subject, $body]);
            }
        } catch (\Throwable $e) {
            error_log('Mailer (base) : ' . $e->getMessage());
        }
    }

    // Journal fichier (sans le contenu des messages)
    private static function logToFile(string $to, string $subject, string $status, ?string $error): void
    {
        try {
            $dir = BASE_PATH . '/storage/logs';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $line = date('[Y-m-d H:i:s] ') . "[$status] To: $to | Subject: $subject" . ($error ? " | $error" : '') . PHP_EOL;
            file_put_contents($dir . '/mail.log', $line, FILE_APPEND);
        } catch (\Throwable $e) {
            error_log('Mailer (log) : ' . $e->getMessage());
        }
    }

    // Bouton d'action centré (HTML)
    private static function button(string $url, string $label): string
    {
        return '<p style="margin:28px 0"><a href="' . self::e($url) . '" style="background:#1a1a1a;color:#fff;padding:12px 24px;'
            . 'border-radius:6px;text-decoration:none;display:inline-block">' . self::e($label) . '</a></p>'
            . '<p style="font-size:13px;color:#666">Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>' . self::e($url) . '</p>';
    }

    // Email de réinitialisation du mot de passe
    public static function passwordReset(string $toEmail, string $toName, string $url): bool
    {
        $body = '<h2 style="margin-top:0">Réinitialisation de votre mot de passe</h2>'
            . '<p>Bonjour ' . self::e($toName) . ',</p>'
            . '<p>Vous avez demandé à réinitialiser votre mot de passe. Ce lien est valable <strong>'
            . UserToken::RESET_TTL_MIN . ' minutes</strong> et ne peut être utilisé qu\'une seule fois.</p>'
            . self::button($url, 'Choisir un nouveau mot de passe')
            . '<p style="font-size:13px;color:#666">Si vous n\'êtes pas à l\'origine de cette demande, ignorez cet email : votre mot de passe ne changera pas.</p>';
        return self::send($toEmail, 'Réinitialisation de votre mot de passe', $body, $toName, true);
    }

    // Email de vérification de l'adresse
    public static function emailVerification(string $toEmail, string $toName, string $url): bool
    {
        $body = '<h2 style="margin-top:0">Confirmez votre adresse email</h2>'
            . '<p>Bonjour ' . self::e($toName) . ',</p>'
            . '<p>Bienvenue sur ' . self::e(APP_NAME) . ' ! Confirmez votre adresse email pour sécuriser votre compte. '
            . 'Ce lien est valable <strong>' . (int) (UserToken::VERIFY_TTL_MIN / 60) . ' heures</strong>.</p>'
            . self::button($url, 'Confirmer mon adresse email')
            . '<p style="font-size:13px;color:#666">Si vous n\'avez pas créé de compte, ignorez simplement cet email.</p>';
        return self::send($toEmail, 'Confirmez votre adresse email', $body, $toName, true);
    }

    // Email de confirmation de commande
    public static function orderConfirmation(array $order, array $items, string $toEmail, string $toName): bool
    {
        $reference = self::e((string) $order['reference']);
        $total     = number_format((float) $order['total'], 0, ',', ' ') . ' ' . CURRENCY;
        $rows      = '';
        foreach ($items as $it) {
            $rows .= '<tr>'
                . '<td style="padding:10px 0;border-bottom:1px solid #eee">' . self::e((string) $it['product_name']) . '</td>'
                . '<td style="padding:10px 0;border-bottom:1px solid #eee;text-align:center">' . (int) $it['quantity'] . '</td>'
                . '<td style="padding:10px 0;border-bottom:1px solid #eee;text-align:right">'
                . number_format((float) $it['price'] * (int) $it['quantity'], 0, ',', ' ') . ' ' . CURRENCY . '</td>'
                . '</tr>';
        }
        $th = 'padding:8px 0;font-size:12px;text-transform:uppercase;color:#666';
        $body = '<h2 style="margin-top:0">Merci pour votre commande, ' . self::e($toName) . ' !</h2>'
            . '<p>Votre commande <strong>' . $reference . '</strong> a bien été enregistrée.</p>'
            . '<p><strong>Total :</strong> ' . $total . '</p>'
            . '<h3>Détail des articles</h3>'
            . '<table style="width:100%;border-collapse:collapse;font-size:14px"><thead><tr style="background:#fafafa">'
            . '<th style="text-align:left;' . $th . '">Produit</th>'
            . '<th style="text-align:center;' . $th . '">Qté</th>'
            . '<th style="text-align:right;' . $th . '">Total</th>'
            . '</tr></thead><tbody>' . $rows . '</tbody></table>'
            . '<p style="margin-top:24px">Vous recevrez un email dès l\'expédition de votre colis.</p>'
            . '<p>À bientôt sur ' . self::e(APP_NAME) . ' !</p>';
        return self::send($toEmail, 'Confirmation de votre commande ' . $order['reference'], $body, $toName);
    }
}
