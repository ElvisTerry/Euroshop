<?php
namespace App\Models;

use App\Core\Model;

class Cart extends Model
{
    protected string $table = 'carts';

    public function current(): array
    {
        $sessionId = session_id();
        $userId    = $_SESSION['user_id'] ?? null;

        if ($userId) {
            $stmt = $this->db->prepare("SELECT * FROM carts WHERE user_id = ? LIMIT 1");
            $stmt->execute([$userId]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM carts WHERE session_id = ? AND user_id IS NULL LIMIT 1");
            $stmt->execute([$sessionId]);
        }
        $cart = $stmt->fetch();

        if (!$cart) {
            $stmt = $this->db->prepare("INSERT INTO carts (user_id, session_id) VALUES (?, ?)");
            $stmt->execute([$userId, $sessionId]);
            return $this->find((int) $this->db->lastInsertId());
        }
        return $cart;
    }

    public function items(int $cartId): array
    {
        $stmt = $this->db->prepare("
            SELECT ci.*, p.name, p.slug, p.stock,
                   (SELECT filename FROM product_images 
                    WHERE product_id = p.id 
                    ORDER BY is_primary DESC, position ASC LIMIT 1) AS image
            FROM cart_items ci
            JOIN products p ON p.id = ci.product_id
            WHERE ci.cart_id = ?
            ORDER BY ci.id ASC
        ");
        $stmt->execute([$cartId]);
        return $stmt->fetchAll();
    }

    public function addItem(int $cartId, int $productId, int $qty = 1): void
    {
        // Vérifier le stock disponible
        $stmt = $this->db->prepare("SELECT stock FROM products WHERE id = ? AND is_active = 1");
        $stmt->execute([$productId]);
        $stock = (int) $stmt->fetchColumn();
        if ($stock <= 0) return;

        $stmt = $this->db->prepare("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?");
        $stmt->execute([$cartId, $productId]);
        $existing = $stmt->fetch();

        $product = (new Product())->find($productId);
        if (!$product) return;

        if ($existing) {
            $newQty = min($existing['quantity'] + $qty, $stock);
            $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?")
                     ->execute([$newQty, $existing['id']]);
        } else {
            $this->db->prepare("INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?,?,?,?)")
                     ->execute([$cartId, $productId, min($qty, $stock), $product['price']]);
        }
    }

    public function updateQty(int $itemId, int $qty): void
    {
        if ($qty <= 0) {
            $this->db->prepare("DELETE FROM cart_items WHERE id = ?")->execute([$itemId]);
            return;
        }
        // Bloquer au stock max
        $stmt = $this->db->prepare("
            SELECT ci.id, p.stock FROM cart_items ci 
            JOIN products p ON p.id = ci.product_id WHERE ci.id = ?
        ");
        $stmt->execute([$itemId]);
        $row = $stmt->fetch();
        if ($row) {
            $finalQty = min($qty, (int) $row['stock']);
            $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?")
                     ->execute([$finalQty, $itemId]);
        }
    }

    public function removeItem(int $itemId): void
    {
        $this->db->prepare("DELETE FROM cart_items WHERE id = ?")->execute([$itemId]);
    }

    public function clear(int $cartId): void
    {
        $this->db->prepare("DELETE FROM cart_items WHERE cart_id = ?")->execute([$cartId]);
    }

    public function total(int $cartId): float
    {
        $stmt = $this->db->prepare("SELECT SUM(quantity * price) FROM cart_items WHERE cart_id = ?");
        $stmt->execute([$cartId]);
        return (float) ($stmt->fetchColumn() ?: 0);
    }

    public function countItems(int $cartId): int
    {
        $stmt = $this->db->prepare("SELECT SUM(quantity) FROM cart_items WHERE cart_id = ?");
        $stmt->execute([$cartId]);
        return (int) ($stmt->fetchColumn() ?: 0);
    }

    public function subtotal(int $cartId): float
    {
        return $this->total($cartId);
    }

    /**
     * Frais de livraison : gratuit au-delà de 50 000 FCFA, sinon 2 000 FCFA.
     */
    public function shippingFee(int $cartId): float
    {
        $total = $this->total($cartId);
        return $total >= 50000 ? 0 : 2000;
    }

    public function grandTotal(int $cartId): float
    {
        return $this->total($cartId) + $this->shippingFee($cartId);
    }

    public function mergeGuestCart(int $userId): void
    {
        $sessionId = session_id();
        $stmt = $this->db->prepare("SELECT * FROM carts WHERE session_id = ? AND user_id IS NULL LIMIT 1");
        $stmt->execute([$sessionId]);
        $guest = $stmt->fetch();
        if (!$guest) return;

        $stmt = $this->db->prepare("SELECT * FROM carts WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $userCart = $stmt->fetch();

        if (!$userCart) {
            $this->db->prepare("UPDATE carts SET user_id = ? WHERE id = ?")->execute([$userId, $guest['id']]);
            return;
        }
        foreach ($this->items((int) $guest['id']) as $item) {
            $this->addItem((int) $userCart['id'], (int) $item['product_id'], (int) $item['quantity']);
        }
        $this->db->prepare("DELETE FROM carts WHERE id = ?")->execute([$guest['id']]);
    }

    /**
 * Applique un code promo (stocké en session).
 */
public function applyCoupon(string $code): array
{
    $couponModel = new \App\Models\Coupon();
    $cart        = $this->current();
    $subtotal    = $this->subtotal((int) $cart['id']);

    $result = $couponModel->validate($code, $subtotal);

    if ($result['valid']) {
        $_SESSION['coupon'] = [
            'id'            => $result['coupon']['id'],
            'code'          => $result['coupon']['code'],
            'type'          => $result['coupon']['type'],
            'value'         => (float) $result['coupon']['value'],
            'discount'      => $result['discount'],
            'free_shipping' => $result['free_shipping'],
        ];
    }
    return $result;
}

public function removeCoupon(): void
{
    unset($_SESSION['coupon']);
}

public function getCoupon(): ?array
{
    return $_SESSION['coupon'] ?? null;
}

/**
 * Recalcule la remise sur le sous-total courant (au cas où le panier change).
 */
public function currentDiscount(): float
{
    $coupon = $this->getCoupon();
    if (!$coupon) return 0;

    $cart = $this->current();
    $subtotal = $this->subtotal((int) $cart['id']);

    if ($coupon['type'] === 'fixed') {
        return min($coupon['value'], $subtotal);
    }
    if ($coupon['type'] === 'percent') {
        return $subtotal * ($coupon['value'] / 100);
    }
    return 0; // free_shipping n'affecte pas le sous-total
}

public function hasFreeShipping(): bool
{
    $coupon = $this->getCoupon();
    return $coupon && !empty($coupon['free_shipping']);
}

/**
 * Frais de livraison effectifs (avec coupon).
 */
public function effectiveShippingFee(int $cartId): float
{
    if ($this->hasFreeShipping()) return 0;
    return $this->shippingFee($cartId);
}

/**
 * Total final (avec remise et livraison).
 */
public function finalTotal(int $cartId): float
{
    $subtotal = $this->subtotal($cartId);
    $discount = $this->currentDiscount();
    $shipping = $this->effectiveShippingFee($cartId);
    return max(0, $subtotal - $discount) + $shipping;
}

}
