<div class="admin-toolbar">
    <a href="<?= BASE_URL ?>/admin/pages/new" class="btn btn-primary">+ Nouvelle page</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>ID</th><th>Titre</th><th>Slug</th><th>Statut</th><th>Modifiée</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($pages as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
                <td><span class="ref-code">/page/<?= htmlspecialchars($p['slug']) ?></span></td>
                <td>
                    <span class="badge-status <?= $p['is_published'] ? 'status-livree' : 'status-annulee' ?>">
                        <?= $p['is_published'] ? 'Publiée' : 'Brouillon' ?>
                    </span>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($p['updated_at'])) ?></td>
                <td class="td-actions">
                    <a href="<?= BASE_URL ?>/page/<?= $p['slug'] ?>" target="_blank" class="btn btn-sm" title="Voir">👁</a>
                    <a href="<?= BASE_URL ?>/admin/pages/<?= $p['id'] ?>/edit" class="btn btn-sm">✏</a>
                    <form method="POST" action="<?= BASE_URL ?>/admin/pages/delete" style="display:inline" onsubmit="return confirm('Supprimer cette page ?')">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button class="btn btn-sm btn-danger">🗑</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($pages)): ?>
    <div class="admin-empty"><p>Aucune page créée.</p></div>
<?php endif; ?>
