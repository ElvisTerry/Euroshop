<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Erreur — <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="error-body">
<main class="container">
    <div class="error-page-modern">
        <div class="error-icon">⚠️</div>
        <h1>Oups, une erreur est survenue</h1>
        <p>Un incident technique empêche d'afficher cette page. Il a été enregistré : réessayez dans quelques instants.</p>
        <p class="error-ref">Référence de l'incident : <code>#<?= htmlspecialchars($requestId) ?></code></p>
        <div class="error-actions">
            <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-lg">Retour à l'accueil</a>
            <a href="javascript:location.reload()" class="btn btn-lg">Réessayer</a>
        </div>
        <?php if (!empty($debug)): ?>
            <div class="error-debug">
                <strong>Mode debug (visible uniquement en local)</strong>
                <p><?= htmlspecialchars($debug['where']) ?></p>
                <p><?= htmlspecialchars($debug['message']) ?></p>
                <?php if ($debug['trace'] !== ''): ?><pre><?= htmlspecialchars($debug['trace']) ?></pre><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
