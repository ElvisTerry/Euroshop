<!-- Filtres statuts -->
<div class="admin-tabs">
    <?php 
    $total = array_sum($statusCounts);
    $tabs = [
        ''           => ['Toutes', $total],
        'en_attente' => ['En attente', $statusCounts['en_attente']],
        'payee'      => ['Payées',     $statusCounts['payee']],
        'expediee'   => ['Expédiées',  $statusCounts['expediee']],
        'livree'     => ['Livrées',    $statusCounts['livree']],
        'annulee'    => ['Annulées',   $statusCounts['annulee']],
    ];
    foreach ($tabs as $key => $tab):
        $isActive = ($filters['status'] ?? '') === $key;
        $url = BASE_URL . '/admin/orders' . ($key ? '?status=' . $key : '');
    ?>
        <a href="<?= $url ?>" class="admin-tab <?= $isActive ? 'active' : '' ?>">
            <?= $tab[0] ?> <span class="tab-count"><?= $tab[1] ?></span>
        </a>
    <?php endforeach; ?>
</div>

<!-- Barre de filtres -->
<form method="GET" action="<?= BASE_URL ?>/admin/orders" class="admin-filters">
    <?php if (!empty($filters['status'])): ?>
        <input type="hidden" name="status" value="<?= htmlspecialchars($filters['status']) ?>">
    <?php endif; ?>
    <input type="text" name="q" placeholder="Référence, client, email..." 
           value="<?= htmlspecialchars($filters['search']) ?>" class="filter-input">
    <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from']) ?>" class="filter-date">
    <span class="filter-sep">→</span>
    <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to']) ?>" class="filter-date">
    <button class="btn btn-sm btn-primary">Filtrer</button>
    <?php if (!empty($filters['search']) || !empty($filters['date_from']) || !empty($filters['date_to'])): ?>
        <a href="<?= BASE_URL ?>/admin/orders<?= !empty($filters['status']) ? '?status=' . $filters['status'] : '' ?>" class="btn btn-sm">Effacer</a>
    <?php endif; ?>
    <div class="filter-right">
        <a href="<?= BASE_URL ?>/admin/orders/export?<?= http_build_query(array_filter($filters)) ?>" 
           class="btn btn-sm">⬇ Exporter CSV</a>
    </div>
</form>

<!-- Tableau -->
<?php if (empty($orders)): ?>
    <div class="admin-empty">
        <p>Aucune commande ne correspond à ces critères.</p>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Articles</th>
                    <th>Total</th>
                    <th>Paiement</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><span class="ref-code"><?= htmlspecialchars($o['reference']) ?></span></td>
                    <td>
                        <div class="td-client">
                            <strong><?= htmlspecialchars($o['customer_name'] ?? $o['shipping_name']) ?></strong>
                            <small><?= htmlspecialchars($o['customer_email'] ?? '') ?></small>
                        </div>
                    </td>
                    <td><?= date('d/m/Y', strtotime($o['created_at'])) ?><br><small class="text-muted"><?= date('H:i', strtotime($o['created_at'])) ?></small></td>
                    <td><?= (int)($o['items_count'] ?? 0) ?></td>
                    <td class="td-price"><?= formatPrice((float)$o['total']) ?></td>
                    <td>
                        <?= match($o['payment_method']) {
                            'mobile_money' => '📱 Mobile Money',
                            'carte'        => '💳 Carte',
                            default        => '💵 Livraison',
                        } ?>
                    </td>
                    <td><span class="badge-status status-<?= $o['status'] ?>"><?= \App\Models\Order::statusLabel($o['status']) ?></span></td>
                    <td class="td-actions">
                        <a href="<?= BASE_URL ?>/admin/orders/<?= $o['id'] ?>" class="btn btn-sm">Détail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= isset($pager) ? $pager->render() : '' ?>
