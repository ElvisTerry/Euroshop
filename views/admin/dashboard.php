<!-- KPI ROW -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">CA (30 jours)</div>
        <div class="kpi-value"><?= formatPrice($revenue30d) ?></div>
        <div class="kpi-trend <?= $growth >= 0 ? 'up' : 'down' ?>">
            <?= $growth >= 0 ? '▲' : '▼' ?> <?= number_format(abs($growth), 1) ?>%
            <span class="kpi-trend-label">vs période précédente</span>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Commandes (30j)</div>
        <div class="kpi-value"><?= number_format($orders30d, 0, ',', ' ') ?></div>
        <div class="kpi-sub">Total cumulé : <?= number_format($orderCount, 0, ',', ' ') ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Panier moyen</div>
        <div class="kpi-value"><?= formatPrice($avgCart) ?></div>
        <div class="kpi-sub">Sur les 30 derniers jours</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Clients</div>
        <div class="kpi-value"><?= number_format($clientCount, 0, ',', ' ') ?></div>
        <div class="kpi-sub"><?= $productCount ?> produits au catalogue</div>
    </div>
</div>

<!-- CHART + STATUS -->
<div class="dashboard-row">
    <div class="panel panel-wide">
        <div class="panel-header">
            <h2>Ventes des 30 derniers jours</h2>
            <span class="panel-total"><?= formatPrice(array_sum(array_column($salesByDay, 'revenue'))) ?></span>
        </div>
        <canvas id="salesChart" height="80"></canvas>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Statuts</h2>
        </div>
        <canvas id="statusChart" height="180"></canvas>
        <ul class="status-list">
            <?php foreach ($statusCounts as $status => $count): ?>
                <li>
                    <span class="status-dot status-<?= $status ?>"></span>
                    <?= \App\Models\Order::statusLabel($status) ?>
                    <strong><?= $count ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<!-- TOP PRODUCTS + ALERTES STOCK -->
<div class="dashboard-row">
    <div class="panel">
        <div class="panel-header">
            <h2> Top 5 produits</h2>
        </div>
        <?php if (empty($topProducts)): ?>
            <p class="panel-empty">Aucune vente enregistrée.</p>
        <?php else: ?>
            <ul class="top-products">
                <?php foreach ($topProducts as $i => $tp): ?>
                    <li>
                        <span class="top-rank">#<?= $i + 1 ?></span>
                        <span class="top-name"><?= htmlspecialchars($tp['product_name']) ?></span>
                        <span class="top-qty"><?= $tp['qty_sold'] ?> vendus</span>
                        <span class="top-revenue"><?= formatPrice((float)$tp['revenue']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>⚠️ Alertes stock (&le; 10)</h2>
            <a href="<?= BASE_URL ?>/admin/products?stock=low" class="panel-link">Voir tout →</a>
        </div>
        <?php if (empty($lowStock)): ?>
            <p class="panel-empty">Aucun produit en alerte. </p>
        <?php else: ?>
            <ul class="stock-alerts">
                <?php foreach (array_slice($lowStock, 0, 6) as $p): ?>
                    <li>
                        <a href="<?= BASE_URL ?>/admin/products/<?= $p['id'] ?>/edit">
                            <?= htmlspecialchars($p['name']) ?>
                        </a>
                        <span class="stock-badge <?= $p['stock'] == 0 ? 'danger' : 'warn' ?>">
                            <?= $p['stock'] == 0 ? 'Rupture' : $p['stock'] . ' restants' ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<!-- DERNIÈRES COMMANDES -->
<div class="panel">
    <div class="panel-header">
        <h2>Dernières commandes</h2>
        <a href="<?= BASE_URL ?>/admin/orders" class="panel-link">Toutes les commandes →</a>
    </div>
    <?php if (empty($recentOrders)): ?>
        <p class="panel-empty">Aucune commande.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr><th>Référence</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td><span class="ref-code"><?= htmlspecialchars($o['reference']) ?></span></td>
                    <td><?= htmlspecialchars($o['customer_name'] ?? $o['shipping_name']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                    <td class="td-price"><?= formatPrice((float)$o['total']) ?></td>
                    <td><span class="badge-status status-<?= $o['status'] ?>"><?= \App\Models\Order::statusLabel($o['status']) ?></span></td>
                    <td><a href="<?= BASE_URL ?>/admin/orders/<?= $o['id'] ?>" class="btn btn-sm">Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
// Chart Ventes
const salesData = <?= json_encode($salesByDay) ?>;
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: salesData.map(d => d.label),
        datasets: [{
            label: 'CA (FCFA)',
            data: salesData.map(d => d.revenue),
            borderColor: '#1a1a1a',
            backgroundColor: 'rgba(26,26,26,0.05)',
            borderWidth: 2,
            tension: 0.35,
            pointRadius: 0,
            pointHoverRadius: 5,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: (ctx) => new Intl.NumberFormat('fr-FR').format(ctx.parsed.y) + ' FCFA'
                }
            }
        },
        scales: {
            y: { 
                beginAtZero: true,
                grid: { color: '#f0f0f0' },
                ticks: { callback: v => new Intl.NumberFormat('fr-FR', { notation: 'compact' }).format(v) }
            },
            x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } }
        }
    }
});

// Chart Statuts (donut)
const statusData = <?= json_encode($statusCounts) ?>;
const statusColors = {
    'en_attente': '#f59e0b',
    'payee': '#3b82f6',
    'expediee': '#8b5cf6',
    'livree': '#10b981',
    'annulee': '#ef4444',
};
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(statusData).map(s => s.replace('_', ' ')),
        datasets: [{
            data: Object.values(statusData),
            backgroundColor: Object.keys(statusData).map(s => statusColors[s] || '#ccc'),
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: { legend: { display: false } }
    }
});
</script>
