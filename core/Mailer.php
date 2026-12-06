<?php
declare(strict_types=1);

/** Envoi d'e-mail par SMTP (réglages dans .env). Une copie est toujours archivée dans storage/mails/. */
final class Mailer
{
    public static function send(string $to, string $subject, string $html): bool
    {
        $copy = '<meta charset="utf-8"><p>À : ' . e($to) . '<br>Sujet : ' . e($subject) . '</p>' . $html;
        file_put_contents(ROOT . '/storage/mails/' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.html', $copy);

        if (!getenv('SMTP_HOST') || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        try {
            self::smtp($to, $subject, $html);
            return true;
        } catch (RuntimeException $e) {
            error_log('SMTP : ' . $e->getMessage());
            return false;
        }
    }

    private static function smtp(string $to, string $subject, string $html): void
    {
        $user = (string) getenv('SMTP_USER');
        $address = (getenv('SMTP_SECURE') ?: 'ssl') . '://' . getenv('SMTP_HOST') . ':' . (getenv('SMTP_PORT') ?: '465');
        $socket = stream_socket_client($address, $errno, $error, 10);
        if (!$socket) {
            throw new RuntimeException("Connexion impossible : $error");
        }
        stream_set_timeout($socket, 10);

        // Envoie une commande et vérifie le code de réponse du serveur
        $talk = static function (?string $command, int $expected) use ($socket): void {
            if ($command !== null) {
                fwrite($socket, $command . "\r\n");
            }
            do {
                $line = fgets($socket, 1024);
            } while ($line !== false && ($line[3] ?? '') === '-');
            if ($line === false || (int) $line !== $expected) {
                throw new RuntimeException('Réponse inattendue : ' . trim((string) $line));
            }
        };

        $talk(null, 220);
        $talk('EHLO localhost', 250);
        $talk('AUTH LOGIN', 334);
        $talk(base64_encode($user), 334);
        $talk(base64_encode((string) getenv('SMTP_PASS')), 235);
        $talk("MAIL FROM:<$user>", 250);
        $talk("RCPT TO:<$to>", 250);
        $talk('DATA', 354);
        $message = "From: eShop <$user>\r\nTo: <$to>\r\nDate: " . date('r') .
            "\r\nSubject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\nMIME-Version: 1.0" .
            "\r\nContent-Type: text/html; charset=utf-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" .
            chunk_split(base64_encode($html));
        $talk($message . "\r\n.", 250);
        fwrite($socket, "QUIT\r\n");
        fclose($socket);
    }
}
