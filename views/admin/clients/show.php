<div class="form-page-header">
    <a href="<?= BASE_URL ?>/admin/clients" class="link-arrow-sm"> Tous les clients</a>
    <h1><?= htmlspecialchars($client['name']) ?></h1>
</div>

<div class="client-layout">
    <div class="client-main">
        <div class="panel">
            <div class="panel-header"><h2>Commandes</h2></div>
            <?php if (empty($client['orders'])): ?>
                <p class="panel-empty">Aucune commande.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr><th>Référence</th><th>Date</th><th>Total</th><th>Statut</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($client['orders'] as $o): ?>
                        <tr>
                            <td><span class="ref-code"><?= htmlspecialchars($o['reference']) ?></span></td>
                            <td><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
                            <td class="td-price"><?= formatPrice((float)$o['total']) ?></td>
                            <td><span class="badge-status status-<?= $o['status'] ?>"><?= \App\Models\Order::statusLabel($o['status']) ?></span></td>
                            <td><a href="<?= BASE_URL ?>/admin/orders/<?= $o['id'] ?>" class="btn btn-sm">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <aside class="client-side">
        <div class="panel">
            <div class="panel-header"><h2>Profil</h2></div>
            <p><strong><?= htmlspecialchars($client['name']) ?></strong></p>
            <p class="text-muted"><?= htmlspecialchars($client['email']) ?></p>
            <?php if ($client['phone']): ?><p class="text-muted">📞 <?= htmlspecialchars($client['phone']) ?></p><?php endif; ?>
            <p class="text-muted">Inscrit le <?= date('d/m/Y', strtotime($client['created_at'])) ?></p>
        </div>

        <div class="panel">
            <div class="panel-header"><h2>Statistiques</h2></div>
            <div class="client-stats">
                <div class="client-stat">
                    <span class="client-stat-value"><?= $client['orders_count'] ?></span>
                    <span class="client-stat-label">Commandes</span>
                </div>
                <div class="client-stat">
                    <span class="client-stat-value"><?= formatPrice((float)$client['total_spent']) ?></span>
                    <span class="client-stat-label">Total dépensé</span>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header"><h2>Rôle</h2></div>
            <form method="POST" action="<?= BASE_URL ?>/admin/clients/role">
                <input type="hidden" name="id" value="<?= $client['id'] ?>">
                <select name="role" class="filter-select" style="width:100%">
                    <option value="client" <?= $client['role'] === 'client' ? 'selected' : '' ?>> Client</option>
                    <option value="admin"  <?= $client['role'] === 'admin'  ? 'selected' : '' ?>> Administrateur</option>
                </select>
                <button class="btn btn-primary btn-block" style="margin-top:12px">Mettre à jour</button>
            </form>
        </div>
    </aside>
</div>
