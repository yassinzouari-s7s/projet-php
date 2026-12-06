<?php
declare(strict_types=1);

final class Order
{
    public const STATUS = ['en_attente' => 'En attente', 'validee' => 'Validée', 'livree' => 'Livrée', 'annulee' => 'Annulée'];

    /** Crée la commande et diminue le stock : tout réussit ou rien (transaction). */
    public static function create(int $userId, array $cart, string $address, string $phone): int
    {
        $db = Database::get();
        $db->beginTransaction();
        try {
            $db->prepare('INSERT INTO orders (user_id, total, address, phone) VALUES (?, ?, ?, ?)')
               ->execute([$userId, $cart['total'], $address, $phone]);
            $orderId = (int) $db->lastInsertId();
            $line  = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)');
            $stock = $db->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ? AND is_available = 1');
            foreach ($cart['items'] as $i) {
                $stock->execute([$i['quantity'], $i['id'], $i['quantity']]);
                if ($stock->rowCount() !== 1) {
                    throw new DomainException('Stock insuffisant pour ' . $i['name']);
                }
                $line->execute([$orderId, $i['id'], $i['name'], $i['price'], $i['quantity']]);
            }
            $db->commit();
            return $orderId;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function all(?int $userId = null): array
    {
        $sql = 'SELECT o.*, u.name AS client, u.email FROM orders o JOIN users u ON u.id = o.user_id';
        $st = Database::get()->prepare($sql . ($userId ? ' WHERE o.user_id = ?' : '') . ' ORDER BY o.id DESC');
        $st->execute($userId ? [$userId] : []);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::get();
        $st = $db->prepare('SELECT o.*, u.name AS client, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?');
        $st->execute([$id]);
        $order = $st->fetch();
        if (!$order) {
            return null;
        }
        $st = $db->prepare('SELECT product_id, product_name, price, quantity FROM order_items WHERE order_id = ?');
        $st->execute([$id]);
        $order['items'] = $st->fetchAll();
        return $order;
    }

    /** Transitions autorisées uniquement ; une annulation remet le stock. */
    public static function changeStatus(int $id, string $new, ?string $deliveryDate = null): void
    {
        $allowed = ['en_attente' => ['validee', 'annulee'], 'validee' => ['livree', 'annulee']];
        $db = Database::get();
        $db->beginTransaction();
        try {
            $order = self::find($id);
            if (!$order || !in_array($new, $allowed[$order['status']] ?? [], true)) {
                throw new DomainException('Changement de statut impossible.');
            }
            $st = $db->prepare('UPDATE orders SET status = ?, delivery_date = COALESCE(?, delivery_date) WHERE id = ? AND status = ?');
            $st->execute([$new, $deliveryDate, $id, $order['status']]);
            if ($st->rowCount() !== 1) {
                throw new DomainException('La commande a déjà été modifiée.');
            }
            if ($new === 'annulee') {
                $back = $db->prepare('UPDATE products SET stock = stock + ? WHERE id = ?');
                foreach ($order['items'] as $i) {
                    $back->execute([$i['quantity'], $i['product_id']]);
                }
            }
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** Les 5 produits les plus vendus (commandes validées ou livrées). */
    public static function topProducts(): array
    {
        return Database::get()->query("SELECT i.product_name AS name, SUM(i.quantity) AS sold FROM order_items i
            JOIN orders o ON o.id = i.order_id WHERE o.status IN ('validee', 'livree')
            GROUP BY i.product_name ORDER BY sold DESC LIMIT 5")->fetchAll();
    }

    public static function stats(): array
    {
        $one = static fn (string $sql) => Database::get()->query($sql)->fetchColumn();
        return [
            'Produits'              => $one('SELECT COUNT(*) FROM products'),
            'Catégories'            => $one('SELECT COUNT(*) FROM categories'),
            'Commandes en attente'  => $one("SELECT COUNT(*) FROM orders WHERE status = 'en_attente'"),
            "Chiffre d'affaires"    => price((float) $one("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status IN ('validee', 'livree')")),
        ];
    }
}
