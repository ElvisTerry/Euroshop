<section class="hero">
    <h1>Bienvenue sur <?= APP_NAME ?></h1>
    <p>Découvrez nos meilleures offres en électronique, mode, maison et sport.</p>
    <a href="<?= BASE_URL ?>/products" class="btn btn-primary">Voir le catalogue →</a>
</section>
<?php if (!empty($flashSales)): ?>
<section class="flash-sale-section">
    <div class="flash-header">
        <h2>⚡ Ventes flash</h2>
        <span class="flash-sub">Offres à durée limitée</span>
    </div>
    <div class="product-grid">
        <?php foreach ($flashSales as $p): ?>
            <?php 
            $imgSrc = $p['main_image'] 
                ? UPLOAD_URL . '/' . htmlspecialchars($p['main_image'])
                : 'https://placehold.co/400x400/f5f5f5/999?text=' . urlencode($p['name']);
            $flashPrice = (float) $p['flash_sale_price'];
            $originalPrice = (float) $p['price'];
            $discount = $originalPrice > 0 ? round((1 - $flashPrice / $originalPrice) * 100) : 0;
            $inWishlist = in_array($p['id'], $wishlistIds ?? []);
            ?>
            <article class="product-card">
                <button type="button" 
                        class="wishlist-btn <?= $inWishlist ? 'active' : '' ?>"
                        data-product-id="<?= $p['id'] ?>"
                        title="Ajouter aux favoris">♥</button>
                <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>" class="product-link">
                    <div class="product-img-wrapper">
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                        <span class="badge-promo">-<?= $discount ?>%</span>
                        <span class="badge-flash">⚡ FLASH</span>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($p['category_name'] ?? '') ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                        <div class="product-price">
                            <span class="price-current"><?= formatPrice($flashPrice) ?></span>
                            <span class="price-old"><?= formatPrice($originalPrice) ?></span>
                        </div>
                    </div>
                </a>
                <div class="flash-countdown" data-ends="<?= $p['flash_sale_ends_at'] ?>"></div>
                <form method="POST" action="<?= BASE_URL ?>/cart/add" class="product-action">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button class="btn-add" <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
                        <?= $p['stock'] <= 0 ? 'Rupture' : 'Ajouter au panier' ?>
                    </button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section>
    <h2>Catégories</h2>
    <div class="grid grid-4">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>/products?category=<?= $cat['id'] ?>" class="card category-card">
                <h3><?= htmlspecialchars($cat['name']) ?></h3>
                <p><?= htmlspecialchars($cat['description'] ?? '') ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Produits populaires</h2>
    <div class="grid grid-4">
        <?php foreach ($products as $p): ?>
            <div class="card product-card">
                <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>">
                    <div class="product-img">
                        <?php if ($p['image']): ?>
                            <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($p['image']) ?>" alt="">
                        <?php else: ?>
                            <span class="placeholder">📦</span>
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                </a>
                <p class="price">
                    <?= number_format($p['price'], 2, ',', ' ') ?> <?= CURRENCY ?>
                    <?php if ($p['old_price']): ?>
                        <span class="old-price"><?= number_format($p['old_price'], 2, ',', ' ') ?> <?= CURRENCY ?></span>
                    <?php endif; ?>
                </p>
                <form method="POST" action="<?= BASE_URL ?>/cart/add">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button class="btn btn-primary btn-block">Ajouter au panier</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</section>