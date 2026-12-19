<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total coupons</div>
        <div class="kpi-value"><?= $stats['total'] ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Actifs</div>
        <div class="kpi-value"><?= $stats['active'] ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Utilisations</div>
        <div class="kpi-value"><?= $stats['used'] ?? 0 ?></div>
    </div>
</div>

<div class="two-col-admin">
    <div class="panel">
        <div class="panel-header">
            <h2>Tous les coupons</h2>
            <span class="panel-total"><?= count($coupons) ?></span>
        </div>
        <?php if (empty($coupons)): ?>
            <p class="panel-empty">Aucun coupon.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr><th>Code</th><th>Type</th><th>Valeur</th><th>Usages</th><th>Expire</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($coupons as $c): ?>
                    <tr>
                        <td><span class="ref-code"><?= htmlspecialchars($c['code']) ?></span></td>
                        <td>
                            <?= match($c['type']) {
                                'percent'       => '% Remise',
                                'free_shipping' => '🚚 Livraison',
                                default         => '💰 Montant',
                            } ?>
                        </td>
                        <td>
                            <?php if ($c['type'] === 'percent'): ?>
                                <?= (float)$c['value'] ?>%
                            <?php elseif ($c['type'] === 'free_shipping'): ?>
                                -
                            <?php else: ?>
                                <?= formatPrice((float)$c['value']) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $c['used_count'] ?><?= $c['max_uses'] ? ' / ' . $c['max_uses'] : '' ?></td>
                        <td><?= $c['ends_at'] ? date('d/m/Y', strtotime($c['ends_at'])) : '—' ?></td>
                        <td>
                            <span class="badge-status <?= $c['is_active'] ? 'status-livree' : 'status-annulee' ?>">
                                <?= $c['is_active'] ? 'Actif' : 'Inactif' ?>
                            </span>
                        </td>
                        <td class="td-actions">
                            <button type="button" class="btn btn-sm" onclick='editCoupon(<?= json_encode($c) ?>)'>✏</button>
                            <form method="POST" action="<?= BASE_URL ?>/admin/coupons/toggle" style="display:inline">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button class="btn btn-sm" title="Toggle">⇄</button>
                            </form>
                            <form method="POST" action="<?= BASE_URL ?>/admin/coupons/delete" style="display:inline" onsubmit="return confirm('Supprimer ?')">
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

    <form method="POST" action="<?= BASE_URL ?>/admin/coupons/save" class="panel panel-form">
        <div class="panel-header"><h2 id="couponFormTitle">Nouveau coupon</h2></div>
        <input type="hidden" name="id" id="couponId">

        <div class="form-group">
            <label>Code *</label>
            <input type="text" name="code" id="couponCode" required placeholder="Ex: BIENVENUE10" style="text-transform:uppercase">
        </div>
        <div class="form-group">
            <label>Type de remise</label>
            <select name="type" id="couponType">
                <option value="fixed">💰 Montant fixe (FCFA)</option>
                <option value="percent">% Pourcentage</option>
                <option value="free_shipping">🚚 Livraison gratuite</option>
            </select>
        </div>
        <div class="form-group">
            <label>Valeur</label>
            <input type="number" step="0.01" name="value" id="couponValue" value="0">
        </div>
        <div class="form-group">
            <label>Montant minimum (FCFA)</label>
            <input type="number" name="min_order_total" id="couponMin" value="0">
        </div>
        <div class="form-group">
            <label>Nombre max d'utilisations</label>
            <input type="number" name="max_uses" id="couponMax" placeholder="Illimité si vide">
        </div>
        <div class="form-group">
            <label>Date de début</label>
            <input type="datetime-local" name="starts_at" id="couponStart">
        </div>
        <div class="form-group">
            <label>Date de fin</label>
            <input type="datetime-local" name="ends_at" id="couponEnd">
        </div>
        <label class="checkbox-line">
            <input type="checkbox" name="is_active" id="couponActive" checked>
            <span>Actif</span>
        </label>
        <div class="form-actions">
            <button class="btn btn-primary">Enregistrer</button>
            <button type="button" class="btn" onclick="resetCouponForm()" id="couponCancelBtn" style="display:none">Annuler</button>
        </div>
    </form>
</div>

<script>
function editCoupon(c) {
    document.getElementById('couponFormTitle').textContent = 'Modifier le coupon';
    document.getElementById('couponId').value    = c.id;
    document.getElementById('couponCode').value  = c.code;
    document.getElementById('couponType').value  = c.type;
    document.getElementById('couponValue').value = c.value;
    document.getElementById('couponMin').value   = c.min_order_total;
    document.getElementById('couponMax').value   = c.max_uses || '';
    document.getElementById('couponStart').value = c.starts_at ? c.starts_at.replace(' ', 'T').slice(0, 16) : '';
    document.getElementById('couponEnd').value   = c.ends_at ? c.ends_at.replace(' ', 'T').slice(0, 16) : '';
    document.getElementById('couponActive').checked = c.is_active == 1;
    document.getElementById('couponCancelBtn').style.display = 'inline-block';
}
function resetCouponForm() {
    document.getElementById('couponFormTitle').textContent = 'Nouveau coupon';
    document.querySelector('.panel-form form, form.panel-form').reset();
    document.getElementById('couponId').value = '';
    document.getElementById('couponCancelBtn').style.display = 'none';
}
</script>
