<section class="catalog-hero">
    <div class="container">
        <h1>Catalogue</h1>
        <p>Découvrez notre sélection de produits soigneusement choisis.</p>
    </div>
</section>

<div class="container catalog-layout">
   <aside class="filters">
    <form method="GET" action="<?= BASE_URL ?>/products" class="filters-form">
        <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">

        <!-- Catégories -->
        <div class="filter-block">
            <h3>Catégories</h3>
            <ul>
                <li>
                    <a href="<?= BASE_URL ?>/products<?= $search ? '?q=' . urlencode($search) : '' ?>" 
                       class="<?= !$categoryId ? 'active' : '' ?>">Toutes</a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="<?= BASE_URL ?>/products?category=<?= $cat['id'] ?><?= $search ? '&q=' . urlencode($search) : '' ?>"
                           class="<?= $categoryId == $cat['id'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Prix -->
        <div class="filter-block">
            <h3>Prix (FCFA)</h3>
            <div class="price-inputs">
                <input type="number" name="min_price" placeholder="Min" value="<?= $minPrice !== null ? (int)$minPrice : '' ?>">
                <span>—</span>
                <input type="number" name="max_price" placeholder="Max" value="<?= $maxPrice !== null ? (int)$maxPrice : '' ?>">
            </div>
        </div>

        <!-- Disponibilité -->
        <div class="filter-block">
            <h3>Disponibilité</h3>
            <label class="filter-check">
                <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?>>
                <span>En stock uniquement</span>
            </label>
            <label class="filter-check">
                <input type="checkbox" name="on_sale" value="1" <?= $onSale ? 'checked' : '' ?>>
                <span>En promotion</span>
            </label>
        </div>

        <!-- Tri -->
        <div class="filter-block">
            <h3>Trier par</h3>
            <select name="sort" class="filter-select-full">
                <option value="recent"     <?= $sort === 'recent'     ? 'selected' : '' ?>>Plus récents</option>
                <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Prix croissant</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                <option value="name_asc"   <?= $sort === 'name_asc'   ? 'selected' : '' ?>>Nom A→Z</option>
                <option value="name_desc"  <?= $sort === 'name_desc'  ? 'selected' : '' ?>>Nom Z→A</option>
            </select>
        </div>

        <?php if ($categoryId): ?>
            <input type="hidden" name="category" value="<?= $categoryId ?>">
        <?php endif; ?>

        <div class="filter-actions">
            <button class="btn btn-primary btn-block">Appliquer</button>
            <a href="<?= BASE_URL ?>/products" class="btn btn-block">Réinitialiser</a>
        </div>
    </form>
</aside>


    <div class="product-list">
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <span class="empty-icon">🔍</span>
                <p>Aucun produit ne correspond à votre recherche.</p>
            </div>
        <?php else: ?>
            <div class="catalog-toolbar">
    <span class="catalog-count">
        <strong><?= number_format($total, 0, ',', ' ') ?></strong> produit<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?>
    </span>
</div>

            <div class="product-grid">
                <?php foreach ($products as $p): ?>
                    <?php 
                    $imgSrc = $p['main_image'] 
                        ? UPLOAD_URL . '/' . htmlspecialchars($p['main_image'])
                        : 'https://placehold.co/400x400/f5f5f5/999?text=' . urlencode($p['name']);
                    ?>
                  <article class="product-card">
    <button type="button" 
            class="wishlist-btn <?= in_array($p['id'], $wishlistIds ?? []) ? 'active' : '' ?>"
            data-product-id="<?= $p['id'] ?>"
            title="Ajouter aux favoris">♥</button>
    <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>" class="product-link">
        <div class="product-img-wrapper">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
            <?php if ($p['old_price'] && $p['old_price'] > $p['price']): ?>
                <span class="badge-promo">
                    -<?= round((1 - $p['price'] / $p['old_price']) * 100) ?>%
                </span>
            <?php endif; ?>
        </div>
        <div class="product-info">
            <span class="product-category"><?= htmlspecialchars($p['category_name'] ?? '') ?></span>
            <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
            <div class="product-price">
                <span class="price-current"><?= formatPrice((float)$p['price']) ?></span>
                <?php if ($p['old_price'] && $p['old_price'] > $p['price']): ?>
                    <span class="price-old"><?= formatPrice((float)$p['old_price']) ?></span>
                <?php endif; ?>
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

            <?php if ($totalPages > 1): ?>
                <nav class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?><?= $categoryId ? '&category='.$categoryId : '' ?><?= $search ? '&q='.urlencode($search) : '' ?>"
                           class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
