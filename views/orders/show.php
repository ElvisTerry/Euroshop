<h1>Commande <?= htmlspecialchars($order['reference']) ?></h1>
<p>Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
<p>Statut : <span class="badge-status status-<?= $order['status'] ?>"><?= $order['status'] ?></span></p>

<h2>Articles</h2>
<table class="table">
    <thead><tr><th>Produit</th><th>Qté</th><th>Prix unitaire</th><th>Total</th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
        <tr>
            <td><?= htmlspecialchars($it['product_name']) ?></td>
            <td><?= $it['quantity'] ?></td>
            <td><?= number_format($it['price'], 2, ',', ' ') ?> <?= CURRENCY ?></td>
            <td><?= number_format($it['price'] * $it['quantity'], 2, ',', ' ') ?> <?= CURRENCY ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3">Total</th><th><?= number_format($order['total'], 2, ',', ' ') ?> <?= CURRENCY ?></th></tr></tfoot>
</table>

<h2>Livraison</h2>
<p><?= htmlspecialchars($order['shipping_name']) ?><br>
   <?= htmlspecialchars($order['shipping_address']) ?><br>
   <?= htmlspecialchars($order['shipping_postal']) ?> <?= htmlspecialchars($order['shipping_city']) ?><br>
   <?= htmlspecialchars($order['shipping_country']) ?></p>

