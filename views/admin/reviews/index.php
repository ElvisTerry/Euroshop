<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr><th>Produit</th><th>Client</th><th>Note</th><th>Commentaire</th><th>Date</th><th>Statut</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($reviews as $r): ?>
            <tr>
                <td><strong><?= htmlspecialchars($r['product_name']) ?></strong></td>
                <td><?= htmlspecialchars($r['user_name']) ?></td>
                <td>
                    <span class="review-stars-inline">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="<?= $i <= $r['rating'] ? 'star-filled' : 'star-empty' ?>">★</span>
                        <?php endfor; ?>
                    </span>
                </td>
                <td style="max-width:360px">
                    <?php if ($r['title']): ?><strong><?= htmlspecialchars($r['title']) ?></strong><br><?php endif; ?>
                    <small><?= htmlspecialchars(mb_substr($r['comment'], 0, 120)) ?><?= mb_strlen($r['comment']) > 120 ? '…' : '' ?></small>
                </td>
                <td><?= date('d/m/Y', strtotime($r['created_at'])) ?></td>
                <td>
                    <span class="badge-status <?= $r['is_approved'] ? 'status-livree' : 'status-en_attente' ?>">
                        <?= $r['is_approved'] ? 'Publié' : 'En attente' ?>
                    </span>
                </td>
                <td class="td-actions">
                    <?php if (!$r['is_approved']): ?>
                        <form method="POST" action="<?= BASE_URL ?>/admin/reviews/approve" style="display:inline">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button class="btn btn-sm btn-primary">✓ Approuver</button>
                        </form>
                    <?php endif; ?>
                    <form method="POST" action="<?= BASE_URL ?>/admin/reviews/reject" style="display:inline" onsubmit="return confirm('Supprimer cet avis ?')">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <button class="btn btn-sm btn-danger">🗑</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (empty($reviews)): ?>
    <div class="admin-empty"><p>Aucun avis pour le moment.</p></div>
<?php endif; ?>
