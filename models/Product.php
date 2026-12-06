<?php
declare(strict_types=1);

final class Product
{
    private const SELECT = 'SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id';

    /** Recherche avec filtres combinables. $onlyAvailable = true côté client. */
    public static function search(array $f = [], bool $onlyAvailable = true, ?int $limit = null, int $offset = 0): array
    {
        [$where, $params] = self::where($f, $onlyAvailable);
        $order = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC'][$f['sort'] ?? ''] ?? 'p.id DESC'; // liste blanche
        $page = $limit === null ? '' : sprintf(' LIMIT %d OFFSET %d', $limit, $offset); // %d : entiers uniquement
        $st = Database::get()->prepare(self::SELECT . $where . " ORDER BY $order, p.id DESC" . $page);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Une page de résultats + les informations de pagination. */
    public static function paginate(array $f, int $page, int $perPage = 8, bool $onlyAvailable = true): array
    {
        [$where, $params] = self::where($f, $onlyAvailable);
        $st = Database::get()->prepare('SELECT COUNT(*) FROM products p' . $where);
        $st->execute($params);
        $pages = max(1, (int) ceil($st->fetchColumn() / $perPage));
        $page = min(max(1, $page), $pages);
        return ['products' => self::search($f, $onlyAvailable, $perPage, ($page - 1) * $perPage), 'page' => $page, 'pages' => $pages];
    }

    /** Construit la clause WHERE, partagée par la recherche et le comptage. */
    private static function where(array $f, bool $onlyAvailable): array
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
        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public static function find(int $id): ?array
    {
        $st = Database::get()->prepare(self::SELECT . ' WHERE p.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function save(?int $id, array $d): void
    {
        $cols = ['category_id', 'reference', 'name', 'description', 'stock', 'price', 'old_price', 'photo', 'is_available', 'is_promo'];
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
