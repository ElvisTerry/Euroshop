<form method="GET" action="<?= BASE_URL ?>/admin/clients" class="admin-filters">
    <input type="text" name="q" placeholder="Rechercher par nom ou email..." 
           value="<?= htmlspecialchars($search) ?>" class="filter-input">
    <button class="btn btn-sm btn-primary">Rechercher</button>
    <?php if ($search): ?><a href="<?= BASE_URL ?>/admin/clients" class="btn btn-sm">Effacer</a><?php endif; ?>
</form>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Commandes</th>
                <th>Total dépensé</th>
                <th>Dernière commande</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($clients as $c): ?>
            <tr>
                <td>
                    <div class="td-client">
                        <span class="client-avatar"><?= strtoupper(substr($c['name'], 0, 1)) ?></span>
                        <strong><?= htmlspecialchars($c['name']) ?></strong>
                    </div>
                </td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td>
                    <span class="badge-role badge-<?= $c['role'] ?>">
                        <?= $c['role'] === 'admin' ? '⚙ Admin' : '👤 Client' ?>
                    </span>
                </td>
                <td><strong><?= $c['orders_count'] ?></strong></td>
                <td class="td-price"><?= formatPrice((float)$c['total_spent']) ?></td>
                <td>
                    <?= $c['last_order_at'] 
                        ? date('d/m/Y', strtotime($c['last_order_at'])) 
                        : '<span class="text-muted">—</span>' ?>
                </td>
                <td class="td-actions">
                    <a href="<?= BASE_URL ?>/admin/clients/<?= $c['id'] ?>" class="btn btn-sm">Voir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($clients)): ?>
    <div class="admin-empty"><p>Aucun client trouvé.</p></div>
<?php endif; ?>

<?= isset($pager) ? $pager->render() : '' ?>
