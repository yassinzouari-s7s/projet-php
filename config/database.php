<?php
declare(strict_types=1);

/** Connexion PDO unique, partagée par tous les modèles. */
final class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $env = static fn (string $k, string $d): string => getenv($k) !== false ? getenv($k) : $d;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            if ($env('DB_DRIVER', 'mysql') === 'sqlite') { // utile pour les tests
                self::$pdo = new PDO('sqlite:' . $env('DB_NAME', ':memory:'), null, null, $options);
                self::$pdo->exec('PRAGMA foreign_keys = ON');
            } else {
                $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $env('DB_HOST', '127.0.0.1'), $env('DB_NAME', 'eshop'));
                self::$pdo = new PDO($dsn, $env('DB_USER', 'root'), $env('DB_PASS', ''), $options);
            }
        }
        return self::$pdo;
    }
}
