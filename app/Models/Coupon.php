<?php
namespace App\Models;

use App\Core\Model;

class Coupon extends Model
{
    protected string $table = 'coupons';

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ? LIMIT 1");
        $stmt->execute([strtoupper(trim($code))]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Valide un coupon et retourne la remise calculée.
     * @return array{valid: bool, message: string, coupon?: array, discount?: float, free_shipping?: bool}
     */
    public function validate(string $code, float $cartTotal): array
    {
        $coupon = $this->findByCode($code);

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Code promo invalide.'];
        }
        if (!$coupon['is_active']) {
            return ['valid' => false, 'message' => 'Ce code promo n\'est plus actif.'];
        }
        if ($coupon['starts_at'] && strtotime($coupon['starts_at']) > time()) {
            return ['valid' => false, 'message' => 'Ce code n\'est pas encore valide.'];
        }
        if ($coupon['ends_at'] && strtotime($coupon['ends_at']) < time()) {
            return ['valid' => false, 'message' => 'Ce code promo a expiré.'];
        }
        if ($coupon['max_uses'] !== null && $coupon['used_count'] >= $coupon['max_uses']) {
            return ['valid' => false, 'message' => 'Ce code a atteint sa limite d\'utilisation.'];
        }
        if ($coupon['min_order_total'] > 0 && $cartTotal < $coupon['min_order_total']) {
            return [
                'valid'   => false,
                'message' => 'Montant minimum requis : ' . formatPrice((float)$coupon['min_order_total']),
            ];
        }

        $discount     = 0;
        $freeShipping = false;

        if ($coupon['type'] === 'fixed') {
            $discount = min((float) $coupon['value'], $cartTotal);
        } elseif ($coupon['type'] === 'percent') {
            $discount = $cartTotal * ((float) $coupon['value'] / 100);
        } elseif ($coupon['type'] === 'free_shipping') {
            $freeShipping = true;
        }

        return [
            'valid'         => true,
            'message'       => 'Code appliqué : ' . $coupon['code'],
            'coupon'        => $coupon,
            'discount'      => $discount,
            'free_shipping' => $freeShipping,
        ];
    }

    public function incrementUse(int $id): void
    {
        $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?")->execute([$id]);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO coupons (code, type, value, min_order_total, max_uses, starts_at, ends_at, is_active)
            VALUES (?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            strtoupper(trim($data['code'])),
            $data['type'],
            (float) $data['value'],
            (float) ($data['min_order_total'] ?? 0),
            !empty($data['max_uses']) ? (int) $data['max_uses'] : null,
            $data['starts_at'] ?? null,
            $data['ends_at'] ?? null,
            isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE coupons SET code=?, type=?, value=?, min_order_total=?, max_uses=?, 
                               starts_at=?, ends_at=?, is_active=?
            WHERE id=?
        ");
        return $stmt->execute([
            strtoupper(trim($data['code'])),
            $data['type'],
            (float) $data['value'],
            (float) ($data['min_order_total'] ?? 0),
            !empty($data['max_uses']) ? (int) $data['max_uses'] : null,
            $data['starts_at'] ?: null,
            $data['ends_at'] ?: null,
            isset($data['is_active']) ? (int) $data['is_active'] : 1,
            $id,
        ]);
    }

    public function allOrdered(): array
    {
        return $this->db->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();
    }

    public function stats(): array
    {
        return [
            'total'  => (int) $this->db->query("SELECT COUNT(*) FROM coupons")->fetchColumn(),
            'active' => (int) $this->db->query("SELECT COUNT(*) FROM coupons WHERE is_active = 1")->fetchColumn(),
            'used'   => (int) $this->db->query("SELECT SUM(used_count) FROM coupons")->fetchColumn(),
        ];
    }
}
