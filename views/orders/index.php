<div class="page-header-simple">
    <h1>Mes commandes</h1>
    <span class="page-subtitle"><?= count($orders) ?> commande<?= count($orders) > 1 ? 's' : '' ?></span>
</div>

<?php if (empty($orders)): ?>
    <div class="empty-cart">
        <div class="empty-icon">📦</div>
        <h2>Aucune commande pour le moment</h2>
        <p>Vos futures commandes apparaîtront ici.</p>
        <a href="<?= BASE_URL ?>/products" class="btn btn-primary btn-lg">Découvrir la boutique</a>
    </div>
<?php else: ?>
    <div class="orders-list">
        <?php foreach ($orders as $o): ?>
            <a href="<?= BASE_URL ?>/orders/<?= $o['id'] ?>" class="order-card">
                <div class="order-header">
                    <div>
                        <span class="order-ref"><?= htmlspecialchars($o['reference']) ?></span>
                        <span class="order-date"><?= date('d/m/Y à H:i', strtotime($o['created_at'])) ?></span>
                    </div>
                    <span class="badge-status status-<?= $o['status'] ?>">
                        <?= \App\Models\Order::statusLabel($o['status']) ?>
                    </span>
                </div>
                <div class="order-body">
                    <div class="order-info">
                        <span class="order-items-count"><?= (int)$o['items_count'] ?> article<?= $o['items_count'] > 1 ? 's' : '' ?></span>
                        <span class="order-total"><?= formatPrice((float)$o['total']) ?></span>
                    </div>
                    <span class="link-arrow-sm">Voir le détail →</span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
