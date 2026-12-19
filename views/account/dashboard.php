<div class="page-header-simple">
    <h1>Bonjour, <?= htmlspecialchars($user['name']) ?> </h1>
    <p class="page-subtitle">Bienvenue dans votre espace personnel</p>
</div>

<div class="account-dashboard">
    <nav class="account-nav">
        <a href="<?= BASE_URL ?>/account" class="active"> Tableau de bord</a>
        <a href="<?= BASE_URL ?>/orders"> Mes commandes</a>
        <a href="<?= BASE_URL ?>/account/addresses"> Mes adresses</a>
        <a href="<?= BASE_URL ?>/logout"> Déconnexion</a>
    </nav>

    <div class="account-main">
        <section class="dashboard-cards">
            <a href="<?= BASE_URL ?>/orders" class="dash-card">
                <span class="dash-icon"></span>
                <span class="dash-label">Commandes</span>
                <span class="dash-value"><?= count($orders) ?></span>
            </a>
            <a href="<?= BASE_URL ?>/account/addresses" class="dash-card">
                <span class="dash-icon"></span>
                <span class="dash-label">Adresses</span>
                <span class="dash-value"><?= count($addresses) ?></span>
            </a>
            <a href="<?= BASE_URL ?>/cart" class="dash-card">
                <span class="dash-icon"></span>
                <span class="dash-label">Panier</span>
                <span class="dash-value"><?= $cartCount ?></span>
            </a>
        </section>

        <section class="dashboard-section">
            <h2>Informations personnelles</h2>
            <form method="POST" action="<?= BASE_URL ?>/account">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Code postal</label>
                        <input type="text" name="postal_code" value="<?= htmlspecialchars($user['postal_code'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Pays</label>
                        <input type="text" name="country" value="<?= htmlspecialchars($user['country'] ?? 'Cameroun') ?>">
                    </div>
                </div>
                <button class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </section>

        <?php if (!empty($orders)): ?>
        <section class="dashboard-section">
            <h2>Dernières commandes</h2>
            <div class="mini-orders">
                <?php foreach (array_slice($orders, 0, 3) as $o): ?>
                    <a href="<?= BASE_URL ?>/orders/<?= $o['id'] ?>" class="mini-order">
                        <span class="mini-order-ref"><?= htmlspecialchars($o['reference']) ?></span>
                        <span class="mini-order-date"><?= date('d/m/Y', strtotime($o['created_at'])) ?></span>
                        <span class="mini-order-total"><?= formatPrice((float)$o['total']) ?></span>
                        <span class="badge-status status-<?= $o['status'] ?>"><?= \App\Models\Order::statusLabel($o['status']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</div>
