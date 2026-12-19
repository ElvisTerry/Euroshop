<div class="page-cms">
    <div class="page-cms-header">
        <div class="container">
            <h1><?= htmlspecialchars($page['title']) ?></h1>
            <?php if ($page['meta_description']): ?>
                <p class="page-cms-sub"><?= htmlspecialchars($page['meta_description']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <article class="page-cms-content">
            <?= $page['content'] /* HTML de confiance (admin uniquement) */ ?>
        </article>

        <div class="page-cms-footer">
            <a href="<?= BASE_URL ?>/" class="link-arrow">← Retour à l'accueil</a>
        </div>
    </div>
</div>
