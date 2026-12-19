<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Abonnés actifs</div>
        <div class="kpi-value"><?= $activeCount ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Total inscrits</div>
        <div class="kpi-value"><?= count($subscribers) ?></div>
    </div>
</div>

<div class="admin-toolbar">
    <a href="<?= BASE_URL ?>/admin/newsletter/export" class="btn"> Export CSV</a>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Email</th><th>Statut</th><th>Inscrit le</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($subscribers as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td>
                    <span class="badge-status <?= $s['is_active'] ? 'status-livree' : 'status-annulee' ?>">
                        <?= $s['is_active'] ? 'Actif' : 'Inactif' ?>
                    </span>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                <td class="td-actions">
                    <form method="POST" action="<?= BASE_URL ?>/admin/newsletter/delete" onsubmit="return confirm('Supprimer ?')">
                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <button class="btn btn-sm btn-danger">🗑</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($subscribers)): ?>
    <div class="admin-empty"><p>Aucun abonné.</p></div>
<?php endif; ?>
