<?php
declare(strict_types=1);

/** 5 échecs en 15 minutes pour un même e-mail et une même adresse IP = blocage temporaire. */
final class LoginAttempt
{
    private const MAX = 5;
    private const WINDOW = 900;

    private static function key(string $email): string
    {
        return hash('sha256', mb_strtolower($email) . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
    }

    public static function isBlocked(string $email): bool
    {
        $st = Database::get()->prepare('SELECT COUNT(*) FROM login_attempts WHERE attempt_key = ? AND attempted_at > ?');
        $st->execute([self::key($email), time() - self::WINDOW]);
        return $st->fetchColumn() >= self::MAX;
    }

    public static function record(string $email): void
    {
        Database::get()->prepare('INSERT INTO login_attempts (attempt_key, attempted_at) VALUES (?, ?)')
            ->execute([self::key($email), time()]);
    }

    public static function clear(string $email): void
    {
        Database::get()->prepare('DELETE FROM login_attempts WHERE attempt_key = ?')->execute([self::key($email)]);
    }
}
