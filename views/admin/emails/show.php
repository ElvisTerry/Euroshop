<div class="form-page-header">
    <a href="<?= BASE_URL ?>/admin/emails" class="link-arrow-sm"> Tous les emails</a>
    <h1><?= htmlspecialchars($email['subject']) ?></h1>
</div>

<div class="panel">
    <div class="message-meta">
        <div>
            <p><strong>À :</strong> <?= htmlspecialchars($email['to_name'] ?: $email['to_email']) ?> &lt;<?= htmlspecialchars($email['to_email']) ?>&gt;</p>
            <p><strong>Envoyé :</strong> <?= date('d/m/Y à H:i:s', strtotime($email['created_at'])) ?></p>
        </div>
    </div>

    <div class="email-preview">
        <?= $email['body'] ?>
    </div>
</div>
