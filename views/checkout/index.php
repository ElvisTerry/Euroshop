<?php 
$old = \App\Core\Session::get('checkout_old', []); 
\App\Core\Session::remove('checkout_old'); 
?>

<div class="checkout-header">
    <h1>Finaliser ma commande</h1>
    <div class="checkout-steps">
        <span class="step active">1. Livraison</span>
        <span class="step-sep">—</span>
        <span class="step active">2. Paiement</span>
        <span class="step-sep">—</span>
        <span class="step">3. Confirmation</span>
    </div>
</div>

<form method="POST" action="<?= BASE_URL ?>/checkout" class="checkout-form-main">
    <div class="checkout-layout">
        <div class="checkout-left">

            <!-- ─── ÉTAPE 1 : LIVRAISON ─── -->
            <section class="checkout-block">
                <h2><span class="block-num">1</span> Adresse de livraison</h2>

                <?php if (!empty($addresses)): ?>
                    <div class="address-picker">
                        <?php foreach ($addresses as $addr): ?>
                            <label class="address-option">
                                <input type="radio" name="address_id" value="<?= $addr['id'] ?>" 
                                       <?= $defaultAddr && $defaultAddr['id'] == $addr['id'] ? 'checked' : '' ?>>
                                <div class="address-card">
                                    <strong><?= htmlspecialchars($addr['full_name']) ?></strong>
                                    <?php if ($addr['is_default']): ?><span class="badge-default">Par défaut</span><?php endif; ?>
                                    <p><?= htmlspecialchars($addr['address']) ?></p>
                                    <p><?= htmlspecialchars($addr['city']) ?><?= $addr['postal_code'] ? ' - ' . htmlspecialchars($addr['postal_code']) : '' ?></p>
                                    <p><?= htmlspecialchars($addr['country']) ?></p>
                                    <p class="phone">📞 <?= htmlspecialchars($addr['phone']) ?></p>
                                </div>
                            </label>
                        <?php endforeach; ?>
                        <label class="address-option">
                            <input type="radio" name="address_id" value="0" id="newAddressRadio">
                            <div class="address-card new-address">
                                <strong>+ Nouvelle adresse</strong>
                            </div>
                        </label>
                    </div>
                <?php endif; ?>

                <div id="newAddressForm" class="new-address-form" <?= empty($addresses) ? '' : 'style="display:none"' ?>>
                    <div class="form-group">
                        <label>Nom complet *</label>
                        <input type="text" name="shipping_name" value="<?= htmlspecialchars($old['shipping_name'] ?? $user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Téléphone *</label>
                        <input type="tel" name="shipping_phone" value="<?= htmlspecialchars($old['shipping_phone'] ?? $user['phone'] ?? '') ?>" placeholder="6XX XX XX XX" required>
                    </div>
                    <div class="form-group">
                        <label>Adresse *</label>
                        <input type="text" name="shipping_address" value="<?= htmlspecialchars($old['shipping_address'] ?? $user['address'] ?? '') ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ville *</label>
                            <input type="text" name="shipping_city" value="<?= htmlspecialchars($old['shipping_city'] ?? $user['city'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Code postal</label>
                            <input type="text" name="shipping_postal" value="<?= htmlspecialchars($old['shipping_postal'] ?? $user['postal_code'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Pays *</label>
                        <input type="text" name="shipping_country" value="<?= htmlspecialchars($old['shipping_country'] ?? 'Cameroun') ?>" required>
                    </div>
                    <label class="checkbox-line">
                        <input type="checkbox" name="save_address" checked>
                        <span>Enregistrer cette adresse pour mes prochaines commandes</span>
                    </label>
                </div>
            </section>

            <!-- ─── ÉTAPE 2 : PAIEMENT ─── -->
            <section class="checkout-block">
                <h2><span class="block-num">2</span> Mode de paiement</h2>

                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="livraison" checked>
                        <div class="payment-card">
                            <span class="payment-icon">💵</span>
                            <div>
                                <strong>Paiement à la livraison</strong>
                                <p>Payez en espèces à la réception.</p>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="mobile_money">
                        <div class="payment-card">
                            <span class="payment-icon">📱</span>
                            <div>
                                <strong>Mobile Money</strong>
                                <p>MTN MoMo ou Orange Money.</p>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="carte">
                        <div class="payment-card">
                            <span class="payment-icon">💳</span>
                            <div>
                                <strong>Carte bancaire</strong>
                                <p>Visa, Mastercard (simulation).</p>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Détails Mobile Money -->
                <div class="payment-details" id="details-mobile_money" style="display:none">
                    <div class="form-group">
                        <label>Opérateur</label>
                        <select name="mobile_operator">
                            <option value="MTN">MTN Mobile Money</option>
                            <option value="ORANGE">Orange Money</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Numéro de téléphone</label>
                        <input type="tel" name="mobile_phone" placeholder="6XX XX XX XX">
                    </div>
                </div>

                <!-- Détails Carte -->
                <div class="payment-details" id="details-carte" style="display:none">
                    <div class="form-group">
                        <label>Numéro de carte</label>
                        <input type="text" name="card_number" placeholder="4242 4242 4242 4242" maxlength="19">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Expiration</label>
                            <input type="text" name="card_expiry" placeholder="MM/AA">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="text" name="card_cvv" placeholder="123" maxlength="4">
                        </div>
                    </div>
                </div>
            </section>

            <!-- ─── NOTE CLIENT ─── -->
            <section class="checkout-block">
                <h2><span class="block-num">3</span> Note (facultatif)</h2>
                <textarea name="customer_note" rows="3" placeholder="Instructions de livraison, précisions..."></textarea>
            </section>

        </div>

        <!-- ─── RÉCAP LATÉRAL ─── -->
        <aside class="checkout-summary">
            <h2>Votre commande</h2>
            <div class="summary-items">
                <?php foreach ($items as $item): ?>
                    <?php 
                    $imgSrc = !empty($item['image']) 
                        ? UPLOAD_URL . '/' . htmlspecialchars($item['image'])
                        : 'https://placehold.co/80x80/f5f5f5/999?text=img';
                    ?>
                    <div class="summary-item">
                        <div class="summary-item-img">
                            <img src="<?= $imgSrc ?>" alt="">
                            <span class="qty-badge"><?= $item['quantity'] ?></span>
                        </div>
                        <div class="summary-item-info">
                            <span><?= htmlspecialchars($item['name']) ?></span>
                            <span class="summary-item-price"><?= formatPrice((float)$item['price'] * (int)$item['quantity']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
           <div class="summary-total">
    <div class="summary-line">
        <span>Sous-total</span><span><?= formatPrice($subtotal) ?></span>
    </div>
    <?php if (!empty($coupon)): ?>
        <div class="summary-line summary-line-discount">
            <span>🏷️ <?= htmlspecialchars($coupon['code']) ?></span>
            <span>− <?= formatPrice($discount) ?></span>
        </div>
    <?php endif; ?>
    <div class="summary-line">
        <span>Livraison</span>
        <span><?= $shippingFee > 0 ? formatPrice($shippingFee) : '<span class="free-shipping">Gratuite</span>' ?></span>
    </div>
    <div class="summary-line summary-line-total">
        <span>Total</span><span><?= formatPrice($grandTotal) ?></span>
    </div>
</div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">
                Confirmer la commande
            </button>
            <div class="secure-badge">🔒 Transaction sécurisée</div>
        </aside>
    </div>
</form>

<script>
// Affichage dynamique de la nouvelle adresse
document.querySelectorAll('input[name="address_id"]').forEach(radio => {
    radio.addEventListener('change', e => {
        const form = document.getElementById('newAddressForm');
        if (e.target.value === '0') {
            form.style.display = 'block';
            form.querySelectorAll('input[required]').forEach(i => i.required = true);
        } else {
            form.style.display = 'none';
            form.querySelectorAll('input[required]').forEach(i => i.required = false);
        }
    });
});
if (!document.querySelector('input[name="address_id"]:checked')) {
    const f = document.getElementById('newAddressForm');
    if (f) f.style.display = 'block';
}

// Affichage des détails de paiement
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', e => {
        document.querySelectorAll('.payment-details').forEach(d => d.style.display = 'none');
        const target = document.getElementById('details-' + e.target.value);
        if (target) target.style.display = 'block';
    });
});
</script>
