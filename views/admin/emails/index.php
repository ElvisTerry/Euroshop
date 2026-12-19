<div class="admin-empty" style="background:#f0f9ff;border-color:#bae6fd;color:#075985;padding:20px;margin-bottom:20px">
    <p style="margin:0"> <strong>Simulation d'emails</strong> — Tous les emails sont enregistrés ici et dans <code>/storage/mails/</code></p>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Destinataire</th><th>Sujet</th><th>Envoyé le</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($emails as $e): ?>
            <tr>
                <td>
                    <strong><?= htmlspecialchars($e['to_name'] ?: '—') ?></strong>
                    <br><small class="text-muted"><?= htmlspecialchars($e['to_email']) ?></small>
                </td>
                <td><?= htmlspecialchars($e['subject']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($e['created_at'])) ?></td>
                <td class="td-actions">
                    <a href="<?= BASE_URL ?>/admin/emails/<?= $e['id'] ?>" class="btn btn-sm">Voir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($emails)): ?>
    <div class="admin-empty"><p>Aucun email envoyé.</p></div>
<?php endif; ?>
