<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Image</th><th>Produit</th><th>Prix normal</th><th>Vente flash</th><th>Statut</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <?php if ($p['main_image']): ?>
                        <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($p['main_image']) ?>" class="admin-thumb">
                    <?php else: ?>
                        <div class="admin-thumb placeholder-sm">📦</div>
                    <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                <td class="td-price"><?= formatPrice((float)$p['price']) ?></td>
                <td>
                    <?php if ($p['is_flash_sale']): ?>
                        <span class="badge-flash"> <?= formatPrice((float)$p['flash_sale_price']) ?></span>
                        <br><small class="text-muted">Fin : <?= $p['flash_sale_ends_at'] ? date('d/m/Y H:i', strtotime($p['flash_sale_ends_at'])) : '—' ?></small>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge-status <?= $p['is_flash_sale'] ? 'status-payee' : 'status-en_attente' ?>">
                        <?= $p['is_flash_sale'] ? 'En cours' : 'Inactif' ?>
                    </span>
                </td>
                <td class="td-actions">
                    <button type="button" class="btn btn-sm" onclick='editFlash(<?= json_encode($p) ?>)'>Configurer</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal config -->
<div id="flashModal" class="modal-overlay" style="display:none">
    <div class="modal">
        <form method="POST" action="<?= BASE_URL ?>/admin/flash-sales/save">
            <h2>Configurer la vente flash</h2>
            <input type="hidden" name="id" id="flashId">
            <p class="modal-product" id="flashProductName"></p>

            <label class="checkbox-line">
                <input type="checkbox" name="is_flash_sale" id="flashActive">
                <span>Activer la vente flash</span>
            </label>
            <div class="form-group">
                <label>Prix flash (FCFA)</label>
                <input type="number" name="flash_sale_price" id="flashPrice">
            </div>
            <div class="form-group">
                <label>Fin de la vente flash</label>
                <input type="datetime-local" name="flash_sale_ends_at" id="flashEnds">
            </div>

            <div class="modal-actions">
                <button type="button" class="btn" onclick="closeFlash()">Annuler</button>
                <button class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
function editFlash(p) {
    document.getElementById('flashModal').style.display = 'flex';
    document.getElementById('flashId').value = p.id;
    document.getElementById('flashProductName').textContent = p.name;
    document.getElementById('flashActive').checked = p.is_flash_sale == 1;
    document.getElementById('flashPrice').value = p.flash_sale_price || '';
    document.getElementById('flashEnds').value = p.flash_sale_ends_at ? p.flash_sale_ends_at.replace(' ', 'T').slice(0, 16) : '';
}
function closeFlash() {
    document.getElementById('flashModal').style.display = 'none';
}
</script>
