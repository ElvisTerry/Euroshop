<div class="panel" style="max-width:700px">
    <div class="panel-header"><h2>Bannière promotionnelle</h2></div>

    <form method="POST" action="<?= BASE_URL ?>/admin/settings/save">
        <label class="checkbox-line">
            <input type="checkbox" name="promo_banner_active" 
                   <?= ($settings['promo_banner_active'] ?? '0') === '1' ? 'checked' : '' ?>>
            <span>Afficher la bannière en haut du site</span>
        </label>

        <div class="form-group">
            <label>Texte de la bannière</label>
            <input type="text" name="promo_banner_text" 
                   value="<?= htmlspecialchars($settings['promo_banner_text'] ?? '') ?>"
                   placeholder="Ex:  Livraison gratuite dès 50 000 FCFA">
        </div>

        <div class="form-group">
            <label>Lien (au clic)</label>
            <input type="text" name="promo_banner_link" 
                   value="<?= htmlspecialchars($settings['promo_banner_link'] ?? '/products') ?>"
                   placeholder="/products">
        </div>

        <button class="btn btn-primary">Enregistrer</button>
    </form>
</div>
