<?php
declare(strict_types=1);

/** Panier stocké en session : [id_produit => quantité]. Les prix viennent toujours de la BD. */
final class Cart
{
    public static function set(int $productId, int $quantity): void
    {
        $p = Product::find($productId);
        if (!$p || !$p['is_available'] || $p['stock'] < 1) {
            unset($_SESSION['cart'][$productId]);
            throw new DomainException('Produit indisponible.');
        }
        if ($quantity < 1) {
            throw new DomainException('Quantité invalide.');
        }
        if ($quantity > $p['stock']) {
            throw new DomainException('Stock insuffisant : ' . $p['stock'] . ' disponible(s).');
        }
        $_SESSION['cart'][$productId] = $quantity;
    }

    public static function add(int $productId, int $quantity): void
    {
        if ($quantity < 1) {
            throw new DomainException('Quantité invalide.');
        }
        self::set($productId, ($_SESSION['cart'][$productId] ?? 0) + $quantity);
    }

    public static function remove(int $productId): void { unset($_SESSION['cart'][$productId]); }

    public static function clear(): void { unset($_SESSION['cart']); }

    /** Contenu détaillé : produit, prix, quantité, montant + total. */
    public static function details(): array
    {
        $items = [];
        $total = 0.0;
        $count = 0;
        foreach ($_SESSION['cart'] ?? [] as $id => $qty) {
            $p = Product::find((int) $id);
            if (!$p) {
                self::remove((int) $id);
                continue;
            }
            $amount = round((float) $p['price'] * $qty, 3);
            $items[] = ['id' => (int) $p['id'], 'name' => $p['name'], 'photo' => $p['photo'],
                        'price' => (float) $p['price'], 'quantity' => $qty, 'stock' => (int) $p['stock'], 'amount' => $amount];
            $total += $amount;
            $count += $qty;
        }
        return ['items' => $items, 'total' => round($total, 3), 'count' => $count];
    }
}
