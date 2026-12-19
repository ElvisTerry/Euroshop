<div class="auth-box">
    <h1>Nouveau mot de passe</h1>
    <form method="POST" action="<?= BASE_URL ?>/password/reset">
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-group">
            <label>Nouveau mot de passe (min. 8 caractères)</label>
            <input type="password" name="password" required minlength="8" maxlength="72" autofocus>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirm" required minlength="8" maxlength="72">
        </div>
        <button class="btn btn-primary btn-block">Enregistrer le mot de passe</button>
    </form>
</div>
