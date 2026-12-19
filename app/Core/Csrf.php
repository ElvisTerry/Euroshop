<?php
namespace App\Core;

// Protection CSRF : jeton de session à inclure dans chaque formulaire POST
class Csrf
{
    // Retourne le jeton de la session (le crée si besoin)
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    // Champ caché prêt à insérer dans un formulaire
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    // Vérifie le jeton reçu en POST (comparaison à temps constant)
    public static function verify(): bool
    {
        $sent = $_POST['_csrf'] ?? '';
        $real = $_SESSION['_csrf'] ?? '';
        return is_string($sent) && is_string($real) && $real !== '' && hash_equals($real, $sent);
    }
}
