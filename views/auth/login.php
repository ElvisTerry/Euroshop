<div class="auth-box">
    <h1>Connexion</h1>
    <form method="POST" action="<?= BASE_URL ?>/login">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required autofocus>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button class="btn btn-primary btn-block">Se connecter</button>
    </form>
    <p class="text-center"><a href="<?= BASE_URL ?>/password/forgot">Mot de passe oublié ?</a></p>
    <p class="text-center">Pas de compte ? <a href="<?= BASE_URL ?>/register">Inscrivez-vous</a></p>
</div>
