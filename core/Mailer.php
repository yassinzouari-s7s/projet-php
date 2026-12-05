<?php
declare(strict_types=1);

/** Envoi d'e-mail. Chaque message est aussi archivé dans storage/mails/ (utile en local). */
final class Mailer
{
    public static function send(string $to, string $subject, string $html): bool
    {
        $copy = '<p>À : ' . e($to) . '<br>Sujet : ' . e($subject) . '</p>' . $html;
        file_put_contents(ROOT . '/storage/mails/' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.html', $copy);

        $headers = "MIME-Version: 1.0\r\nContent-Type: text/html; charset=utf-8\r\nFrom: boutique@eshop.tn";
        // @ non utilisé : on vérifie seulement que la fonction existe
        return function_exists('mail') && ini_get('sendmail_path') !== '' ? mail($to, $subject, $html, $headers) : false;
    }
}
