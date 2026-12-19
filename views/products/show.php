<div class="container product-detail-page">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?>/">Accueil</a>
        <span>/</span>
        <a href="<?= BASE_URL ?>/products">Catalogue</a>
        <?php if ($product['category_name']): ?>
            <span>/</span>
            <a href="<?= BASE_URL ?>/products?category=<?= $product['category_id'] ?>">
                <?= htmlspecialchars($product['category_name']) ?>
            </a>
        <?php endif; ?>
        <span>/</span>
        <span class="current"><?= htmlspecialchars($product['name']) ?></span>
    </nav>

    <div class="product-detail">
        <!-- Galerie -->
        <div class="product-gallery">
            <div class="gallery-main">
                <?php 
                $mainImg = $product['main_image'] 
                    ? UPLOAD_URL . '/' . htmlspecialchars($product['main_image'])
                    : 'https://placehold.co/600x600/f5f5f5/999?text=' . urlencode($product['name']);
                ?>
                <img src="<?= $mainImg ?>" alt="<?= htmlspecialchars($product['name']) ?>" id="mainImage">
            </div>
            <?php if (count($product['images']) > 1): ?>
                <div class="gallery-thumbs">
                    <?php foreach ($product['images'] as $img): ?>
                        <button class="thumb <?= $img['is_primary'] ? 'active' : '' ?>"
                                onclick="document.getElementById('mainImage').src='<?= UPLOAD_URL . '/' . htmlspecialchars($img['filename']) ?>'">
                            <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($img['filename']) ?>" 
                                 alt="" loading="lazy">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Infos -->
        <div class="product-detail-info">
            <span class="product-category"><?= htmlspecialchars($product['category_name'] ?? '') ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <button type="button" 
        class="wishlist-btn-detail <?= $inWishlist ? 'active' : '' ?>"
        data-product-id="<?= $product['id'] ?>">
    <span class="heart">♥</span>
    <span class="label"><?= $inWishlist ? 'Retirer des favoris' : 'Ajouter aux favoris' ?></span>
</button>


            <?php $pr = \App\Models\Product::pricing($product); ?>
            <div class="product-detail-price">
                <span class="price-current"><?= formatPrice($pr['price']) ?></span>
                <?php if ($pr['old']): ?>
                    <span class="price-old"><?= formatPrice($pr['old']) ?></span>
                    <span class="badge-promo">-<?= $pr['discount'] ?>%</span>
                <?php endif; ?>
                <?php if ($pr['flash']): ?>
                    <span class="badge-flash">⚡ FLASH</span>
                <?php endif; ?>
            </div>


            <div class="stock-status <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                <?= $product['stock'] > 0 
                    ? '✓ En stock (' . $product['stock'] . ' disponibles)' 
                    : '✗ Rupture de stock' ?>
            </div>

            <p class="product-description">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </p>

            <?php if ($product['stock'] > 0): ?>
                <form method="POST" action="<?= BASE_URL ?>/cart/add" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <div class="qty-selector">
                        <button type="button" onclick="this.parentNode.querySelector('input').stepDown()">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button type="button" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg">Ajouter au panier</button>
                </form>
            <?php else: ?>
                <button class="btn btn-disabled btn-lg" disabled>Indisponible</button>
            <?php endif; ?>

            <ul class="product-meta">
                <li> Livraison sous 3-5 jours</li>
                <li> Retour gratuit sous 14 jours</li>
                <li> Paiement sécurisé</li>
            </ul>
        </div>
    </div>

    <!-- ═══ SECTION AVIS ═══ -->
    <section class="reviews-section">
        <h2>Avis clients</h2>
    
        <div class="reviews-layout">
            <aside class="reviews-summary">
                <div class="rating-big">
                    <span class="rating-number"><?= number_format($avgRating['avg'], 1) ?></span>
                    <span class="rating-stars-big">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="<?= $i <= round($avgRating['avg']) ? 'star-filled' : 'star-empty' ?>">★</span>
                        <?php endfor; ?>
                    </span>
                    <span class="rating-count"><?= $avgRating['total'] ?> avis</span>
                </div>
    
                <?php if ($avgRating['total'] > 0): ?>
                    <div class="rating-distribution">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <?php 
                            $count = $ratingDist[$i] ?? 0;
                            $percent = $avgRating['total'] > 0 ? ($count / $avgRating['total']) * 100 : 0;
                            ?>
                            <div class="dist-row">
                                <span class="dist-label"><?= $i ?> ★</span>
                                <div class="dist-bar">
                                    <div class="dist-fill" style="width: <?= $percent ?>%"></div>
                                </div>
                                <span class="dist-count"><?= $count ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </aside>
    
            <div class="reviews-content">
                <?php if ($canReview): ?>
                    <details class="review-form-wrap">
                        <summary class="btn btn-primary">✍ Laisser un avis</summary>
                        <form method="POST" action="<?= BASE_URL ?>/reviews" class="review-form">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <div class="form-group">
                                <label>Votre note</label>
                                <div class="star-picker">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" <?= $i == 5 ? 'checked' : '' ?>>
                                        <label for="star<?= $i ?>">★</label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Titre (facultatif)</label>
                                <input type="text" name="title" placeholder="Ex: Excellent produit">
                            </div>
                            <div class="form-group">
                                <label>Votre avis *</label>
                                <textarea name="comment" rows="4" required minlength="10" placeholder="Partagez votre expérience..."></textarea>
                            </div>
                            <button class="btn btn-primary">Publier mon avis</button>
                        </form>
                    </details>
                <?php elseif (!\App\Core\Session::isLoggedIn()): ?>
                    <p class="review-login-cta">
                        <a href="<?= BASE_URL ?>/login">Connectez-vous</a> pour laisser un avis.
                    </p>
                <?php else: ?>
                    <p class="review-login-cta">Vous avez déjà laissé un avis sur ce produit.</p>
                <?php endif; ?>
    
                <?php if (empty($reviews)): ?>
                    <p class="no-reviews">Aucun avis pour le moment. Soyez le premier !</p>
                <?php else: ?>
                    <div class="reviews-list">
                        <?php foreach ($reviews as $r): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="review-author">
                                        <span class="review-avatar"><?= strtoupper(substr($r['user_name'], 0, 1)) ?></span>
                                        <div>
                                            <strong><?= htmlspecialchars($r['user_name']) ?></strong>
                                            <div class="review-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <span class="<?= $i <= $r['rating'] ? 'star-filled' : 'star-empty' ?>">★</span>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="review-date"><?= date('d/m/Y', strtotime($r['created_at'])) ?></span>
                                </div>
                                <?php if ($r['title']): ?><h4 class="review-title"><?= htmlspecialchars($r['title']) ?></h4><?php endif; ?>
                                <p class="review-comment"><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($similar)): ?>
        <section class="similar-products">
            <h2>Vous aimerez aussi</h2>
            <div class="product-grid">
                <?php foreach ($similar as $p): ?>
                    <?php 
                    $imgSrc = $p['main_image'] 
                        ? UPLOAD_URL . '/' . htmlspecialchars($p['main_image'])
                        : 'https://placehold.co/400x400/f5f5f5/999?text=' . urlencode($p['name']);
                    ?>
                    <article class="product-card">
                        <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>" class="product-link">
                            <div class="product-img-wrapper">
                                <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                                <div class="product-price">
                                    <span class="price-current"><?= formatPrice(\App\Models\Product::effectivePrice($p)) ?></span>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
