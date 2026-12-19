<div class="form-page-header">
    <a href="<?= BASE_URL ?>/admin/messages" class="link-arrow-sm"> Tous les messages</a>
    <h1><?= htmlspecialchars($message['subject']) ?></h1>
</div>

<div class="message-detail">
    <div class="panel">
        <div class="message-meta">
            <div class="message-from">
                <span class="client-avatar"><?= strtoupper(substr($message['name'], 0, 1)) ?></span>
                <div>
                    <strong><?= htmlspecialchars($message['name']) ?></strong>
                    <a href="mailto:<?= htmlspecialchars($message['email']) ?>" class="text-muted"><?= htmlspecialchars($message['email']) ?></a>
                </div>
            </div>
            <span class="message-date"><?= date('d/m/Y à H:i', strtotime($message['created_at'])) ?></span>
        </div>

        <div class="message-body">
            <?= nl2br(htmlspecialchars($message['message'])) ?>
        </div>

        <div class="message-actions">
            <a href="mailto:<?= htmlspecialchars($message['email']) ?>?subject=Re: <?= urlencode($message['subject']) ?>" 
               class="btn btn-primary"> Répondre par email</a>
            <form method="POST" action="<?= BASE_URL ?>/admin/messages/delete" onsubmit="return confirm('Supprimer ce message ?')">
                <input type="hidden" name="id" value="<?= $message['id'] ?>">
                <button class="btn btn-danger">🗑 Supprimer</button>
            </form>
        </div>
    </div>
</div>

