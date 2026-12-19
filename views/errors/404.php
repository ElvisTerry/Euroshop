<?php require BASE_PATH . '/views/layouts/header.php'; ?>

<div class="error-page-modern">
    <div class="error-icon">404</div>
    <h1>Oups, page introuvable</h1>
    <p>La page que vous cherchez a peut-être été déplacée, supprimée ou n'existe pas.</p>

    <div class="error-actions">
        <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-lg">🏠 Retour à l'accueil</a>
        <a href="<?= BASE_URL ?>/products" class="btn btn-lg">Voir le catalogue</a>
    </div>

    <div class="error-suggestions">
        <p>Vous cherchiez peut-être :</p>
        <div class="error-links">
            <a href="<?= BASE_URL ?>/page/faq">FAQ</a>
            <a href="<?= BASE_URL ?>/page/contact">Contact</a>
            <a href="<?= BASE_URL ?>/page/cgv">CGV</a>
            <a href="<?= BASE_URL ?>/page/politique-retour">Retours</a>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/layouts/footer.php'; ?>
