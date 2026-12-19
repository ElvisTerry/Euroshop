<?php
namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected string $table = 'orders';

    // Transitions de statut autorisées (machine d'états des commandes)
    public const TRANSITIONS = [
        'en_attente' => ['payee', 'expediee', 'annulee'],
        'payee'      => ['expediee', 'annulee'],
        'expediee'   => ['livree'],
        'livree'     => [],
        'annulee'    => [],
    ];

    // Statuts vers lesquels une commande peut évoluer depuis son statut actuel
    public static function allowedTransitions(string $status): array
    {
        return self::TRANSITIONS[$status] ?? [];
    }

    // Vrai si le passage $from → $to est autorisé
    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    /**
     * Crée une commande. Le serveur fait foi : prix, stock, coupon et total sont recalculés
     * ici, sous verrou, à partir de la base (les montants du panier ne sont jamais crus).
     * Lève OrderException pour toute erreur métier (stock, produit indisponible, coupon).
     */
    public function create(array $data, array $items): int
    {
        if (empty($items)) {
            throw new OrderException('Votre panier est vide.');
        }

        $reference = 'CMD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $userId    = (int) $data['user_id'];

        // Quantités demandées par produit, triées par id pour éviter les deadlocks
        $wanted = [];
        foreach ($items as $item) {
            $pid = (int) $item['product_id'];
            $wanted[$pid] = ($wanted[$pid] ?? 0) + max(1, (int) $item['quantity']);
        }
        ksort($wanted);

        $this->db->beginTransaction();
        try {
            // 1. Verrouiller les produits et recalculer les lignes avec les prix actuels
            $lines    = [];
            $subtotal = 0.0;
            $stmtProd = $this->db->prepare("SELECT * FROM products WHERE id = ? FOR UPDATE");
            foreach ($wanted as $pid => $qty) {
                $stmtProd->execute([$pid]);
                $product = $stmtProd->fetch();
                $stmtProd->closeCursor();

                if (!$product || !(int) $product['is_active']) {
                    throw new OrderException("Un article de votre panier n'est plus disponible.");
                }
                if ((int) $product['stock'] < $qty) {
                    throw new OrderException(
                        'Stock insuffisant pour « ' . $product['name'] . ' » (' . (int) $product['stock'] . ' disponible(s)).'
                    );
                }

                $unit = Product::effectivePrice($product);
                $lines[] = [
                    'product_id' => (int) $pid,
                    'name'       => $product['name'],
                    'quantity'   => $qty,
                    'price'      => $unit,
                ];
                $subtotal += $unit * $qty;
            }

            // 2. Revalider le coupon (ligne verrouillée) et réserver une utilisation
            $discount     = 0.0;
            $freeShipping = false;
            $couponCode   = null;
            if (!empty($data['coupon_code'])) {
                $couponModel = new Coupon();
                $res = $couponModel->validate((string) $data['coupon_code'], $subtotal, $userId, true);
                if (!$res['valid']) {
                    throw new OrderException($res['message']);
                }
                if (!$couponModel->incrementUse((int) $res['coupon']['id'])) {
                    throw new OrderException("Ce code a atteint sa limite d'utilisation.");
                }
                $discount     = (float) $res['discount'];
                $freeShipping = (bool) $res['free_shipping'];
                $couponCode   = $res['coupon']['code'];
            }

            // 3. Total final : articles - remise + livraison
            $shipping = $freeShipping ? 0.0 : Cart::shippingFor($subtotal);
            $total    = max(0.0, $subtotal - $discount) + $shipping;

            // 4. Statut initial : paiement en ligne simulé = payée ; à la livraison = en attente
            $paymentMethod = $data['payment_method'] ?? 'livraison';
            $status        = $paymentMethod === 'livraison' ? 'en_attente' : 'payee';

            $stmt = $this->db->prepare("
                INSERT INTO orders (user_id, reference, total, status,
                    shipping_name, shipping_address, shipping_city, shipping_postal,
                    shipping_country, payment_method, payment_reference,
                    coupon_code, discount, customer_note)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                $userId,
                $reference,
                $total,
                $status,
                $data['shipping_name'],
                $data['shipping_address'],
                $data['shipping_city'],
                $data['shipping_postal'],
                $data['shipping_country'] ?? 'Cameroun',
                $paymentMethod,
                $data['payment_reference'] ?? null,
                $couponCode,
                $discount,
                $data['customer_note'] ?? null,
            ]);
            $orderId = (int) $this->db->lastInsertId();

            // 5. Lignes de commande + décrément atomique du stock
            $productModel = new Product();
            $stmtItem = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
                VALUES (?,?,?,?,?)
            ");
            foreach ($lines as $line) {
                if (!$productModel->decrementStock($line['product_id'], $line['quantity'])) {
                    throw new OrderException('Stock insuffisant pour « ' . $line['name'] . ' ».');
                }
                $stmtItem->execute([
                    $orderId,
                    $line['product_id'],
                    $line['name'],
                    $line['quantity'],
                    $line['price'],
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Change le statut d'une commande en respectant la machine d'états.
     * Une annulation remet le stock et libère l'utilisation du coupon, dans la même transaction.
     * @return array{ok: bool, message: string}
     */
    public function changeStatus(int $id, string $newStatus): array
    {
        if (!array_key_exists($newStatus, self::TRANSITIONS)) {
            return ['ok' => false, 'message' => 'Statut invalide.'];
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT id, status, coupon_code FROM orders WHERE id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $order = $stmt->fetch();

            if (!$order) {
                $this->db->rollBack();
                return ['ok' => false, 'message' => 'Commande introuvable.'];
            }
            if ($order['status'] === $newStatus) {
                $this->db->rollBack();
                return ['ok' => false, 'message' => 'La commande a déjà ce statut.'];
            }
            if (!self::canTransition($order['status'], $newStatus)) {
                $this->db->rollBack();
                return [
                    'ok'      => false,
                    'message' => 'Changement impossible : de « ' . self::statusLabel($order['status'])
                               . ' » vers « ' . self::statusLabel($newStatus) . ' ».',
                ];
            }

            if ($newStatus === 'annulee') {
                $this->restoreAfterCancel($order);
            }

            $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$newStatus, $id]);
            $this->db->commit();
            return ['ok' => true, 'message' => $newStatus === 'annulee' ? 'Commande annulée.' : 'Statut mis à jour.'];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    // Remet en stock les articles et libère une utilisation du coupon (appelé dans la transaction d'annulation)
    private function restoreAfterCancel(array $order): void
    {
        $stmt = $this->db->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->execute([$order['id']]);
        $productModel = new Product();
        foreach ($stmt->fetchAll() as $row) {
            if ($row['product_id'] !== null) {
                $productModel->incrementStock((int) $row['product_id'], (int) $row['quantity']);
            }
        }

        if (!empty($order['coupon_code'])) {
            $this->db->prepare("UPDATE coupons SET used_count = GREATEST(used_count - 1, 0) WHERE code = ?")
                     ->execute([$order['coupon_code']]);
        }
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT o.*, 
                   (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS items_count
            FROM orders o
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function items(int $orderId): array
    {
        $stmt = $this->db->prepare("
            SELECT oi.*, 
                   (SELECT filename FROM product_images 
                    WHERE product_id = oi.product_id 
                    ORDER BY is_primary DESC LIMIT 1) AS image
            FROM order_items oi
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function findByReference(string $ref): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE reference = ?");
        $stmt->execute([$ref]);
        return $stmt->fetch() ?: null;
    }

    // Compatibilité : change le statut via la machine d'états et retourne le succès
    public function updateStatus(int $id, string $status): bool
    {
        return $this->changeStatus($id, $status)['ok'];
    }

    public function totalRevenue(): float
    {
        return (float) $this->db->query("SELECT SUM(total) FROM orders WHERE status != 'annulee'")->fetchColumn();
    }

    /**
     * Libellé humain pour un statut.
     */
    public static function statusLabel(string $status): string
    {
        return [
            'en_attente' => 'En attente',
            'payee'      => 'Payée',
            'expediee'   => 'Expédiée',
            'livree'     => 'Livrée',
            'annulee'    => 'Annulée',
        ][$status] ?? $status;
    }

    /**
 * Filtre les commandes selon plusieurs critères.
 */
public function filter(array $filters = []): array
{
    $sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email,
            (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS items_count
            FROM orders o
            LEFT JOIN users u ON u.id = o.user_id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['status'])) {
        $sql .= " AND o.status = ?";
        $params[] = $filters['status'];
    }
    if (!empty($filters['search'])) {
        $sql .= " AND (o.reference LIKE ? OR u.name LIKE ? OR u.email LIKE ? OR o.shipping_name LIKE ?)";
        $s = '%' . $filters['search'] . '%';
        array_push($params, $s, $s, $s, $s);
    }
    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(o.created_at) >= ?";
        $params[] = $filters['date_from'];
    }
    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(o.created_at) <= ?";
        $params[] = $filters['date_to'];
    }

    $sql .= " ORDER BY o.created_at DESC";
    if (!empty($filters['limit'])) {
        $sql .= " LIMIT " . (int) $filters['limit']
              . (!empty($filters['offset']) ? " OFFSET " . (int) $filters['offset'] : '');
    }

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Nombre de commandes correspondant aux filtres (pour la pagination).
 */
public function countFiltered(array $filters = []): int
{
    $sql = "SELECT COUNT(*) FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE 1=1";
    $params = [];

    if (!empty($filters['status'])) {
        $sql .= " AND o.status = ?";
        $params[] = $filters['status'];
    }
    if (!empty($filters['search'])) {
        $sql .= " AND (o.reference LIKE ? OR u.name LIKE ? OR u.email LIKE ? OR o.shipping_name LIKE ?)";
        $s = '%' . $filters['search'] . '%';
        array_push($params, $s, $s, $s, $s);
    }
    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(o.created_at) >= ?";
        $params[] = $filters['date_from'];
    }
    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(o.created_at) <= ?";
        $params[] = $filters['date_to'];
    }

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/**
 * Détail complet d'une commande (avec items, adresse, client).
 */
public function getFullDetail(int $id): ?array
{
    $stmt = $this->db->prepare("
        SELECT o.*, u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone
        FROM orders o
        LEFT JOIN users u ON u.id = o.user_id
        WHERE o.id = ?
    ");
    $stmt->execute([$id]);
    $order = $stmt->fetch();
    if (!$order) return null;

    $stmt = $this->db->prepare("
        SELECT oi.*, 
               (SELECT filename FROM product_images 
                WHERE product_id = oi.product_id 
                ORDER BY is_primary DESC LIMIT 1) AS image
        FROM order_items oi
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$id]);
    $order['items'] = $stmt->fetchAll();

    return $order;
}

/**
 * CA sur une période donnée.
 */
public function revenueBetween(string $from, string $to): float
{
    $stmt = $this->db->prepare("
        SELECT COALESCE(SUM(total), 0) FROM orders 
        WHERE status != 'annulee' AND DATE(created_at) BETWEEN ? AND ?
    ");
    $stmt->execute([$from, $to]);
    return (float) $stmt->fetchColumn();
}

/**
 * Nombre de commandes sur une période.
 */
public function countBetween(string $from, string $to): int
{
    $stmt = $this->db->prepare("
        SELECT COUNT(*) FROM orders 
        WHERE DATE(created_at) BETWEEN ? AND ?
    ");
    $stmt->execute([$from, $to]);
    return (int) $stmt->fetchColumn();
}

/**
 * Ventes par jour sur les N derniers jours (pour graphique).
 */
public function salesByDay(int $days = 30): array
{
    $stmt = $this->db->prepare("
        SELECT DATE(created_at) AS day, 
               COUNT(*) AS orders_count,
               COALESCE(SUM(total), 0) AS revenue
        FROM orders 
        WHERE status != 'annulee' 
          AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
        GROUP BY DATE(created_at)
        ORDER BY day ASC
    ");
    $stmt->execute([$days]);
    $rows = $stmt->fetchAll();

    // Remplir les jours manquants
    $result = [];
    $map = [];
    foreach ($rows as $r) {
        $map[$r['day']] = $r;
    }
    for ($i = $days - 1; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $result[] = [
            'day'          => $day,
            'label'        => date('d/m', strtotime($day)),
            'orders_count' => isset($map[$day]) ? (int)$map[$day]['orders_count'] : 0,
            'revenue'      => isset($map[$day]) ? (float)$map[$day]['revenue'] : 0,
        ];
    }
    return $result;
}

/**
 * Top 5 produits les plus vendus.
 */
public function topProducts(int $limit = 5): array
{
    $stmt = $this->db->prepare("
        SELECT oi.product_id, oi.product_name,
               SUM(oi.quantity) AS qty_sold,
               SUM(oi.quantity * oi.price) AS revenue
        FROM order_items oi
        JOIN orders o ON o.id = oi.order_id
        WHERE o.status != 'annulee'
        GROUP BY oi.product_id, oi.product_name
        ORDER BY qty_sold DESC
        LIMIT " . (int) $limit
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Répartition des commandes par statut.
 */
public function countByStatus(): array
{
    $stmt = $this->db->query("
        SELECT status, COUNT(*) AS total FROM orders GROUP BY status
    ");
    $result = ['en_attente'=>0,'payee'=>0,'expediee'=>0,'livree'=>0,'annulee'=>0];
    foreach ($stmt->fetchAll() as $row) {
        $result[$row['status']] = (int) $row['total'];
    }
    return $result;
}

/**
 * Génère un CSV de toutes les commandes filtrées.
 */
public function exportCsv(array $filters = []): void
{
    $orders = $this->filter($filters);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="commandes_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8 pour Excel
    fputcsv($out, ['Référence', 'Date', 'Client', 'Email', 'Total (FCFA)', 'Statut', 'Paiement', 'Ville', 'Pays'], ';');
    foreach ($orders as $o) {
        fputcsv($out, [
            $o['reference'],
            date('d/m/Y H:i', strtotime($o['created_at'])),
            $o['customer_name'] ?? $o['shipping_name'],
            $o['customer_email'] ?? '',
            number_format($o['total'], 0, ',', ''),
            self::statusLabel($o['status']),
            $o['payment_method'],
            $o['shipping_city'],
            $o['shipping_country'],
        ], ';');
    }
    fclose($out);
    exit;
}

}

