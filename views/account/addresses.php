<div class="page-header-simple">
    <h1>Mes adresses</h1>
    <a href="<?= BASE_URL ?>/account" class="link-arrow-sm">← Mon compte</a>
</div>

<div class="addresses-layout">
    <div class="addresses-list">
        <?php if (empty($addresses)): ?>
            <p class="empty-msg">Aucune adresse enregistrée.</p>
        <?php else: ?>
            <?php foreach ($addresses as $addr): ?>
                <div class="address-block">
                    <div class="address-block-header">
                        <strong><?= htmlspecialchars($addr['label']) ?></strong>
                        <?php if ($addr['is_default']): ?><span class="badge-default">Par défaut</span><?php endif; ?>
                    </div>
                    <p><strong><?= htmlspecialchars($addr['full_name']) ?></strong></p>
                    <p><?= htmlspecialchars($addr['address']) ?></p>
                    <p><?= htmlspecialchars($addr['city']) ?><?= $addr['postal_code'] ? ' - ' . htmlspecialchars($addr['postal_code']) : '' ?></p>
                    <p><?= htmlspecialchars($addr['country']) ?></p>
                    <p class="phone">📞 <?= htmlspecialchars($addr['phone']) ?></p>

                    <div class="address-actions">
                        <button type="button" class="btn btn-sm" onclick="editAddress(<?= htmlspecialchars(json_encode($addr)) ?>)">✏️ Modifier</button>
                        <form method="POST" action="<?= BASE_URL ?>/account/addresses/delete" style="display:inline" onsubmit="return confirm('Supprimer cette adresse ?')">
                            <input type="hidden" name="id" value="<?= $addr['id'] ?>">
                            <button class="btn btn-sm btn-danger">🗑️</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/account/addresses/save" class="card form-card address-form" id="addressForm">
        <h2 id="formTitle">Nouvelle adresse</h2>
        <input type="hidden" name="id" id="addressId">

        <div class="form-group">
            <label>Libellé</label>
            <input type="text" name="label" id="label" value="Mon adresse" placeholder="Domicile, Bureau...">
        </div>
        <div class="form-group">
            <label>Nom complet *</label>
            <input type="text" name="full_name" id="full_name" required>
        </div>
        <div class="form-group">
            <label>Téléphone *</label>
            <input type="tel" name="phone" id="phone" placeholder="6XX XX XX XX" required>
        </div>
        <div class="form-group">
            <label>Adresse *</label>
            <input type="text" name="address" id="address" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Ville *</label>
                <input type="text" name="city" id="city" required>
            </div>
            <div class="form-group">
                <label>Code postal</label>
                <input type="text" name="postal_code" id="postal_code">
            </div>
        </div>
        <div class="form-group">
            <label>Pays *</label>
            <input type="text" name="country" id="country" value="Cameroun" required>
        </div>
        <label class="checkbox-line">
            <input type="checkbox" name="is_default" id="is_default">
            <span>Définir comme adresse par défaut</span>
        </label>

        <div class="form-actions">
            <button class="btn btn-primary">Enregistrer</button>
            <button type="button" class="btn" onclick="resetForm()" id="cancelBtn" style="display:none">Annuler</button>
        </div>
    </form>
</div>

<script>
function editAddress(a) {
    document.getElementById('formTitle').textContent = 'Modifier l\'adresse';
    document.getElementById('addressId').value   = a.id;
    document.getElementById('label').value        = a.label;
    document.getElementById('full_name').value    = a.full_name;
    document.getElementById('phone').value        = a.phone;
    document.getElementById('address').value      = a.address;
    document.getElementById('city').value         = a.city;
    document.getElementById('postal_code').value  = a.postal_code || '';
    document.getElementById('country').value      = a.country;
    document.getElementById('is_default').checked = a.is_default == 1;
    document.getElementById('cancelBtn').style.display = 'inline-block';
    document.getElementById('addressForm').scrollIntoView({ behavior: 'smooth' });
}
function resetForm() {
    document.getElementById('formTitle').textContent = 'Nouvelle adresse';
    document.getElementById('addressForm').reset();
    document.getElementById('addressId').value = '';
    document.getElementById('label').value = 'Mon adresse';
    document.getElementById('country').value = 'Cameroun';
    document.getElementById('cancelBtn').style.display = 'none';
}
</script>
