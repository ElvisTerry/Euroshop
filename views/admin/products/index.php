<!-- Barre d'actions -->
<div class="admin-toolbar">
    <a href="<?= BASE_URL ?>/admin/products/new" class="btn btn-primary">+ Nouveau produit</a>
    <a href="<?= BASE_URL ?>/admin/products/export" class="btn"> Export CSV</a>
    <?php if (!empty($lowStock)): ?>
        <span class="toolbar-alert">⚠️ <?= count($lowStock) ?> produit(s) en alerte stock</span>
    <?php endif; ?>
</div>

<!-- Filtres -->
<form method="GET" action="<?= BASE_URL ?>/admin/products" class="admin-filters">
    <input type="text" name="q" placeholder="Rechercher un produit..." 
           value="<?= htmlspecialchars($filters['search']) ?>" class="filter-input">
    <select name="category" class="filter-select">
        <option value="">Toutes catégories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $filters['category_id'] == $c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="status" class="filter-select">
        <option value="">Tous statuts</option>
        <option value="1" <?= $filters['status'] === '1' ? 'selected' : '' ?>>Actifs</option>
        <option value="0" <?= $filters['status'] === '0' ? 'selected' : '' ?>>Inactifs</option>
    </select>
    <select name="stock" class="filter-select">
        <option value="">Tous stocks</option>
        <option value="low" <?= $filters['stock_filter'] === 'low' ? 'selected' : '' ?>>Stock faible</option>
        <option value="out" <?= $filters['stock_filter'] === 'out' ? 'selected' : '' ?>>Rupture</option>
    </select>
    <select name="sort" class="filter-select">
        <option value="recent"     <?= $filters['sort'] === 'recent'     ? 'selected' : '' ?>>Plus récents</option>
        <option value="name_asc"   <?= $filters['sort'] === 'name_asc'   ? 'selected' : '' ?>>Nom A→Z</option>
        <option value="name_desc"  <?= $filters['sort'] === 'name_desc'  ? 'selected' : '' ?>>Nom Z→A</option>
        <option value="price_asc"  <?= $filters['sort'] === 'price_asc'  ? 'selected' : '' ?>>Prix croissant</option>
        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
        <option value="stock_asc"  <?= $filters['sort'] === 'stock_asc'  ? 'selected' : '' ?>>Stock faible d'abord</option>
    </select>
    <button class="btn btn-sm btn-primary">Filtrer</button>
    <a href="<?= BASE_URL ?>/admin/products" class="btn btn-sm">Réinitialiser</a>
</form>

<form method="POST" action="<?= BASE_URL ?>/admin/products/bulk" id="bulkForm">
    <!-- Barre bulk (visible quand sélection) -->
    <div class="bulk-bar" id="bulkBar" style="display:none">
        <span><strong id="bulkCount">0</strong> produit(s) sélectionné(s)</span>
        <select name="action" class="filter-select">
            <option value="">— Choisir une action —</option>
            <option value="activate">Activer</option>
            <option value="deactivate">Désactiver</option>
            <option value="delete">Supprimer</option>
        </select>
        <button class="btn btn-sm btn-primary" onclick="return confirm('Confirmer cette action groupée ?')">Appliquer</button>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table admin-table-products">
            <thead>
                <tr>
                    <th style="width:32px"><input type="checkbox" id="selectAll"></th>
                    <th>Image</th>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actif</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?= $p['id'] ?>" class="row-check"></td>
                    <td>
                        <?php if ($p['main_image']): ?>
                            <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($p['main_image']) ?>" class="admin-thumb">
                        <?php else: ?>
                            <div class="admin-thumb placeholder-sm">📦</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($p['name']) ?></strong>
                        <br><small class="text-muted">#<?= $p['id'] ?></small>
                    </td>
                    <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                    <td>
                        <div class="quick-edit" data-field="price" data-id="<?= $p['id'] ?>">
                            <span class="quick-value td-price"><?= formatPrice((float)$p['price']) ?></span>
                            <button type="button" class="quick-edit-btn" title="Modifier">✏</button>
                        </div>
                    </td>
                    <td>
                        <div class="quick-edit" data-field="stock" data-id="<?= $p['id'] ?>">
                            <span class="quick-value stock-cell <?= $p['stock'] == 0 ? 'stock-zero' : ($p['stock'] <= 10 ? 'stock-low' : '') ?>">
                                <?= $p['stock'] ?>
                            </span>
                            <button type="button" class="quick-edit-btn" title="Modifier">✏</button>
                        </div>
                    </td>
                    <td>
                        <div class="quick-edit" data-field="is_active" data-id="<?= $p['id'] ?>">
                            <span class="quick-value"><?= $p['is_active'] ? '✅' : '❌' ?></span>
                            <button type="button" class="quick-edit-btn" title="Basculer">⇄</button>
                        </div>
                    </td>
                    <td class="td-actions">
                        <a href="<?= BASE_URL ?>/admin/products/<?= $p['id'] ?>/edit" class="btn btn-sm">Éditer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</form>

<?php if (empty($products)): ?>
    <div class="admin-empty">
        <p>Aucun produit ne correspond à ces critères.</p>
    </div>
<?php endif; ?>

<script>
// Select all
const selectAll = document.getElementById('selectAll');
const rowChecks = document.querySelectorAll('.row-check');
const bulkBar   = document.getElementById('bulkBar');
const bulkCount = document.getElementById('bulkCount');

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-check:checked').length;
    bulkCount.textContent = checked;
    bulkBar.style.display = checked > 0 ? 'flex' : 'none';
}
if (selectAll) {
    selectAll.addEventListener('change', e => {
        rowChecks.forEach(c => c.checked = e.target.checked);
        updateBulkBar();
    });
}
rowChecks.forEach(c => c.addEventListener('change', updateBulkBar));

// Édition rapide
document.querySelectorAll('.quick-edit').forEach(container => {
    const btn = container.querySelector('.quick-edit-btn');
    if (!btn) return;

    btn.addEventListener('click', async () => {
        const id    = container.dataset.id;
        const field = container.dataset.field;
        const valueSpan = container.querySelector('.quick-value');
        let current;

        if (field === 'is_active') {
            // Toggle direct
            current = valueSpan.textContent.trim() === '✅' ? 1 : 0;
            sendQuickUpdate(id, field, current === 1 ? 0 : 1, valueSpan);
            return;
        }

        current = valueSpan.textContent.replace(/[^0-9.-]/g, '').replace(/\s/g, '');
        const newValue = prompt('Nouvelle valeur pour ' + field + ' :', current);
        if (newValue === null || newValue === '' || newValue === current) return;

        sendQuickUpdate(id, field, newValue, valueSpan);
    });
});

async function sendQuickUpdate(id, field, value, span) {
    const fd = new FormData();
    fd.append('id', id);
    fd.append('field', field);
    fd.append('value', value);

    const res = await fetch('<?= BASE_URL ?>/admin/products/quick-update', {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const data = await res.json();
    if (data.success) {
        span.classList.add('flash-update');
        setTimeout(() => span.classList.remove('flash-update'), 800);

        if (field === 'is_active') {
            span.textContent = value == 1 ? '✅' : '❌';
        } else if (field === 'price') {
            span.textContent = new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
        } else {
            span.textContent = value;
        }
    }
}
</script>

<?= isset($pager) ? $pager->render() : '' ?>
