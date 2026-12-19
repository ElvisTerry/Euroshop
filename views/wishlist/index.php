<div class="page-header-simple">
    <h1>Ma liste d'envies</h1>
    <span class="page-subtitle"><?= count($items) ?> article<?= count($items) > 1 ? 's' : '' ?></span>
</div>

<?php if (empty($items)): ?>
    <div class="empty-cart">
        <div class="empty-icon">❤</div>
        <h2>Votre liste d'envies est vide</h2>
        <p>Ajoutez vos coups de cœur en cliquant sur le cœur des produits.</p>
        <a href="<?= BASE_URL ?>/products" class="btn btn-primary btn-lg">Découvrir la boutique</a>
    </div>
<?php else: ?>
    <div class="product-grid" style="padding-bottom:80px">
        <?php foreach ($items as $p): ?>
            <?php 
            $imgSrc = !empty($p['main_image'])
                ? UPLOAD_URL . '/' . htmlspecialchars($p['main_image'])
                : 'https://placehold.co/400x400/f5f5f5/999?text=' . urlencode($p['name']);
            ?>
            <article class="product-card">
                <button type="button" 
                        class="wishlist-btn active"
                        data-product-id="<?= $p['id'] ?>"
                        title="Retirer des favoris">♥</button>
                <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>" class="product-link">
                    <div class="product-img-wrapper">
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($p['category_name'] ?? '') ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                        <div class="product-price">
                            <span class="price-current"><?= formatPrice((float)$p['price']) ?></span>
                        </div>
                    </div>
                </a>
                <form method="POST" action="<?= BASE_URL ?>/cart/add" class="product-action">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button class="btn-add" <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
                        <?= $p['stock'] <= 0 ? 'Rupture' : 'Ajouter au panier' ?>
                    </button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
