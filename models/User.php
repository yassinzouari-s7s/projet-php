<?php
declare(strict_types=1);

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $st = Database::get()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function create(string $name, string $email, string $password): int
    {
        $db = Database::get();
        $db->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')
           ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'client']);
        return (int) $db->lastInsertId();
    }
}
