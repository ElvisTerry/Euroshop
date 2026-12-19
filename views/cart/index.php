<div class="page-header-simple">
    <h1>Mon panier</h1>
    <span class="page-subtitle"><?= count($items) ?> article<?= count($items) > 1 ? 's' : '' ?></span>
</div>

<?php if (empty($items)): ?>
    <div class="empty-cart">
        <div class="empty-icon">🛍️</div>
        <h2>Votre panier est vide</h2>
        <p>Découvrez notre sélection et commencez vos achats.</p>
        <a href="<?= BASE_URL ?>/products" class="btn btn-primary btn-lg">Voir le catalogue</a>
    </div>
<?php else: ?>
    <div class="cart-layout">
        <div class="cart-items">
            <?php foreach ($items as $item): ?>
                <?php
                $imgSrc = !empty($item['image'])
                    ? UPLOAD_URL . '/' . htmlspecialchars($item['image'])
                    : 'https://placehold.co/200x200/f5f5f5/999?text=' . urlencode($item['name']);
                ?>
                <div class="cart-item">
                    <a href="<?= BASE_URL ?>/products/<?= $item['product_id'] ?>" class="cart-item-img">
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    </a>
                    <div class="cart-item-info">
                        <h3><a href="<?= BASE_URL ?>/products/<?= $item['product_id'] ?>"><?= htmlspecialchars($item['name']) ?></a></h3>
                        <p class="cart-item-price-unit"><?= formatPrice((float)$item['price']) ?> l'unité</p>
                        <?php if ($item['stock'] < 5 && $item['stock'] > 0): ?>
                            <p class="cart-item-stock-warn">Plus que <?= $item['stock'] ?> en stock</p>
                        <?php endif; ?>
                    </div>
                    <div class="cart-item-qty">
                        <form method="POST" action="<?= BASE_URL ?>/cart/update" class="qty-form">
                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                            <div class="qty-selector-sm">
                                <button type="submit" name="quantity" value="<?= $item['quantity'] - 1 ?>">−</button>
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" max="<?= $item['stock'] ?>" readonly>
                                <button type="submit" name="quantity" value="<?= $item['quantity'] + 1 ?>">+</button>
                            </div>
                        </form>
                    </div>
                    <div class="cart-item-total">
                        <?= formatPrice((float)$item['price'] * (int)$item['quantity']) ?>
                    </div>
                    <form method="POST" action="<?= BASE_URL ?>/cart/remove" class="cart-item-remove">
                        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                        <button title="Retirer">✕</button>
                    </form>
                </div>
            <?php endforeach; ?>

            <div class="cart-actions">
                <a href="<?= BASE_URL ?>/products" class="link-arrow">← Continuer mes achats</a>
            </div>
        </div>

        <aside class="cart-summary">
            <h2>Récapitulatif</h2>
            <!-- Coupon -->
<?php if (!empty($coupon)): ?>
    <div class="coupon-applied">
        <span class="coupon-badge">🏷️ <?= htmlspecialchars($coupon['code']) ?></span>
        <form method="POST" action="<?= BASE_URL ?>/cart/coupon/remove" style="display:inline">
            <button class="coupon-remove" title="Retirer">✕</button>
        </form>
    </div>
<?php else: ?>
    <form method="POST" action="<?= BASE_URL ?>/cart/coupon/apply" class="coupon-form">
        <input type="text" name="code" placeholder="Code promo" autocomplete="off">
        <button class="btn btn-sm">OK</button>
    </form>
<?php endif; ?>

            <div class="summary-line">
                <span>Sous-total</span>
                <span><?= formatPrice($subtotal) ?></span>
            </div>
            <div class="summary-line">
                <span>Livraison</span>
                <span><?= $shippingFee > 0 ? formatPrice($shippingFee) : '<span class="free-shipping">Gratuite</span>' ?></span>
            </div>
            <?php if ($shippingFee > 0): ?>
                <p class="shipping-hint">
                     Plus que <strong><?= formatPrice(50000 - $subtotal) ?></strong> pour la livraison gratuite
                </p>
            <?php endif; ?>
            <div class="summary-line">
    <span>Sous-total</span>
    <span><?= formatPrice($subtotal) ?></span>
</div>
<?php if ($discount > 0): ?>
    <div class="summary-line summary-line-discount">
        <span>Remise</span>
        <span>− <?= formatPrice($discount) ?></span>
    </div>
<?php endif; ?>
<div class="summary-line">
    <span>Livraison</span>
    <span><?= $shippingFee > 0 ? formatPrice($shippingFee) : '<span class="free-shipping">Gratuite</span>' ?></span>
</div>
<div class="summary-total">
    <span>Total</span>
    <span><?= formatPrice($grandTotal) ?></span>
</div>


            <a href="<?= BASE_URL ?>/checkout" class="btn btn-primary btn-block btn-lg">
                Passer commande →
            </a>
            <div class="secure-badge">🔒 Paiement 100 % sécurisé</div>
        </aside>
    </div>
<?php endif; ?>
