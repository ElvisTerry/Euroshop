<div class="auth-box">
    <h1>Mot de passe oublié</h1>
    <p>Saisissez l'adresse email de votre compte : nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>
    <form method="POST" action="<?= BASE_URL ?>/password/forgot">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required autofocus>
        </div>
        <button class="btn btn-primary btn-block">Envoyer le lien</button>
    </form>
    <p class="text-center"><a href="<?= BASE_URL ?>/login">Retour à la connexion</a></p>
</div>
