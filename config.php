<?php
// =====================================================
// Configuration globale — EuroShop (FCFA)
// =====================================================
define('BASE_PATH', __DIR__);
define('BASE_URL', 'https://euroshop.great-site.net');
define('UPLOAD_DIR', BASE_PATH . '/public/uploads/products');
define('UPLOAD_URL', BASE_URL . '/uploads/products');

define('DB_HOST', '');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'EuroShop');
define('CURRENCY', 'FCFA');      // ← Changé en FCFA
define('CURRENCY_CODE', 'XAF');

// Surcharges locales (identifiants SMTP, etc.) : fichier optionnel config.local.php, à ne jamais partager
if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

// Emails : 'log' = simulation (journal admin + storage/mails), 'smtp' = envoi réel
defined('MAIL_DRIVER')       || define('MAIL_DRIVER', 'log');
defined('MAIL_HOST')         || define('MAIL_HOST', 'localhost');
defined('MAIL_PORT')         || define('MAIL_PORT', 1025);
defined('MAIL_ENCRYPTION')   || define('MAIL_ENCRYPTION', '');      // 'tls' (587), 'ssl' (465) ou ''
defined('MAIL_USERNAME')     || define('MAIL_USERNAME', '');
defined('MAIL_PASSWORD')     || define('MAIL_PASSWORD', '');
defined('MAIL_FROM_ADDRESS') || define('MAIL_FROM_ADDRESS', 'no-reply@euroshop.local');
defined('MAIL_FROM_NAME')    || define('MAIL_FROM_NAME', APP_NAME);

// true = un client doit confirmer son email avant de passer commande
defined('REQUIRE_EMAIL_VERIFICATION') || define('REQUIRE_EMAIL_VERIFICATION', false);

// Fuseau horaire unique pour PHP et MySQL (Cameroun, UTC+1, sans heure d'été)
define('TIMEZONE', 'Africa/Douala');
define('DB_TIMEZONE_OFFSET', '+01:00');
date_default_timezone_set(TIMEZONE);

if (session_status() === PHP_SESSION_NONE) session_start();
// Mode debug : actif uniquement en local (localhost, 127.0.0.1, *.test, *.local) ou en ligne de commande.
// En production : aucune erreur affichée au visiteur, tout est journalisé dans storage/logs.
if (!defined('APP_DEBUG')) {
    $host = strtolower($_SERVER['SERVER_NAME'] ?? 'localhost');
    define('APP_DEBUG', PHP_SAPI === 'cli'
        || in_array($host, ['localhost', '127.0.0.1', '::1'], true)
        || preg_match('/\.(test|local|localhost)$/', $host) === 1);
}
if (!is_dir(BASE_PATH . '/storage/logs')) {
    @mkdir(BASE_PATH . '/storage/logs', 0777, true);
}
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-errors.log');
error_reporting(E_ALL);

// ─────────────────────────────────────────────
// Helper : formatage prix en FCFA
// ─────────────────────────────────────────────
function formatPrice(float $price): string {
    // FCFA = devise sans décimales
    return number_format($price, 0, ',', ' ') . ' ' . CURRENCY;
}

// Fonctions utilitaires globales : e(), money(), url(), csrf_field(), is_post()
require __DIR__ . '/app/Core/helpers.php';
