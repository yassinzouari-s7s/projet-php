<?php
declare(strict_types=1);

final class Product
{
    private const SELECT = 'SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id';

    /** Recherche avec filtres combinables. $onlyAvailable = true côté client. */
    public static function search(array $f = [], bool $onlyAvailable = true): array
    {
        $where = [];
        $params = [];
        if ($onlyAvailable) {
            $where[] = 'p.is_available = 1';
        }
        if (!empty($f['q'])) {
            $where[] = '(p.name LIKE ? OR p.reference LIKE ?)';
            $params[] = '%' . $f['q'] . '%';
            $params[] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) {
            $where[] = 'p.category_id = ?';
            $params[] = (int) $f['category'];
        }
        if (!empty($f['promo'])) {
            $where[] = 'p.is_promo = 1';
        }
        $order = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC'][$f['sort'] ?? ''] ?? 'p.id DESC'; // liste blanche
        $sql = self::SELECT . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $order";
        $st = Database::get()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::get()->prepare(self::SELECT . ' WHERE p.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function save(?int $id, array $d): void
    {
        $cols = ['category_id', 'reference', 'name', 'description', 'stock', 'price', 'photo', 'is_available', 'is_promo'];
        $params = array_map(static fn (string $c) => $d[$c], $cols);
        if ($id) {
            $sql = 'UPDATE products SET ' . implode(' = ?, ', $cols) . ' = ? WHERE id = ?';
            $params[] = $id;
        } else {
            $sql = 'INSERT INTO products (' . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')';
        }
        Database::get()->prepare($sql)->execute($params);
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    }
}
