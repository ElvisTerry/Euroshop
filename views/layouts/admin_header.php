<?php
use App\Core\Session;
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPath = str_replace(parse_url(BASE_URL, PHP_URL_PATH), '', $currentPath);

// Menu latéral : chemin => libellé (sans icônes)
$menu = [
    '/admin'             => 'Tableau de bord',
    '/admin/orders'      => 'Commandes',
    '/admin/products'    => 'Produits',
    '/admin/flash-sales' => 'Ventes flash',
    '/admin/categories'  => 'Catégories',
    '/admin/coupons'     => 'Codes promo',
    '/admin/reviews'     => 'Avis clients',
    '/admin/clients'     => 'Clients',
    '/admin/newsletter'  => 'Newsletter',
    '/admin/pages'       => 'Pages',
    '/admin/messages'    => 'Messages',
    '/admin/emails'      => 'Emails',
    '/admin/settings'    => 'Paramètres',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> — <?= APP_NAME ?> Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <a href="<?= BASE_URL ?>/admin" class="admin-logo">
                <span class="admin-logo-mark">E</span>
                <span class="admin-logo-text">EuroShop<small>Admin</small></span>
            </a>
        </div>

        <nav class="admin-nav">
            <?php foreach ($menu as $path => $label):
                $isActive = strpos($currentPath, $path) === 0 &&
                            ($path === '/admin' ? $currentPath === '/admin' || $currentPath === '/admin/' : true);
            ?>
                <a href="<?= BASE_URL . $path ?>" class="<?= $isActive ? 'active' : '' ?>">
                    <span><?= htmlspecialchars($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="<?= BASE_URL ?>/" target="_blank" class="admin-link-soft">Voir le site</a>
            <a href="<?= BASE_URL ?>/logout" class="admin-link-soft">Déconnexion</a>
        </div>
    </aside>
    <div class="admin-overlay" id="adminOverlay"></div>

    <div class="admin-body">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Menu">☰</button>
                <h1 class="admin-page-title"><?= htmlspecialchars($pageTitle ?? '') ?></h1>
            </div>
            <div class="admin-topbar-right">
                <span class="admin-user">
                    <span class="admin-user-avatar"><?= strtoupper(substr(Session::get('user_name', 'A'), 0, 1)) ?></span>
                    <span class="admin-user-name"><?= htmlspecialchars(Session::get('user_name', 'Admin')) ?></span>
                </span>
            </div>
        </header>

        <main class="admin-content">
            <?php if ($msg = Session::flash('success')): ?>
                <div class="alert alert-success alert-dismissible">✓ <?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
            <?php if ($msg = Session::flash('error')): ?>
                <div class="alert alert-error alert-dismissible">⚠ <?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
