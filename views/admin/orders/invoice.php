<?php
use App\Core\Session;
$company = 'EuroShop SARL';
$companyAddr = 'Avenue de la Liberté, Douala, Cameroun';
$companyPhone = '+237 6 XX XX XX XX';
$companyEmail = 'contact@euroshop.cm';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture <?= htmlspecialchars($order['reference']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', Arial, sans-serif; color: #1a1a1a; padding: 40px; font-size: 13px; line-height: 1.5; }
        .invoice { max-width: 800px; margin: 0 auto; }
        .invoice-header { display: flex; justify-content: space-between; padding-bottom: 24px; border-bottom: 2px solid #1a1a1a; margin-bottom: 30px; }
        .invoice-brand h1 { font-size: 28px; letter-spacing: 0.05em; margin-bottom: 6px; }
        .invoice-brand p { color: #666; font-size: 12px; }
        .invoice-meta { text-align: right; }
        .invoice-meta h2 { font-size: 22px; margin-bottom: 8px; }
        .invoice-meta p { font-size: 12px; color: #444; }
        .invoice-parties { display: flex; justify-content: space-between; margin-bottom: 40px; gap: 40px; }
        .invoice-parties > div { flex: 1; }
        .invoice-parties h3 { font-size: 11px; text-transform: uppercase; letter-spacing: 0.1em; color: #999; margin-bottom: 10px; }
        .invoice-parties p { font-size: 13px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th { text-align: left; padding: 12px 8px; background: #f5f5f5; font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; border-bottom: 1px solid #ddd; }
        td { padding: 12px 8px; border-bottom: 1px solid #eee; }
        td.text-right, th.text-right { text-align: right; }
        .invoice-totals { margin-left: auto; width: 300px; }
        .invoice-totals .line { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13px; }
        .invoice-totals .total { border-top: 2px solid #1a1a1a; margin-top: 8px; padding-top: 12px; font-size: 16px; font-weight: bold; }
        .invoice-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 11px; color: #888; text-align: center; }
        .no-print { text-align: center; margin-top: 30px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
<div class="invoice">
    <div class="invoice-header">
        <div class="invoice-brand">
            <h1>EuroShop</h1>
            <p><?= $company ?></p>
            <p><?= $companyAddr ?></p>
            <p><?= $companyPhone ?> — <?= $companyEmail ?></p>
        </div>
        <div class="invoice-meta">
            <h2>FACTURE</h2>
            <p><strong>N° :</strong> <?= htmlspecialchars($order['reference']) ?></p>
            <p><strong>Date :</strong> <?= date('d/m/Y', strtotime($order['created_at'])) ?></p>
        </div>
    </div>

    <div class="invoice-parties">
        <div>
            <h3>Facturé à</h3>
            <p>
                <strong><?= htmlspecialchars($order['customer_name'] ?? $order['shipping_name']) ?></strong><br>
                <?= htmlspecialchars($order['customer_email'] ?? '') ?><br>
                <?php if ($order['customer_phone']): ?><?= htmlspecialchars($order['customer_phone']) ?><?php endif; ?>
            </p>
        </div>
        <div>
            <h3>Livré à</h3>
            <p>
                <strong><?= htmlspecialchars($order['shipping_name']) ?></strong><br>
                <?= htmlspecialchars($order['shipping_address']) ?><br>
                <?= htmlspecialchars($order['shipping_postal']) ?> <?= htmlspecialchars($order['shipping_city']) ?><br>
                <?= htmlspecialchars($order['shipping_country']) ?>
            </p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th class="text-right">Prix unitaire</th>
                <th class="text-right">Qté</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($order['items'] as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it['product_name']) ?></td>
                <td class="text-right"><?= formatPrice((float)$it['price']) ?></td>
                <td class="text-right"><?= $it['quantity'] ?></td>
                <td class="text-right"><?= formatPrice((float)$it['price'] * (int)$it['quantity']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="invoice-totals">
        <div class="line"><span>Total HT</span><span><?= formatPrice((float)$order['total'] / 1.1925) ?></span></div>
        <div class="line"><span>TVA (19,25 %)</span><span><?= formatPrice((float)$order['total'] - ((float)$order['total'] / 1.1925)) ?></span></div>
        <div class="line total"><span>TOTAL TTC</span><span><?= formatPrice((float)$order['total']) ?></span></div>
    </div>

    <div class="invoice-footer">
        <p>Merci pour votre achat chez EuroShop.</p>
        <p>Paiement : <?= match($order['payment_method']) {
            'mobile_money' => 'Mobile Money',
            'carte'        => 'Carte bancaire',
            default        => 'À la livraison',
        } ?> — Statut : <?= \App\Models\Order::statusLabel($order['status']) ?></p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" style="padding:10px 24px;background:#1a1a1a;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:14px">
            🖨 Imprimer la facture
        </button>
    </div>
</div>
</body>
</html>
