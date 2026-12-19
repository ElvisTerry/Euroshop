<?php $old = \App\Core\Session::get('old_input', []); \App\Core\Session::remove('old_input'); ?>
<div class="auth-box">
    <h1>Inscription</h1>
    <form method="POST" action="<?= BASE_URL ?>/register">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="name" required value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Mot de passe (min. 8 caractères)</label>
            <input type="password" name="password" required minlength="8" maxlength="72">
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirm" required minlength="8" maxlength="72">
        </div>
        <button class="btn btn-primary btn-block">Créer mon compte</button>
    </form>
    <p class="text-center">Déjà inscrit ? <a href="<?= BASE_URL ?>/login">Connectez-vous</a></p>
</div>
