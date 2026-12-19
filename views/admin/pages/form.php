<div class="form-page-header">
    <a href="<?= BASE_URL ?>/admin/pages" class="link-arrow-sm"> Toutes les pages</a>
    <h1><?= $page ? 'Modifier la page' : 'Nouvelle page' ?></h1>
</div>

<form method="POST" action="<?= BASE_URL ?>/admin/pages/save" class="admin-form">
    <?php if ($page): ?>
        <input type="hidden" name="id" value="<?= $page['id'] ?>">
    <?php endif; ?>

    <div class="form-layout">
        <div class="form-main">
            <div class="panel">
                <div class="panel-header"><h2>Contenu</h2></div>
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="title" required value="<?= htmlspecialchars($page['title'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" value="<?= htmlspecialchars($page['slug'] ?? '') ?>"
                           placeholder="Généré automatiquement si vide">
                    <small class="text-muted">URL finale : <?= BASE_URL ?>/page/<strong>mon-slug</strong></small>
                </div>
                <div class="form-group">
                    <label>Contenu (HTML autorisé)</label>
                    <textarea name="content" rows="20" class="textarea-code"><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <aside class="form-side">
            <div class="panel">
                <div class="panel-header"><h2>Publication</h2></div>
                <label class="checkbox-line">
                    <input type="checkbox" name="is_published" <?= (!$page || $page['is_published']) ? 'checked' : '' ?>>
                    <span>Page publiée</span>
                </label>
                <div class="form-actions-vertical">
                    <button class="btn btn-primary btn-block"> Enregistrer</button>
                    <a href="<?= BASE_URL ?>/admin/pages" class="btn btn-block">Annuler</a>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header"><h2>SEO</h2></div>
                <div class="form-group">
                    <label>Meta description</label>
                    <textarea name="meta_description" rows="3" maxlength="255"><?= htmlspecialchars($page['meta_description'] ?? '') ?></textarea>
                </div>
            </div>
        </aside>
    </div>
</form>
