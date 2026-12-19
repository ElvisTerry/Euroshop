<?php if ($unreadCount > 0): ?>
    <div class="toolbar-alert" style="margin-bottom:20px;display:inline-block">
         <?= $unreadCount ?> message(s) non lu(s)
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Statut</th><th>Nom</th><th>Email</th><th>Sujet</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($messages as $m): ?>
            <tr style="<?= !$m['is_read'] ? 'font-weight:600' : '' ?>">
                <td>
                    <?= $m['is_read'] 
                        ? '<span class="badge-status status-livree">Lu</span>' 
                        : '<span class="badge-status status-en_attente">Non lu</span>' ?>
                </td>
                <td><?= htmlspecialchars($m['name']) ?></td>
                <td><?= htmlspecialchars($m['email']) ?></td>
                <td><?= htmlspecialchars($m['subject']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                <td class="td-actions">
                    <a href="<?= BASE_URL ?>/admin/messages/<?= $m['id'] ?>" class="btn btn-sm">Lire</a>
                    <form method="POST" action="<?= BASE_URL ?>/admin/messages/delete" style="display:inline" onsubmit="return confirm('Supprimer ?')">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button class="btn btn-sm btn-danger">🗑</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($messages)): ?>
    <div class="admin-empty"><p>Aucun message pour le moment.</p></div>
<?php endif; ?>


