<?php
// =====================================================
// Fonctions utilitaires globales (chargées par config.php)
// =====================================================

if (!function_exists('e')) {
    // Échappe une valeur pour l'affichage HTML (UTF-8)
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('money')) {
    // Formate un montant en FCFA : 1 234 567 FCFA
    function money($amount): string
    {
        return number_format((float) $amount, 0, ',', ' ') . ' ' . CURRENCY;
    }
}

if (!function_exists('url')) {
    // URL absolue d'une page du site : url('/products')
    function url(string $path = ''): string
    {
        return BASE_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_field')) {
    // Champ caché CSRF pour les formulaires POST
    function csrf_field(): string
    {
        return \App\Core\Csrf::field();
    }
}

if (!function_exists('is_post')) {
    function is_post(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}
