<?php
use App\Core\Session;
$cartCount = $cartCount ?? 0;
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
    <?php 
$settingModel = new \App\Models\Setting();
$bannerActive = $settingModel->get('promo_banner_active', '0') === '1';
$bannerText   = $settingModel->get('promo_banner_text', '');
$bannerLink   = $settingModel->get('promo_banner_link', '/products');
if ($bannerActive && $bannerText):
?>
<div class="promo-banner">
    <a href="<?= BASE_URL . htmlspecialchars($bannerLink) ?>">
        <?= htmlspecialchars($bannerText) ?>
    </a>
</div>
<?php endif; ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= BASE_URL ?>/" class="logo">🛒 <?= APP_NAME ?></a>
        <button type="button" class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu" aria-expanded="false"><span></span><span></span><span></span></button>

         <div class="search-wrapper">
    <form class="search-bar" method="GET" action="<?= BASE_URL ?>/products" autocomplete="off">
        <input type="text" name="q" id="searchInput" placeholder="Rechercher un produit..."
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <button type="submit">🔍</button>
    </form>
    <div class="search-suggestions" id="searchSuggestions"></div>
</div>


     <nav class="main-nav">
    <a href="<?= BASE_URL ?>/products">Catalogue</a>

    <div class="nav-dropdown">
        <a href="#" class="nav-dropdown-toggle">Aide ▾</a>
        <div class="nav-dropdown-menu">
            <a href="<?= BASE_URL ?>/page/faq">❓ FAQ</a>
            <a href="<?= BASE_URL ?>/page/contact">✉️ Contact</a>
            <a href="<?= BASE_URL ?>/page/politique-retour">↩️ Retours</a>
            <a href="<?= BASE_URL ?>/page/a-propos">ℹ️ À propos</a>
        </div>
    </div>

    <?php if (Session::isLoggedIn()): ?>
        <?php if (Session::isAdmin()): ?>
            <a href="<?= BASE_URL ?>/admin">Admin</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/wishlist" class="wishlist-link" title="Liste d'envies">❤</a>
        <a href="<?= BASE_URL ?>/account">👤 <?= htmlspecialchars(Session::get('user_name','')) ?></a>
        <a href="<?= BASE_URL ?>/orders">Commandes</a>
        <a href="<?= BASE_URL ?>/logout">Déconnexion</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>/login">Connexion</a>
        <a href="<?= BASE_URL ?>/register">Inscription</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/cart" class="cart-link">
        🛍️ <span class="cart-label">Panier</span>
        <span class="badge" id="cartBadge"><?= (int)$cartCount ?></span>
    </a>
</nav>


    </div>
</header>

<main class="container">
    <?php if ($msg = Session::flash('success')): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = Session::flash('error')): ?>
        <div class="alert alert-error"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if (Session::isLoggedIn() && !\App\Models\User::isEmailVerified((int) Session::userId())): ?>
        <div class="alert" style="background:#fff8e1;border:1px solid #ffe08a;color:#6b5200">
            Confirmez votre adresse email pour sécuriser votre compte.
            <form method="POST" action="<?= BASE_URL ?>/email/resend" style="display:inline;margin-left:8px">
                <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-sm">Renvoyer l'email</button>
            </form>
        </div>
    <?php endif; ?>
