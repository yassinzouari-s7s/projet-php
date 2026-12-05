<?php
declare(strict_types=1);

final class Category
{
    public static function all(): array
    {
        return Database::get()->query('SELECT id, code, name, description FROM categories ORDER BY name')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::get()->prepare('SELECT id, code, name, description FROM categories WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function save(?int $id, string $code, string $name, string $description): void
    {
        $params = [$code, $name, $description];
        if ($id) {
            $sql = 'UPDATE categories SET code = ?, name = ?, description = ? WHERE id = ?';
            $params[] = $id;
        } else {
            $sql = 'INSERT INTO categories (code, name, description) VALUES (?, ?, ?)';
        }
        Database::get()->prepare($sql)->execute($params);
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
    }
}
