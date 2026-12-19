<div class="two-col-admin">
    <div class="panel">
        <div class="panel-header">
            <h2>Toutes les catégories</h2>
            <span class="panel-total"><?= count($categories) ?></span>
        </div>
        <?php if (empty($categories)): ?>
            <p class="panel-empty">Aucune catégorie.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Nom</th><th>Slug</th><th>Produits</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($c['name']) ?></strong>
                            <?php if ($c['description']): ?>
                                <br><small class="text-muted"><?= htmlspecialchars(mb_substr($c['description'], 0, 60)) ?><?= mb_strlen($c['description']) > 60 ? '…' : '' ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="ref-code"><?= htmlspecialchars($c['slug']) ?></span></td>
                        <td><strong><?= $c['products_count'] ?></strong></td>
                        <td class="td-actions">
                            <button type="button" class="btn btn-sm" 
                                onclick='editCategory(<?= json_encode($c) ?>)'> Éditer</button>
                            <form method="POST" action="<?= BASE_URL ?>/admin/categories/delete" 
                                  style="display:inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button class="btn btn-sm btn-danger">🗑</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/admin/categories/save" class="panel panel-form">
        <div class="panel-header"><h2 id="formTitle">Nouvelle catégorie</h2></div>
        <input type="hidden" name="id" id="catId">
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="name" id="catName" required placeholder="Ex: Électronique">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" id="catDesc" rows="4" placeholder="Description de la catégorie..."></textarea>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary">Enregistrer</button>
            <button type="button" class="btn" onclick="resetCatForm()" id="cancelBtn" style="display:none">Annuler</button>
        </div>
    </form>
</div>

<script>
function editCategory(c) {
    document.getElementById('formTitle').textContent = 'Modifier la catégorie';
    document.getElementById('catId').value    = c.id;
    document.getElementById('catName').value  = c.name;
    document.getElementById('catDesc').value  = c.description || '';
    document.getElementById('cancelBtn').style.display = 'inline-block';
}
function resetCatForm() {
    document.getElementById('formTitle').textContent = 'Nouvelle catégorie';
    document.getElementById('catId').value = '';
    document.getElementById('catName').value = '';
    document.getElementById('catDesc').value = '';
    document.getElementById('cancelBtn').style.display = 'none';
}
</script>

