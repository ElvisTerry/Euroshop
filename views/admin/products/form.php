<div class="form-page-header">
    <a href="<?= BASE_URL ?>/admin/products" class="link-arrow-sm"> Tous les produits</a>
    <h1><?= $product ? 'Modifier le produit' : 'Nouveau produit' ?></h1>
</div>

<form method="POST" action="<?= BASE_URL ?>/admin/products/save" enctype="multipart/form-data" class="admin-form">
    <?php if ($product): ?>
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <?php endif; ?>

    <div class="form-layout">
        <div class="form-main">
            <div class="panel">
                <div class="panel-header"><h2>Informations générales</h2></div>
                <div class="form-group">
                    <label>Nom du produit *</label>
                    <input type="text" name="name" required 
                           value="<?= htmlspecialchars($product['name'] ?? '') ?>"
                           placeholder="Ex: Smartphone Galaxy X">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="6" 
                              placeholder="Décrivez votre produit..."><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="category_id">
                        <option value="">- Aucune -</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" 
                                <?= ($product && $product['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header"><h2>Images</h2></div>

                <?php if ($product && !empty($product['images'])): ?>
                    <div class="image-gallery-admin">
                        <?php foreach ($product['images'] as $img): ?>
                            <div class="image-admin-item">
                                <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($img['filename']) ?>">
                                <?php if ($img['is_primary']): ?>
                                    <span class="primary-tag">★ Principale</span>
                                <?php endif; ?>
                                <div class="image-admin-actions">
                                    <?php if (!$img['is_primary']): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/admin/products/set-primary">
                                            <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                            <button class="btn btn-xs" title="Définir principale">★</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= BASE_URL ?>/admin/products/delete-image" 
                                          onsubmit="return confirm('Supprimer cette image ?')">
                                        <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <button class="btn btn-xs btn-danger" title="Supprimer">🗑</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="form-group" style="margin-top:20px">
                    <label>Ajouter des images</label>
                    <input type="file" name="images[]" accept="image/*" multiple>
                    <small class="text-muted">Formats : JPG, PNG, WebP, GIF. Vous pouvez sélectionner plusieurs fichiers.</small>
                </div>
            </div>
        </div>

        <aside class="form-side">
            <div class="panel">
                <div class="panel-header"><h2>Prix & Stock</h2></div>
                <div class="form-group">
                    <label>Prix (FCFA) *</label>
                    <input type="number" step="1" name="price" required 
                           value="<?= $product['price'] ?? '' ?>" placeholder="Ex: 25000">
                </div>
                <div class="form-group">
                    <label>Ancien prix (FCFA)</label>
                    <input type="number" step="1" name="old_price" 
                           value="<?= $product['old_price'] ?? '' ?>" placeholder="Pour afficher une promo">
                </div>
                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" required value="<?= $product['stock'] ?? 0 ?>">
                </div>
            </div>

            <div class="panel">
                <div class="panel-header"><h2>Publication</h2></div>
                <label class="checkbox-line">
                    <input type="checkbox" name="is_active" 
                        <?= (!$product || $product['is_active']) ? 'checked' : '' ?>>
                    <span>Produit visible dans la boutique</span>
                </label>

                <div class="form-actions-vertical">
                    <button class="btn btn-primary btn-block"> Enregistrer</button>
                    <a href="<?= BASE_URL ?>/admin/products" class="btn btn-block">Annuler</a>
                </div>
            </div>

            <?php if ($product): ?>
                <div class="panel panel-meta">
                    <p class="text-muted">ID : <strong><?= $product['id'] ?></strong></p>
                    <p class="text-muted">Créé le : <strong><?= date('d/m/Y', strtotime($product['created_at'])) ?></strong></p>
                    <a href="<?= BASE_URL ?>/products/<?= $product['id'] ?>" target="_blank" class="btn btn-sm btn-block" style="margin-top:12px">
                        👁 Voir sur le site
                    </a>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</form>
