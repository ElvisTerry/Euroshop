<div class="order-admin-header">
    <div>
        <a href="<?= BASE_URL ?>/admin/orders" class="link-arrow-sm">← Toutes les commandes</a>
        <h2 class="order-admin-ref"><?= htmlspecialchars($order['reference']) ?></h2>
        <span class="badge-status status-<?= $order['status'] ?>">
            <?= \App\Models\Order::statusLabel($order['status']) ?>
        </span>
        <span class="order-admin-date">
            Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?>
        </span>
    </div>
    <div class="order-admin-actions">
        <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>/invoice" 
           target="_blank" class="btn">🖨 Facture</a>
        <form method="POST" action="<?= BASE_URL ?>/admin/orders/status" class="inline-form">
            <input type="hidden" name="id" value="<?= $order['id'] ?>">
            <input type="hidden" name="redirect" value="/admin/orders/<?= $order['id'] ?>">
            <select name="status" onchange="this.form.submit()" class="status-select">
                <?php foreach (['en_attente','payee','expediee','livree','annulee'] as $s): ?>
                    <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                        <?= \App\Models\Order::statusLabel($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<div class="order-admin-layout">
    <div class="order-admin-main">
        <!-- Articles -->
        <div class="panel">
            <div class="panel-header">
                <h2>Articles commandés</h2>
                <span class="panel-total"><?= count($order['items']) ?> article(s)</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr><th>Produit</th><th>Prix unitaire</th><th>Qté</th><th>Total</th></tr>
                </thead>
                <tbody>
                <?php foreach ($order['items'] as $it): ?>
                    <tr>
                        <td>
                            <div class="order-item-cell">
                                <?php if ($it['image']): ?>
                                    <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($it['image']) ?>" class="order-item-thumb">
                                <?php else: ?>
                                    <div class="order-item-thumb placeholder-sm">📦</div>
                                <?php endif; ?>
                                <span><?= htmlspecialchars($it['product_name']) ?></span>
                            </div>
                        </td>
                        <td><?= formatPrice((float)$it['price']) ?></td>
                        <td><strong>×<?= $it['quantity'] ?></strong></td>
                        <td class="td-price"><?= formatPrice((float)$it['price'] * (int)$it['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total</th>
                        <th class="td-price"><?= formatPrice((float)$order['total']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Note client -->
        <?php if ($order['customer_note']): ?>
            <div class="panel">
                <div class="panel-header"><h2>Note du client</h2></div>
                <p class="order-note-admin"><?= nl2br(htmlspecialchars($order['customer_note'])) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar info -->
    <aside class="order-admin-side">
        <div class="panel">
            <div class="panel-header"><h2>Client</h2></div>
            <?php if ($order['user_id']): ?>
                <p><strong><?= htmlspecialchars($order['customer_name'] ?? '') ?></strong></p>
                <p class="text-muted"><?= htmlspecialchars($order['customer_email'] ?? '') ?></p>
                <?php if ($order['customer_phone']): ?>
                    <p class="text-muted">📞 <?= htmlspecialchars($order['customer_phone']) ?></p>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/admin/clients/<?= $order['user_id'] ?>" class="btn btn-sm" style="margin-top:12px">Voir le profil</a>
            <?php else: ?>
                <p class="text-muted">Client invité</p>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-header"><h2>Livraison</h2></div>
            <p><strong><?= htmlspecialchars($order['shipping_name']) ?></strong></p>
            <p><?= htmlspecialchars($order['shipping_address']) ?></p>
            <p><?= htmlspecialchars($order['shipping_postal']) ?> <?= htmlspecialchars($order['shipping_city']) ?></p>
            <p><?= htmlspecialchars($order['shipping_country']) ?></p>
        </div>

        <div class="panel">
            <div class="panel-header"><h2>Paiement</h2></div>
            <p>
                <strong>Méthode :</strong>
                <?= match($order['payment_method']) {
                    'mobile_money' => '📱 Mobile Money',
                    'carte'        => '💳 Carte bancaire',
                    default        => '💵 À la livraison',
                } ?>
            </p>
            <?php if ($order['payment_reference']): ?>
                <p><strong>Référence :</strong> <span class="ref-code"><?= htmlspecialchars($order['payment_reference']) ?></span></p>
            <?php endif; ?>
        </div>
    </aside>
</div>
